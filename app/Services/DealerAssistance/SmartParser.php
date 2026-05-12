<?php

namespace App\Services\DealerAssistance;

use Illuminate\Support\Facades\DB;

class SmartParser
{
    public function parse($message)
    {
        return [
            'intent' => $this->intent($message),
            'hin' => $this->hin($message),
            'issue' => $this->issue($message)
        ];
    }

    private function intent($msg)
    {
        $msg = strtolower($msg);

        if (str_contains($msg, 'warranty')) return 'warranty';

        return null;
    }

    private function hin($msg)
    {
        if (preg_match('/[A-Z0-9]{5,}/i', $msg, $m)) {
            return strtoupper($m[0]);
        }
        return null;
    }

    private function issue($msg)
    {
        return $msg;
    }

    public function findBoat($hin)
    {
        return DB::table('boats')
                 ->where('hull_id', 'LIKE', "%$hin%")
                 ->first();
    }
}
