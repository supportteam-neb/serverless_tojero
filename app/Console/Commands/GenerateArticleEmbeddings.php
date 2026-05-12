<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use App\Services\AIService;

class GenerateArticleEmbeddings extends Command
{
    protected $signature = 'articles:embed';
    protected $description = 'Generate embeddings for articles';

    public function handle()
    {
        $ai = new AIService();

        $articles = DB::table('article_tojero')->get();

        foreach ($articles as $a) {

            $text = $a->title . "\n" . $a->description . "\n" . strip_tags($a->content);

            $embedding = $ai->getEmbedding($text);

            DB::table('article_tojero')
              ->where('id', $a->id)
              ->update([
                  'embedding' => json_encode($embedding)
              ]);

            $this->info("Embedded article ID: {$a->id}");
        }

        $this->info('Done!');
    }
}
