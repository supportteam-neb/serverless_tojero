<?php

namespace App\Services;

class AIService
{
    public function getEmbedding($text)
    {
        $payload = [
            'model' => 'text-embedding-3-small',
            'input' => $text
        ];

        $ch = curl_init('https://api.openai.com/v1/embeddings');

        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER => [
                'Authorization: Bearer ' . env('OPENAI_API_KEY'),
                'Content-Type: application/json'
            ],
            CURLOPT_POST => true,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POSTFIELDS => json_encode($payload)
        ]);

        $res = json_decode(curl_exec($ch), true);
        curl_close($ch);

        return $res['data'][0]['embedding'] ?? [];
    }

    public function cosineSimilarity($a, $b)
    {
        $dot = 0;
        $normA = 0;
        $normB = 0;

        foreach ($a as $i => $v) {
            $dot += $v * ($b[$i] ?? 0);
            $normA += $v * $v;
            $normB += ($b[$i] ?? 0) * ($b[$i] ?? 0);
        }

        return $dot / (sqrt($normA) * sqrt($normB) + 1e-10);
    }
}
