<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class GenerateChatEmbeddings extends Command
{
    protected $signature = 'chat:embeddings {--limit=500}';
    protected $description = 'Generate OpenAI embeddings for chat documents';

    public function handle()
    {
        $limit = (int) $this->option('limit');

        $this->info("Generating embeddings (limit: {$limit})");

        $processed = 0;
        $skipped   = 0;

        DB::table('chat_documents')
          ->select('id', 'content')
          ->whereNull('embedding')
          ->orderBy('id')
          ->limit($limit)
          ->chunkById(10, function ($rows) use (&$processed, &$skipped) {

              foreach ($rows as $row) {

                  if (mb_strlen(trim($row->content)) < 20) {
                      $skipped++;
                      continue;
                  }

                  $embedding = $this->getEmbedding($row->content);

                  if (!$embedding) {
                      $skipped++;
                      continue;
                  }

                  DB::table('chat_documents')
                    ->where('id', $row->id)
                    ->update([
                        'embedding' => json_encode($embedding),
                    ]);

                  $processed++;
                  $this->line("✔ Embedded row {$row->id}");

                  usleep(20000);
              }
          });

        $this->info("Done. Processed: {$processed}, Skipped: {$skipped}");
    }

    private function getEmbedding(string $text): ?array
    {
        $payload = [
            'model' => 'text-embedding-3-small',
            'input' => mb_substr($text, 0, 8000),
        ];

        $ch = curl_init('https://api.openai.com/v1/embeddings');
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type: application/json',
            ],
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => 60,
            CURLOPT_POSTFIELDS => json_encode($payload),
        ]);

        $raw = curl_exec($ch);
        curl_close($ch);

        $res = json_decode($raw, true);

        return $res['data'][0]['embedding'] ?? null;
    }
}
