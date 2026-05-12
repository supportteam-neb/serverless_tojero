<?php

namespace App\Services\DealerAssistance;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class WarrantyFlow
{
    public function handle($message, $state)
    {
        // 👉 SMART SKIP
        if (
            isset($state['hull_id']) &&
            isset($state['dealer_claim']) &&
            ($state['step'] ?? '') !== 'confirm_submit'
        ) {
            $state['step'] = 'confirm_submit';
        }

        switch ($state['step']) {

            case 'start':
                $state['step'] = 'search_hin';

                return [
                    'reply' => 'Enter HIN:',
                    'state' => $state
                ];

            case 'search_hin':

                $boats = DB::table('boats')
                           ->where('hull_id', 'LIKE', "%$message%")
                           ->limit(5)->get()->values();

                $state['boats'] = $boats;
                $state['step'] = 'select';

                return [
                    'reply' => 'Select boat:',
                    'options' => collect($boats)->map(fn($b, $i) => [
                        'label' => $b->hull_id,
                        'value' => $i + 1
                    ]),
                    'state' => $state
                ];

            case 'select':

                $b = $state['boats'][$message - 1] ?? null;

                if (!$b) return ['reply' => 'Invalid', 'state' => $state];

                $state['hull_id'] = $b->id;
                $state['hull_text'] = $b->hull_id;
                $state['step'] = 'claim';

                return [
                    'reply' => 'Describe issue:',
                    'state' => $state
                ];

            case 'claim':

                $state['dealer_claim'] = $message;
                $state['step'] = 'confirm_submit';

                return [
                    'reply' => "Create warranty for {$state['hull_text']}?<br><br>{$message}",
                    'options' => [
                        ['label' => 'Submit', 'value' => 'submit'],
                        ['label' => 'Cancel', 'value' => 'cancel']
                    ],
                    'state' => $state
                ];

            case 'confirm_submit':

                if ($message === 'cancel') {
                    return ['reply' => 'Cancelled', 'state' => []];
                }

                $res = Http::post(url('/warrantyclaims/warranty-post'), [
                    'order_id' => $state['hull_id'],
                    'customer_id' => 1,
                    'dealer_claim' => $state['dealer_claim']
                ]);

                return [
                    'reply' => '✅ Warranty created',
                    'state' => []
                ];
        }

        return ['reply' => 'Done', 'state' => []];
    }
}
