<?php

namespace App\Services\DealerAssistance;

use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;

class PartOrderFlow
{
    public function handle($msg, $state)
    {
        $step = $state['step'] ?? 'po_select_manufacturer';

        if (method_exists($this, $step)) {
            return $this->$step($msg, $state);
        }

// ❌ DO NOT RESET HARD
        return response()->json([
            'reply' => 'Something went wrong. Returning to menu.',
            'options' => [
                ['label' => '➕ Add Parts', 'value' => 'parts'],
                ['label' => '➕ Add Custom Part', 'value' => 'custom_part'],
                ['label' => '📎 Add Attachment', 'value' => 'attachments'],
                ['label' => '📝 Add Notes', 'value' => 'notes'],
                ['label' => '📊 View Summary', 'value' => 'review'],
            ]
        ]);
    }

    /* ========================= HULL SEARCH ========================= */

    public function po_search_hull($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if (strlen($msg) < 2) {
            return response()->json(['reply' => 'Enter at least 2 characters']);
        }

        $response = $this->apiHullSearch(new Request([
            'manufacture' => $state['manufacturer_name'],
            'searchTerm'  => $msg
        ]));

        $data = $response->getData(true);

        if (empty($data['results'])) {
            return response()->json(['reply' => '❌ No results found']);
        }

        $state['boats'] = $data['results'];
        $state['step'] = 'po_select_boat';

        session(['chat_state' => $state]);

        $options = collect($data['results'])->map(fn($b, $i) => [
            'label' => $b['text'],
            'value' => (string)$i
        ])->toArray();

        $options[] = ['label' => '🔍 Search Again', 'value' => 'search_hull'];
        $options[] = ['label' => 'Cancel', 'value' => 'resume'];

        return response()->json([
            'reply' => 'Select Hull:',
            'options' => $options
        ]);
    }

    /* ========================= MANUFACTURER ========================= */

    public function po_select_manufacturer($msg, $state)
    {

        $user = auth()->user()->name ?? 'there';
        if ($msg === 'back_main') {
            session()->forget('chat_state');

            return response()->json([
                'reply' => "👋 <b>Hi {$user}!</b><br><br>
How can I help you today?<br><br>
• File a warranty claim<br>
• Create a part order<br><br>
Or choose an option below 👇",
                'options' => [
                    ['label' => '🔧 Warranty Claim', 'value' => 'warranty'],
                    ['label' => '📦 Part Order', 'value' => 'part_order']
                ]
            ]);
        }

        if ($msg === '') {

            $state['flow'] = 'part_order';

            $manufacturers = $this->getAllowedManufacturers();

            if ($manufacturers->isEmpty()) {
                return response()->json(['reply' => '❌ No manufacturers available']);
            }

            $state['manufacturers'] = $manufacturers->map(fn($m) => [
                'id' => $m->id,
                'name' => $m->name
            ])->toArray();

            session(['chat_state' => $state]);

            $options = collect($state['manufacturers'])->map(fn($m, $i) => [
                'label' => $m['name'],
                'value' => (string)$i
            ])->toArray();

            $options[] = ['label' => '⬅ Back', 'value' => 'back_main'];

            return response()->json([
                'reply' => 'Select Manufacturer:',
                'options' => $options
            ]);
        }

        if (!is_numeric($msg) || !isset($state['manufacturers'][(int)$msg])) {
            return response()->json(['reply' => 'Invalid selection']);
        }

        $selected = $state['manufacturers'][(int)$msg];

        $state['manufacturer_id'] = $selected['id'];
        $state['manufacturer_name'] = $selected['name'];
        $state['step'] = 'po_hull_choice';

        session(['chat_state' => $state]);

        return response()->json([
            'reply' => "Selected: {$selected['name']}\n\nSelect Hull?",
            'options' => [
                ['label' => 'Yes', 'value' => 'yes_hull'],
                ['label' => 'No', 'value' => 'no_hull'],
                ['label' => 'Cancel', 'value' => 'resume']
            ]
        ]);
    }

    /* ========================= HULL ========================= */

    public function po_hull_choice($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if ($msg === 'yes_hull') {
            $state['has_hull'] = true;
            $state['step'] = 'po_select_boat';
            session(['chat_state' => $state]);
            return $this->po_select_boat('', $state);
        }

        if ($msg === 'no_hull') {
            $state['has_hull'] = false;
            $state['step'] = 'po_create_draft';
            session(['chat_state' => $state]);
            return $this->po_create_draft($state);
        }

        return response()->json(['reply' => 'Invalid option']);
    }

    public function po_select_boat($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if ($msg === '') {

            $response = $this->apiHullSearch(new Request([
                'manufacture' => $state['manufacturer_name']
            ]));

            $data = $response->getData(true);

            if (empty($data['results'])) {
                return response()->json([
                    'reply' => '❌ No hulls found',
                    'options' => [
                        ['label' => '🔍 Search Again', 'value' => 'search_hull'],
                        ['label' => 'Skip', 'value' => 'skip_hull'],
                        ['label' => 'Cancel', 'value' => 'resume']
                    ]
                ]);
            }

            $state['boats'] = $data['results'];
            session(['chat_state' => $state]);

            $options = collect($data['results'])->map(fn($b, $i) => [
                'label' => $b['text'],
                'value' => (string)$i
            ])->toArray();

            $options[] = ['label' => '🔍 Search', 'value' => 'search_hull'];
            $options[] = ['label' => 'Skip', 'value' => 'skip_hull'];
            $options[] = ['label' => 'Cancel', 'value' => 'resume'];

            return response()->json([
                'reply' => 'Select Hull:',
                'options' => $options
            ]);
        }

        if ($msg === 'search_hull') {
            $state['step'] = 'po_search_hull';
            session(['chat_state' => $state]);
            return response()->json(['reply' => 'Enter Hull ID']);
        }

        if ($msg === 'skip_hull') {
            $state['has_hull'] = false;
            $state['step'] = 'po_create_draft';
            session(['chat_state' => $state]);
            return $this->po_create_draft($state);
        }

        if (!is_numeric($msg) || !isset($state['boats'][(int)$msg])) {
            return response()->json(['reply' => 'Invalid selection']);
        }

        $selected = $state['boats'][(int)$msg];

        $state['boat'] = (object)[
            'order_id' => $selected['id'],
            'hull_id'  => $selected['text'],
            'year'     => $selected['year'] ?? null,
            'model'    => $selected['model'] ?? null
        ];

        $state['has_hull'] = true;
        $state['step'] = 'po_create_draft';

        session(['chat_state' => $state]);

        return $this->po_create_draft($state);
    }

    /* ========================= CREATE DRAFT ========================= */

    public function po_create_draft($state)
    {
        try {
            $controller = app(\App\Http\Controllers\Parts\AddPartsOrder::class);

            $request = new Request([
                'manufacturer_id'   => $state['manufacturer_id'],
                'manufacturer_name' => $state['manufacturer_name'],
                'hull_id'           => $state['has_hull'] ? ($state['boat']->hull_id ?? null) : null,
                'first_submitted'   => now(),
                'last_submitted'    => now(),
            ]);

            $response = $controller->apiCreateQuickDraft($request);
            $data = $response->getData(true);

            if (empty($data['success']) || empty($data['order_id'])) {
                return response()->json(['reply' => '❌ Failed to create order']);
            }

            $state['po_order_id'] = $data['order_id'];
            $state['step'] = 'po_post_options';

            session(['chat_state' => $state]);

            return response()->json([
                'reply' => "✅ Order #{$state['po_order_id']} created",
                'options' => $this->poPostOptions()
            ]);

        } catch (\Exception $e) {
            return response()->json(['reply' => '❌ ' . $e->getMessage()]);
        }
    }

    /* ========================= PART SEARCH ========================= */

    public function po_part_search($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if (strlen($msg) < 2) {
            return response()->json(['reply' => 'Enter at least 2 characters']);
        }

        $controller = app(\App\Http\Controllers\Parts\AddPartsOrder::class);

        $request = new Request([
            'manufacturer_id' => $state['manufacturer_id'],
            'order_id'        => $state['po_order_id'],
            'searchTerm'      => $msg
        ]);

        $response = $controller->apiSearchProductParts($request);
        $data = $response->getData(true);

        if (empty($data['results'])) {
            return response()->json(['reply' => '❌ No parts found']);
        }

        $state['parts'] = $data['results'];
        $state['step'] = 'po_select_part';

        session(['chat_state' => $state]);

        $options = collect($data['results'])->map(fn($p, $i) => [
            'label' => $p['text'],
            'value' => (string)$i
        ])->toArray();

        $options[] = ['label' => '➕ Add Custom Part', 'value' => 'custom_part'];
        $options[] = ['label' => 'Cancel', 'value' => 'resume'];

        if ($msg === 'custom_part') {

            $state['step'] = 'po_custom_part_name';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Enter custom part name:',
                'options' => [
                    ['label' => 'Cancel', 'value' => 'resume']
                ]
            ]);
        }

        return response()->json([
            'reply' => 'Select part:',
            'options' => $options
        ]);
    }

    /* ========================= PART SELECT + SUPERSEDED ========================= */

    public function po_select_part($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if (!is_numeric($msg) || !isset($state['parts'][(int)$msg])) {
            return response()->json(['reply' => 'Invalid selection']);
        }

        $selected = $state['parts'][(int)$msg];

        $controller = app(\App\Http\Controllers\Parts\AddPartsOrder::class);

        $result = $controller->SupersedCheck(new Request(['part_id' => $selected['id']]));
        $data = $result->getData(true);

        if (!empty($data['part'])) {

            $newPart = $data['part'];

            $state['superseded_part'] = [
                'id' => $newPart['id'],
                'text' => $newPart['mfg_part'] . ' - ' . $newPart['part_description']
            ];

            $state['original_part'] = $selected;
            $state['step'] = 'po_superseded_choice';

            session(['chat_state' => $state]);

            return response()->json([
                'reply' => "⚠️ Part superseded\n\nOld: {$selected['text']}\nNew: {$state['superseded_part']['text']}\n\nUse updated part?",
                'options' => [
                    ['label' => 'Use New', 'value' => 'use_new'],
                 //   ['label' => 'Keep Original', 'value' => 'use_old'],
                    ['label' => 'Cancel', 'value' => 'resume']
                ]
            ]);
        }

        $state['selected_part'] = $selected;
        $state['step'] = 'po_part_qty';

        session(['chat_state' => $state]);

        return response()->json([
            'reply' => "Enter quantity:",
            'options' => [['label' => 'Cancel', 'value' => 'resume']]
        ]);
    }

    public function po_superseded_choice($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if ($msg === 'use_new') {
            $state['selected_part'] = $state['superseded_part'];
        } else {
            $state['selected_part'] = $state['original_part'];
        }

        unset($state['superseded_part'], $state['original_part']);

        $state['step'] = 'po_part_qty';
        session(['chat_state' => $state]);

        return response()->json([
            'reply' => 'Enter quantity:',
            'options' => [['label' => 'Cancel', 'value' => 'resume']]
        ]);
    }

    /* ========================= SAVE PART ========================= */

    public function po_part_qty($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if (!is_numeric($msg) || $msg <= 0) {
            return response()->json([
                'reply' => 'Enter valid quantity'
            ]);
        }

        $part = $state['selected_part'];

        $controller = app(\App\Http\Controllers\Parts\AddPartsOrder::class);

        $request = new \Illuminate\Http\Request([
            'order_id' => $state['po_order_id'],
            'quantity' => $msg,
            'year_id'  => $state['boat']->year ?? null,
            'model_id' => null,
            'last_submitted' => now()
        ]);

        $controller->apiEditUpdateTable($request, $part['id']);

        unset($state['selected_part']);

        // 🔥 CHANGE HERE
        $state['step'] = 'po_part_after_add';

        session(['chat_state' => $state]);

        return response()->json([
            'reply' => '✅ Part added successfully\n\nAdd another part?',
            'options' => [
                ['label' => 'Yes (Add More)', 'value' => 'add_more'],
                ['label' => 'No (Back to Menu)', 'value' => 'done_parts']
            ]
        ]);
    }

    public function po_part_after_add($msg, $state)
    {
        if ($msg === 'add_more') {

            $state['step'] = 'po_part_search';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Enter part name or number:',
                'options' => [
                    ['label' => 'Cancel', 'value' => 'resume']
                ]
            ]);
        }

        if ($msg === 'done_parts') {

            $state['step'] = 'po_post_options';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'What would you like to do next?',
                'options' => $this->poPostOptions()
            ]);
        }

        if ($msg === 'resume') {
            return $this->resume($state);
        }

        return response()->json([
            'reply' => 'Select a valid option',
            'options' => [
                ['label' => 'Add More', 'value' => 'add_more'],
                ['label' => 'Back', 'value' => 'done_parts']
            ]
        ]);
    }

    /* ========================= COMMON ========================= */

    public function resume($state)
    {
        if (!empty($state['po_order_id'])) {
            $state['step'] = 'po_post_options';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => "Resuming Order #{$state['po_order_id']}",
                'options' => $this->poPostOptions()
            ]);
        }

        return $this->po_select_manufacturer('', $state);
    }

    private function poPostOptions()
    {
        return [
            ['label' => '➕ Add Parts', 'value' => 'parts'],
            ['label' => '➕ Add Custom Part', 'value' => 'custom_part'],
            ['label' => '📎 Add Attachment', 'value' => 'attachments'],
            ['label' => '📝 Add Notes', 'value' => 'notes'],
            ['label' => '📊 View Summary', 'value' => 'review'],
            ['label' => '✅ Finish', 'value' => 'done'],
           // ['label' => 'Cancel', 'value' => 'resume']
        ];
    }

    private function getAllowedManufacturers()
    {
        $user = DB::table('users')->select('parts')->where('id', auth()->id())->first();
        if (!$user || !$user->parts) return collect();

        $parts = json_decode($user->parts, true);

        return DB::table('part_manufacturer')
                 ->whereIn('id', $parts ?? [])
                 ->get();
    }

    public function po_post_options($msg, $state)
    {
        // FIRST LOAD
        if ($msg === '' || $msg === null) {
            return response()->json([
                'reply' => 'What would you like to do?',
                'options' => $this->poPostOptions()
            ]);
        }

        // ✅ ADD PARTS (YOUR ISSUE)
        if ($msg === 'parts') {

            $state['step'] = 'po_part_search';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Enter part name or number:',
                'options' => [
                    ['label' => 'Cancel', 'value' => 'resume']
                ]
            ]);
        }

        if ($msg === 'custom_part') {

            $state['step'] = 'po_custom_part_name';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Enter custom part name:',
                'options' => [
                    ['label' => 'Cancel', 'value' => 'resume']
                ]
            ]);
        }

        if ($msg === 'attachments') {

            $state['step'] = 'po_attachment_mode';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => "📎 Upload attachments below\n\nClick 'Done' when finished",
                'show_part_dropzone' => true,
                'part_id' => $state['po_order_id'],
                'options' => [
                    ['label' => 'Done Uploading', 'value' => 'done_attachments'],
                    ['label' => 'Cancel', 'value' => 'resume']
                ]
            ]);
        }

        if ($msg === 'done_attachments') {

        $state['step'] = 'po_post_options';
        session(['chat_state' => $state]);

        return response()->json([
            'reply' => '✅ Attachments added successfully',
            'hide_part_dropzone' => true,
            'options' => $this->poPostOptions()
        ]);
    }

        if ($msg === 'notes') {

            $state['step'] = 'po_add_note';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Enter your note:',
                'options' => [
                    ['label' => 'Cancel', 'value' => 'resume']
                ]
            ]);
        }

        if ($msg === 'review') {
            return $this->po_review($msg, $state);
        }

        if ($msg === 'resume') {
            return $this->resume($state);
        }

        // 🔥 CRITICAL FALLBACK (PREVENT RESET)
        return response()->json([
            'reply' => "Invalid input. Please choose an option below:",
            'options' => $this->poPostOptions()
        ]);
    }

    public function apiHullSearch(Request $request)
    {
        $data = [];

        $query = DB::table('boat_order')
                   ->select('order_id', 'mfg', 'year', 'model', 'hull_id')
                   ->whereNotNull('hull_id');

        // Manufacturer filter
        if ($request->manufacture == 'Tige') {
            $query->where(function ($q) use ($request) {
                $q->where('mfg', 'LIKE', "%{$request->manufacture}%")
                  ->orWhere('mfg', 'LIKE', "atx%");
            });
        } else {
            $query->where('mfg', 'LIKE', "%{$request->manufacture}%");
        }

        // Search filter
        if (!empty($request->searchTerm)) {
            $query->where('hull_id', 'like', "{$request->searchTerm}%");
        } else {
            $query->limit(10);
        }

        $results = $query->get();

        foreach ($results as $r) {
            $data[] = [
                "id"   => $r->order_id,
                "text" => $r->hull_id,
                "year" => $r->year,
                "model"=> $r->model
            ];
        }

        return response()->json([
            'results' => $data
        ]);
    }

    public function po_custom_part_name($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if (strlen(trim($msg)) < 2) {
            return response()->json([
                'reply' => 'Enter valid part name'
            ]);
        }

        $state['custom_part'] = [
            'name' => $msg
        ];

        $state['step'] = 'po_custom_part_qty';
        session(['chat_state' => $state]);

        return response()->json([
            'reply' => "Enter quantity for:\n{$msg}",
            'options' => [
                ['label' => 'Cancel', 'value' => 'resume']
            ]
        ]);
    }

    public function po_add_note($msg, $state)
    {
        if ($msg === 'resume') {
            return $this->resume($state);
        }

        if (strlen(trim($msg)) < 2) {
            return response()->json([
                'reply' => 'Enter a valid note'
            ]);
        }

        $request = new \Illuminate\Http\Request([
            'user_id'  => auth()->id(),
            'part_id'  => $state['po_order_id'], // 🔥 IMPORTANT
            'note_desc'=> $msg
        ]);



        // force ajax
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');

        $note = app(\App\Http\Controllers\Parts\AddPartsOrder::class)
            ->AddNewNote($request);

        if (!$note) {
            return response()->json([
                'reply' => '? Failed to add note'
            ]);
        }
        $state['step'] = 'po_post_options';
        session(['chat_state' => $state]);

        return response()->json([
            'reply' => "📝 Note added successfully",
            'options' => $this->poPostOptions()
        ]);
    }

    public function po_custom_part_qty($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if (!is_numeric($msg) || $msg <= 0) {
            return response()->json([
                'reply' => 'Enter valid quantity'
            ]);
        }

        $isDealer = auth()->user()->hasRole('Dealer');

        $retailprice = 0;
        $dealerprice = 0;
        $discount    = null;

        $request = new \Illuminate\Http\Request([
            'order_id'    => $state['po_order_id'],
            'partdesc'    => $state['custom_part']['name'],
            'mfgpart'     => '',
            'mfgcommnt'   => '',
            'retailprice' => $retailprice,
            'dealerprice' => $dealerprice,
            'quantity'    => $msg,
            'uom'         => 'EA',
            'discount'    => $discount
        ]);

        $response = app(\App\Http\Controllers\Parts\AddPartsOrder::class)
            ->PartsModelSpecsAddCustom($request);

        $data = $response->getData(true); // ⭐ FIX

        if (empty($data['success'])) {
            return response()->json([
                'reply' => '❌ Failed to add custom part'
            ]);
        }

        unset($state['custom_part']);

        $state['step'] = 'po_part_after_add';
        session(['chat_state' => $state]);

        return response()->json([
            'reply' => "✅ Custom part added\n\n{$data['part_description']} (Qty: {$data['qty']})\n\nAdd another part?",
            'options' => [
                ['label' => 'Yes (Add More)', 'value' => 'add_more'],
                ['label' => 'No (Back to Menu)', 'value' => 'done_parts']
            ]
        ]);
    }

    public function po_attachment_mode($msg, $state)
    {
        if ($msg === 'done_attachments') {

            $state['step'] = 'po_post_options';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => '📎 Attachments added',
                'hide_part_dropzone' => true, // 🔥 HIDE
                'options' => $this->poPostOptions()
            ]);
        }

        if ($msg === 'resume') {
            return $this->resume($state);
        }

        return response()->json([
            'reply' => 'Upload files or click Done',
            'options' => [
                ['label' => 'Done', 'value' => 'done_attachments']
            ]
        ]);
    }
    public function po_review($msg, $state)
    {
        $controller = app(\App\Http\Controllers\Parts\AddPartsOrder::class);
        $data = $controller->buildEditData($state['po_order_id']);

        $reply = "📦 <b>Order Review</b>\n\n";

        // ================= HEADER =================
        $m = $data['manufacturer'];
        $reply .= "🏭 <b>{$m->manufacturer_name}</b>\n";

        if (!empty($m->unique_id)) {
            $reply .= "🚤 Hull: {$m->unique_id}\n";
        }

        // ================= PARTS =================
        if (!empty($data['part_option'])) {
            $reply .= "\n🔧 <b>Parts</b>\n";

            foreach ($data['part_option'] as $p) {
                $reply .= "• {$p->mfg_part}  <i>(Qty: {$p->qty})</i>\n";
            }
        }

        // ================= CUSTOM PARTS =================
        if (!empty($data['customparts'])) {
            $reply .= "\n🧩 <b>Custom Parts</b>\n";

            foreach ($data['customparts'] as $c) {
                $reply .= "• {$c->part_description}  <i>(Qty: {$c->qty})</i>\n";
            }
        }

        // ================= NOTES =================
        if (!empty($data['notes'])) {
            $reply .= "\n📝 <b>Notes</b>\n";

            foreach ($data['notes'] as $n) {
                $reply .= "• {$n->notes}\n";
            }
        }

        // ================= ATTACHMENTS =================
        if (!empty($data['attachments'])) {
            $reply .= "\n📎 Attachments: <b>" . count($data['attachments']) . "</b>";
        }

        // ================= TOTAL =================
        $totalParts = count($data['part_option'] ?? []) + count($data['customparts'] ?? []);

        $reply .= "\n\n📊 <b>Summary</b>\n";
        $reply .= "• Total Items: <b>{$totalParts}</b>\n";

        if (!auth()->user()->hasRole('Dealer')) {
            $reply .= "• Total Amount: <b>$" . number_format($data['total_amount'], 2) . "</b>\n";
        }

        $state['step'] = 'po_review_actions';
        session(['chat_state' => $state]);

        return response()->json([
            'reply' => $reply,
            'options' => [
                ['label' => '✅ Finish', 'value' => 'done'],
                ['label' => '➕ Add More Parts', 'value' => 'parts'],
                ['label' => '⬅ Back', 'value' => 'resume']
            ]
        ]);
    }

    public function po_review_actions($msg, $state)
    {
        if ($msg === 'submit_order') {

            return response()->json([
                'reply' => '🚀 Order submitted (next step API)',
                'options' => [
                    ['label' => 'Start New', 'value' => 'reset']
                ]
            ]);
        }

        if ($msg === 'parts') {
            $state['step'] = 'po_part_search';
            session(['chat_state' => $state]);

            return $this->po_part_search('', $state);
        }

        if ($msg === 'resume') {
            return $this->resume($state);
        }

        return response()->json([
            'reply' => 'Select valid option'
        ]);
    }

}
