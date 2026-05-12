<?php
// app/Services/DealerAssistance/IntentDetector.php

namespace App\Services\DealerAssistance;

class IntentDetector
{
    public function detect($message)
    {
        $msg = strtolower($message);

        if (str_contains($msg, 'warranty') || str_contains($msg, 'claim')) {
            return 'warranty';
        }

        return 'unknown';
    }
}
