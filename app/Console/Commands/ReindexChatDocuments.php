<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ReindexChatDocuments extends Command
{
    protected $signature = 'chat:reindex {--limit=500}';
    protected $description = 'Normalize and reindex chat documents for FULLTEXT search';

    public function handle()
    {
        $limit = (int)$this->option('limit');
        $this->info("Reindexing {$limit} documents");

        DB::table('chat_documents')
          ->whereNull('search_text')
          ->orderBy('id')
          ->limit($limit)
          ->get()
          ->each(function ($row) {

              $clean = $this->normalize($row->content);

              DB::table('chat_documents')
                ->where('id', $row->id)
                ->update(['search_text' => $clean]);

              $this->line("✔ Reindexed {$row->id}");
          });

        $this->info('Done');
    }

    private function normalize(string $text): string
    {
        $text = strtolower($text);

        // Remove PDF noise
        $text = preg_replace('/[^a-z0-9\.\-\%\s]/', ' ', $text);

        // Normalize units
        $replacements = [
            'lb ft' => 'lb-ft',
            'ft lb' => 'ft-lb',
            'n m'   => 'nm',
            'hrs'   => 'hours'
        ];

        foreach ($replacements as $k => $v) {
            $text = str_replace($k, $v, $text);
        }

        // Collapse whitespace
        return trim(preg_replace('/\s+/', ' ', $text));
    }
}
