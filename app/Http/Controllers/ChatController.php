<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Cache;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:admin-dashboard|ai-assist-search', ['only' => ['index','ask']]);
        $this->middleware('permission:admin-dashboard', ['only' => ['logs','analytics']]);
    }

    public function index()
    {
        return view('chat');
    }

    public function ask(Request $request)
    {
        set_time_limit(60);
        ini_set('memory_limit', '512M');

        $question = trim($request->input('question'));
        abort_if(!$question, 400, 'Question required');

        $orgKey = session('organization_key') ?? '6766';


        $user = auth()->user();

        $libraryNames = [];

        if ($user->role === 'Dealer' && $user->libraries) {

            $allowedLibraries = json_decode($user->libraries, true);

            $libraryNames = DB::table('libraries_models')
                              ->whereIn('id', $allowedLibraries)
                              ->pluck('name')
                              ->toArray();
        }
        /* ---------------------------------------------
         | BRAND + YEAR (SOFT DETECTION)
         ---------------------------------------------*/
        preg_match('/\b(20\d{2})\b/', $question, $ym);
        $year = $ym[1] ?? null;

        $brandFolders = DB::table('boat_modules')
                          ->pluck('name')
                          ->mapWithKeys(function ($name) {
                              // Normalize DB name → folder name
                              $folder = trim(preg_replace('/\bboats\b/i', '', $name));

                              return [
                                  strtolower(str_replace(' ', '', $folder)) => $folder
                              ];
                          });

        $brand = null;
        $brandFolder = null;

        $qNorm = strtolower(str_replace(' ', '', $question));

        foreach ($brandFolders as $key => $folder) {
            if (str_contains($qNorm, $key)) {
                $brandFolder = $folder;
                $brand = $folder;
                break;
            }
        }


        /* ---------------------------------------------
         | FULLTEXT QUERY STRING
         ---------------------------------------------*/
        $ftsQuery = collect(preg_split('/\W+/', strtolower($question)))
            ->filter(fn ($w) => strlen($w) > 3)
            ->implode(' ');

        /* ---------------------------------------------
         | FULLTEXT RECALL (PRIMARY)
         ---------------------------------------------*/
        $rows = DB::table('chat_documents')
                  ->selectRaw(
                      'id, source, content, embedding,
         MATCH(content) AGAINST (? IN NATURAL LANGUAGE MODE) AS ftscore',
                      [$ftsQuery]
                  )
                  ->where('organization_key', $orgKey)
                  ->when(!empty($libraryNames), function ($q) use ($libraryNames) {

                      $q->where(function($qq) use ($libraryNames) {

                          foreach ($libraryNames as $lib) {
                              $qq->orWhere('source','like','%'.$lib.'%');
                          }

                      });

                  })
                  ->whereRaw(
                      'MATCH(content) AGAINST (? IN NATURAL LANGUAGE MODE)',
                      [$ftsQuery]
                  )
                  ->orderByDesc('ftscore')
                  ->limit(150)
                  ->get();

        if ($rows->isEmpty()) {
            return $this->noAnswer();
        }

        /* ---------------------------------------------
         | VECTOR RE-RANK + BRAND/YEAR BOOST
         ---------------------------------------------*/
        $qEmbedding = Cache::remember(
            'chat:embed:' . md5($question),
            86400,
            fn () => $this->getEmbeddingSafe($question)
        );

        $rows = $rows->map(function ($row) use ($qEmbedding, $brand, $year) {

            $row->vscore = 0;

            if ($qEmbedding && $row->embedding) {
                $emb = json_decode($row->embedding, true);
                if (is_array($emb)) {
                    $row->vscore = $this->cosineSimilarity($qEmbedding, $emb);
                }
            }

            // 🔥 SOFT brand/year boosts (never filters)
            if ($brand && str_contains(strtolower($row->source), $brand)) {
                $row->vscore += 0.15;
            }

            if ($year && str_contains($row->source, (string)$year)) {
                $row->vscore += 0.10;
            }

            return $row;

        })
        ->sortByDesc(fn ($r) =>
            ($r->ftscore * 2) + ($r->vscore * 100)
        )
        ->values();

        /* ---------------------------------------------
         | TOPIC vs QUESTION
         ---------------------------------------------*/
        $isTopic = $this->isTopicQuery($question);

        if ($isTopic) {

            $context = $rows->take(10)
                ->groupBy('source')
                ->map(fn ($g) => mb_substr(
                    $g->pluck('content')->implode("\n"),
                    0,
                    2000
                ))
                ->implode("\n\n");

        } else {

            $terms = collect(preg_split('/\W+/', strtolower($question)))
                ->filter(fn ($t) => strlen($t) > 2)
                ->values();

            $snippets = [];

            foreach ($rows->take(30) as $row) {
                foreach (preg_split('/(?<=[.!?])\s+/', $row->content) as $s) {
                    $l = strtolower($s);
                    foreach ($terms as $t) {
                        if (str_contains($l, $t)) {
                            $snippets[] =
                                "SOURCE: {$row->source}\n" . trim($s);
                            break;
                        }
                    }
                }
            }

            if (!$snippets) {
                return $this->noAnswer();
            }

            $context = implode(
                "\n\n",
                array_slice(array_unique($snippets), 0, 20)
            );
        }

        /* ---------------------------------------------
         | ASK OPENAI
         ---------------------------------------------*/
        $answer = $this->askOpenAI($question, $context);


        /* ---------------------------------------------
         | SOURCES
         ---------------------------------------------*/
        $sources = collect($rows)
            ->pluck('source')
            ->unique()
            ->filter(function ($path) use ($brandFolder) {
                if ($brandFolder) {
                    return preg_match(
                        '~/shares/' . preg_quote($brandFolder, '~') . '/~i',
                        $path
                    );
                }
                return true;
            })
            ->take(6)
            ->map(fn ($p) => [
                'name' => basename($p),
                'url'  => Storage::disk('s3')
                                 ->temporaryUrl($p, now()->addMinutes(10))
            ])
            ->values();

        $logId = DB::table('chat_logs')->insertGetId([
            'user_id' => auth()->id(),
            'question' => $question,
            'answer' => $answer,
            'organization_key' => $orgKey,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        return response()->json([
            'answer'  => $answer,
            'sources' => $sources,
            'log_id'  => $logId
        ]);
    }

    private function isTopicQuery(string $q): bool
    {
        return str_word_count($q) <= 3;
    }

    private function askOpenAI(string $q, string $context): string
    {
        $payload = [
            'model' => 'gpt-4o-mini',
            'temperature' => 0.1,
            'messages' => [
                [
                    'role' => 'system',
                    'content' => '
You are a document assistant.

Rules:
- Answer ONLY using the provided document content.
- If the answer is not in the documents, reply: "Information not available in documents."
- Format answers using Markdown.
- Use short paragraphs.
- Use bullet points for steps or lists.
- Use headings when helpful.
- Do not invent information.
'
                ],
                [
                    'role' => 'user',
                    'content' =>
                        "DOCUMENT CONTENT:\n{$context}\n\nQUESTION:\n{$q}"
                ]
            ]
        ];

        $ch = curl_init('https://api.openai.com/v1/chat/completions');
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type: application/json'
            ],
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 20,
            CURLOPT_POSTFIELDS => json_encode($payload)
        ]);

        $res = json_decode(curl_exec($ch), true);
        curl_close($ch);

        return $res['choices'][0]['message']['content']
            ?? 'Information not available in documents.';
    }

    private function getEmbeddingSafe(string $t): ?array
    {
        try {
            return $this->getEmbedding($t);
        } catch (\Throwable) {
            return null;
        }
    }

    private function getEmbedding(string $t): array
    {
        $ch = curl_init('https://api.openai.com/v1/embeddings');
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type: application/json'
            ],
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => json_encode([
                'model' => 'text-embedding-3-small',
                'input' => mb_substr($t, 0, 8000)
            ])
        ]);
        $res = json_decode(curl_exec($ch), true);
        curl_close($ch);

        return $res['data'][0]['embedding'] ?? [];
    }

    private function cosineSimilarity(array $a, array $b): float
    {
        $dot = $na = $nb = 0.0;
        foreach ($a as $i => $v) {
            $dot += $v * ($b[$i] ?? 0);
            $na  += $v * $v;
            $nb  += ($b[$i] ?? 0) ** 2;
        }
        return $dot / (sqrt($na) * sqrt($nb) + 1e-8);
    }

    private function noAnswer()
    {
        return response()->json([
            'answer'  => 'Information not available in documents.',
            'sources' => []
        ]);
    }


    public function feedback(Request $request)
    {
        DB::table('chat_logs')
          ->where('id', $request->log_id)
          ->update([
              'rating' => $request->rating,
              'updated_at' => now()
          ]);

        return response()->json(['success'=>true]);
    }

    public function saveFeedback(Request $request)
    {
        DB::table('chat_logs')
          ->where('id', $request->log_id)
          ->update([
              'feedback' => $request->feedback,
              'updated_at' => now()
          ]);

        return response()->json(['success'=>true]);
    }

    public function logs()
    {
        $logs = DB::table('chat_logs')
                  ->leftJoin('users','users.id','=','chat_logs.user_id')
                  ->select('chat_logs.*','users.name as user_name')
                  ->orderByDesc('chat_logs.id')
                  ->paginate(50);

        return view('chat_logs', compact('logs'));
    }

    public function analytics()
    {
        $totalQuestions = DB::table('chat_logs')->count();

        $helpful = DB::table('chat_logs')
                     ->where('rating',1)
                     ->count();

        $bad = DB::table('chat_logs')
                 ->where('rating',0)
                 ->count();

        $unanswered = DB::table('chat_logs')
                        ->where('answer','like','%Information not available%')
                        ->count();

        $daily = DB::table('chat_logs')
                   ->select(
                       DB::raw('DATE(created_at) as day'),
                       DB::raw('count(*) as total')
                   )
                   ->groupBy('day')
                   ->orderBy('day')
                   ->get();

        $topQuestions = DB::table('chat_logs')
                          ->select('question', DB::raw('count(*) as total'))
                          ->groupBy('question')
                          ->orderByDesc('total')
                          ->limit(5)
                          ->get();

        return view('chat_analytics',[
            'totalQuestions'=>$totalQuestions,
            'helpful'=>$helpful,
            'bad'=>$bad,
            'unanswered'=>$unanswered,
            'daily'=>$daily,
            'topQuestions'=>$topQuestions
        ]);
    }
}
