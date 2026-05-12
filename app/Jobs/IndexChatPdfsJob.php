<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class IndexChatPdfsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $timeout = 0;      // no timeout
    public $tries   = 1;      // do not retry OCR

    public function handle()
    {
        die;
        ini_set('memory_limit', '1024M');
        set_time_limit(0);

        $orgKey = $this->organizationKey;
        $basePath = "prod/{$orgKey}/libraries/shares";

        $files = Storage::disk('s3')->allFiles($basePath);

        foreach ($files as $file) {

            if (!preg_match('/\.pdf$/i', $file)) continue;

            \Log::info('Indexing', ['file' => $file]);

            $tmpPdf = tempnam(sys_get_temp_dir(), 'pdf_') . '.pdf';
            file_put_contents($tmpPdf, Storage::disk('s3')->get($file));

            /* -----------------------------------
             | PASS 1: NORMAL TEXT
             -----------------------------------*/
            $tmpTxt = $tmpPdf . '.txt';
            exec("pdftotext -layout -enc UTF-8 {$tmpPdf} {$tmpTxt}");
            $text = file_exists($tmpTxt) ? file_get_contents($tmpTxt) : '';

            /* -----------------------------------
             | PASS 2: OCR (if text is weak)
             -----------------------------------*/
            if (strlen(trim($text)) < 500) {

                $imgPrefix = $tmpPdf . '_img';
                exec("pdftoppm -r 300 {$tmpPdf} {$imgPrefix}");

                foreach (glob($imgPrefix . '*.ppm') as $img) {
                    $ocrTxt = $img . '.txt';
                    exec("tesseract {$img} {$img} -l eng");
                    if (file_exists($ocrTxt)) {
                        $text .= "\n" . file_get_contents($ocrTxt);
                        unlink($ocrTxt);
                    }
                    unlink($img);
                }
            }

            if (!trim($text)) {
                unlink($tmpPdf);
                continue;
            }

            /* -----------------------------------
             | STORE IN CHUNKS
             -----------------------------------*/
            foreach (str_split($text, 1800) as $chunk) {
                DB::table('chat_documents')->insert([
                    'organization_key' => $orgKey,
                    'source' => $file,
                    'content' => $chunk,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }

            unlink($tmpPdf);
            if (file_exists($tmpTxt)) unlink($tmpTxt);
        }

        \Log::info('OCR indexing completed');
    }

}
