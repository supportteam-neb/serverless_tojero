<?php

namespace App\Services\DealerAssistance;

class DealerAssistantService
{
    protected $parser;
    protected $warranty;

    public function __construct(
        SmartParser $parser,
        WarrantyFlow $warranty
    ) {
        $this->parser = $parser;
        $this->warranty = $warranty;
    }

    public function handle($message, $state)
    {
        // 👉 FIRST LOAD
        if ($message === 'start' && empty($state)) {
            return [
                'reply' => 'What would you like to do?',
                'options' => [
                    ['label' => '🛠 Warranty Claim', 'value' => 'warranty']
                ],
                'state' => []
            ];
        }

        // 👉 PARSE MESSAGE
        $parsed = $this->parser->parse($message);

        // 👉 SET INTENT ONCE
        if (!isset($state['intent']) && $parsed['intent']) {
            $state['intent'] = $parsed['intent'];
            $state['step'] = 'start';
        }

        // 👉 AUTO HIN
        if (!isset($state['hull_id']) && $parsed['hin']) {
            $boat = $this->parser->findBoat($parsed['hin']);

            if ($boat) {
                $state['hull_id'] = $boat->id;
                $state['hull_text'] = $boat->hull_id;
            }
        }

        // 👉 AUTO ISSUE
        if (!isset($state['dealer_claim']) && $parsed['issue']) {
            $state['dealer_claim'] = $parsed['issue'];
        }

        // 👉 ROUTE
        if (($state['intent'] ?? null) === 'warranty') {
            return $this->warranty->handle($message, $state);
        }

        return [
            'reply' => 'Type "warranty" to start',
            'state' => []
        ];
    }
}
