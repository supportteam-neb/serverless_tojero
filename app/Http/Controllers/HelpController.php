<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use App\Services\AIService;

class HelpController extends Controller
{

    public function ask(Request $request)
    {
        $question = trim($request->input('question'));

        $originalQuestion = $question;
        $question = $this->normalizeQuestion($question);
        $history = $request->input('history', []);

        abort_if(!$question, 400, 'Question required');

        if (strlen($question) < 10) {
            $question .= " help guide documentation";
        }

        $ai = new AIService();

        /* ---------------------------------------------
         | STEP 1: EMBEDDING SEARCH
         ---------------------------------------------*/
        $queryEmbedding = $ai->getEmbedding($question);

        $allArticles = DB::table('article_tojero')
                         ->select('id', 'title', 'description', 'content', 'embedding')
                         ->where('archive', 0)
                         ->whereNotNull('embedding')
                         ->get();

        $scored = [];

        foreach ($allArticles as $a) {

            $embedding = json_decode($a->embedding, true);
            if (!$embedding) continue;

            $score = $ai->cosineSimilarity($queryEmbedding, $embedding);

            // 🔥 Better boosting
            if (stripos(strtolower($a->title), strtolower($question)) !== false) {
                $score += 0.30;
            }

            if (!empty($a->description) && stripos(strtolower($a->description), strtolower($question)) !== false) {
                $score += 0.20;
            }

            if (!empty($a->content) && stripos(strtolower($a->content), strtolower($question)) !== false) {
                $score += 0.20;
            }

            $a->score = $score;
            $scored[] = $a;
        }

        /* ---------------------------------------------
         | SORT + TAKE BEST (ALWAYS KEEP TOP MATCHES)
         ---------------------------------------------*/
        usort($scored, fn($a, $b) => $b->score <=> $a->score);

        $articles = array_slice($scored, 0, 3);

        /* ---------------------------------------------
         | STEP 2: FALLBACK (ONLY IF NO ARTICLES AT ALL)
         ---------------------------------------------*/
        if (empty($articles) || ($articles[0]->score ?? 0) < 0.15) {

            $stopWords = [
                'a','an','the','is','are','was','were','to','for','of','and','or',
                'i','me','my','you','your',
                'how','what','where','when','why',
                'can','could','should','would',
                'want','need','please','help'
            ];

// normalize
            $words = explode(' ', strtolower($question));

// remove stop words + short words
            $words = array_filter($words, function ($word) use ($stopWords) {
                return !in_array($word, $stopWords) && strlen($word) > 2;
            });

// re-index array (important)
            $words = array_values($words);

            $fallback = DB::table('article_tojero')
                          ->where('archive', 0)
                          ->where(function ($q) use ($words) {
                              foreach ($words as $word) {
                                  $q->orWhere('title', 'like', "%$word%")
                                    ->orWhere('description', 'like', "%$word%")
                                    ->orWhere('content', 'like', "%$word%");
                              }
                          })
                          ->limit(5)
                          ->get();

            if ($fallback->isNotEmpty()) {
                $articles = $fallback;
            }
        }

        /* ---------------------------------------------
         | STEP 3: FINAL SAFETY (STILL EMPTY → DEFAULT RELATED)
         ---------------------------------------------*/
        if (empty($articles)) {

            $articles = DB::table('article_tojero')
                          ->where('archive', 0)
                          ->orderBy('id', 'desc')
                          ->limit(3)
                          ->get();
        }

        /* ---------------------------------------------
         | STEP 4: BUILD CONTEXT
         ---------------------------------------------*/
        $context = '';

        foreach ($articles as $a) {
            $context .= "TITLE: {$a->title}\n";
            $context .= "CONTENT: " . Str::limit(strip_tags($a->content), 800) . "\n\n";
        }

        /* ---------------------------------------------
         | STEP 5: ASK AI
         ---------------------------------------------*/
        $answer = $this->askAI($originalQuestion, $context, $history);

        $user = auth()->user();

        $isAdmin = $user && (
                $user->role === 'SuperAdmin' ||
                $user->role === 'Admin' ||
                $user->role === 'master' || $user->role === 'admin'
            );

        /* ---------------------------------------------
         | BUILD RELATED ARTICLE LINKS
         ---------------------------------------------*/
        $links = "";

        foreach ($articles as $a) {

            $url = $isAdmin
                ? url("/userguide/category-tree-view?view={$a->id}")
                : url("/userguide?view={$a->id}");

            $links .= "- 🔗 [{$a->title}]($url)  \n";
        }

        /* ---------------------------------------------
         | FINAL RESPONSE LOGIC
         ---------------------------------------------*/
        if (str_contains($answer, 'not available')) {

            $answer = "
❌ I couldn't find an exact answer.

👉 Here are the closest related articles:

$links
";

        } else {

            $answer .= "

---

### 📚 Related Articles
$links
";
        }

        return response()->json([
            'answer'   => $answer,
            'articles' => $articles,
            'isAdmin' => $isAdmin,
        ]);
    }

    /* ---------------------------------------------
     | AI FUNCTION (STRICT ARTICLES ONLY)
     ---------------------------------------------*/
    private function askAI($question, $context, $history = [])
    {
        $messages = [
            [
                'role'    => 'system',
                'content' => '
You are a STRICT help center assistant.

Rules:
- Answer ONLY using the provided context
- Format responses using Markdown

Formatting rules:
- Use ## for section headings
- Use **bold** for important terms
- Use *italic* for emphasis
- Use bullet points (-) for lists
- Use emojis/icons like ✅ ❌ 📌 for clarity

- If answer is not clearly in the context, reply EXACTLY:

❌ This information is not available in the help articles.
'
            ]
        ];

        /* ADD HISTORY */
        foreach ($history as $h) {
            if (isset($h[ 'role' ]) && isset($h[ 'content' ])) {
                $messages[] = [
                    'role'    => $h[ 'role' ],
                    'content' => $h[ 'content' ]
                ];
            }
        }

        /* FINAL QUESTION */
        $messages[] = [
            'role'    => 'user',
            'content' => "
Use ONLY the context below to answer.

Context:
{$context}

Question:
{$question}

If the answer is not found in the context, reply EXACTLY:
❌ This information is not available in the help articles.
"
        ];

        $payload = [
            'model'       => 'gpt-4.1',
            'temperature' => 0.2,
            'messages'    => $messages
        ];

        $ch = curl_init('https://api.openai.com/v1/chat/completions');

        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type: application/json'
            ],
            CURLOPT_POST           => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS     => json_encode($payload)
        ]);

        $response = curl_exec($ch);

        if (curl_errno($ch)) {
            curl_close($ch);

            return '❌ Error connecting to AI service.';
        }

        curl_close($ch);

        $res = json_decode($response, true);

        return $res[ 'choices' ][ 0 ][ 'message' ][ 'content' ]
            ?? '❌ Error generating answer.';
    }


    private function normalizeQuestion($question)
    {
        $original = strtolower($question);

        /* ---------------------------------------------
         | STEP 1: CLEAN + NORMALIZE (MANDATORY)
         ---------------------------------------------*/

        // normalize verbs
        $original = str_replace(
            ['file','create','submit','make','new'],
            'add',
            $original
        );

        // remove filler phrases
        $original = str_replace(
            ['i want to','how do i','can i','please','help me','to'],
            '',
            $original
        );

        $original = trim($original);

        /* ---------------------------------------------
 | STEP 2: INTENT SHORTCUT (STRICT MATCH ONLY)
 ---------------------------------------------*/

        if (
            str_contains($original, 'warranty') &&
            str_contains($original, 'claim') &&
            !str_contains($original, 'marketplace')
        ) {
            return 'add warranty claim';
        }

        if (
            str_contains($original, 'order') &&
            count(explode(' ', $original)) <= 3
        ) {
            return 'create order';
        }

        if (
            str_contains($original, 'customer') &&
            count(explode(' ', $original)) <= 3
        ) {
            return 'add customer';
        }

        /* ---------------------------------------------
         | STEP 3: AI REWRITE (OPTIONAL)
         ---------------------------------------------*/

        try {

            $payload = [
                'model' => 'gpt-4.1',
                'messages' => [
                    [
                        'role' => 'system',
                        'content' => '
Rewrite the query into a short help search query.

Rules:
- Keep ONLY relevant keywords from the user query
- DO NOT add new words that are not present
- DO NOT force words like warranty, order, customer
- Keep it concise and meaningful

Return ONLY the rewritten query.
'
                    ],
                    [
                        'role' => 'user',
                        'content' => $original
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
                CURLOPT_POSTFIELDS => json_encode($payload)
            ]);

            $response = curl_exec($ch);

            if (!curl_errno($ch)) {

                $res = json_decode($response, true);
                $aiQuery = trim($res['choices'][0]['message']['content'] ?? '');

                // ✅ only accept if meaningful
                if (!empty($aiQuery) && strlen($aiQuery) > 3) {
                    return $aiQuery;
                }
            }

            curl_close($ch);

        } catch (\Exception $e) {
            // ignore AI failure
        }

        /* ---------------------------------------------
         | FINAL FALLBACK
         ---------------------------------------------*/
        return $original;
    }
}
