<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class IndexChatPdfs extends Command
{
    protected $signature = 'chat:index-pdfs';
    protected $description = 'Index PDFs with text + OCR fallback';

    public function handle()
    {
        ini_set('memory_limit', '2G');
        set_time_limit(0);

        $orgKey   = '6766';
        $basePath = "prod/{$orgKey}/libraries/shares";

        $this->info("📄 Indexing PDFs (TEXT + OCR)");

        $files = Storage::disk('s3')->allFiles($basePath);

        foreach ($files as $file) {

            if (!str_ends_with(strtolower($file), '.pdf')) {
                continue;
            }

            $this->info("➡ {$file}");

            // Clear existing chunks
          /*  DB::table('chat_documents')
              ->where('organization_key', $orgKey)
              ->where('source', $file)
              ->delete();*/

            $alreadyIndexed = DB::table('chat_documents')
                                ->where('organization_key', $orgKey)
                                ->where('source', $file)
                                ->exists();

            if ($alreadyIndexed) {
                $this->info("⏩ Skipping (already indexed)");
                continue;
            }


            $tmpPdf = tempnam(sys_get_temp_dir(), 'pdf_') . '.pdf';
            file_put_contents($tmpPdf, Storage::disk('s3')->get($file));

            /* ------------------------------
             | 1️⃣ Try normal text extraction
             ------------------------------*/
            $tmpTxt = $tmpPdf . '.txt';
            exec("pdftotext -layout -enc UTF-8 {$tmpPdf} {$tmpTxt}");
            $text = file_exists($tmpTxt) ? trim(file_get_contents($tmpTxt)) : '';

            /* ------------------------------
             | 2️⃣ OCR fallback (AUTO)
             ------------------------------*/
            if (strlen($text) < 100) {
                $this->warn("   OCR fallback");

                $imgDir = sys_get_temp_dir() . '/pdf_img_' . uniqid();
                mkdir($imgDir);

                // Convert PDF → images
                exec("pdftoppm -png {$tmpPdf} {$imgDir}/page");

                foreach (glob("{$imgDir}/*.png") as $img) {
                    $ocrTxt = $img . '.txt';
                    exec("tesseract {$img} {$img} -l eng --dpi 300");
                    if (file_exists($ocrTxt)) {
                        $text .= "\n" . file_get_contents($ocrTxt);
                        unlink($ocrTxt);
                    }
                    unlink($img);
                }

                rmdir($imgDir);
            }

            if (!$text) {
                $this->warn("   ❌ No text extracted");
                unlink($tmpPdf);
                @unlink($tmpTxt);
                continue;
            }

            /* ------------------------------
             | 3️⃣ Insert chunks
             ------------------------------*/
            foreach (str_split($text, 2000) as $chunk) {
                DB::table('chat_documents')->insert([
                    'organization_key' => $orgKey,
                    'source'           => $file,
                    'content'          => $chunk,
                    'created_at'       => now(),
                    'updated_at'       => now(),
                ]);
            }

            unlink($tmpPdf);
            @unlink($tmpTxt);
        }

        $this->info("✅ PDF indexing with OCR completed");
    }
}
