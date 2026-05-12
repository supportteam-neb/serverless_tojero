<?php

namespace App\Http\Controllers;

use App\Helpers\NotificationMessageCenter;
use App\Models\WarrantyAttachments;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Modules\BoatModule\Http\Controllers\BoatOrdersController;
use App\Services\DealerAssistance\PartOrderFlow;

class DealerAssistanceController extends Controller
{

    public function chat(Request $request)
    {
        $msg = strtolower(trim($request->message));
        $state = session('chat_state', []);
        $user = auth()->user()->name ?? 'there';
        /* ================= INTENT DETECTION (ENTRY) ================= */

        $intent = $this->detectIntent($msg);

        // Only trigger intent if no active flow
        if (empty($state['flow'])) {

            if ($intent === 'warranty') {

                $state = [
                    'flow' => 'warranty',
                    'step' => 'select_manufacturer'
                ];

                session(['chat_state' => $state]);

                return $this->select_manufacturer('', $state);
            }

            if ($intent === 'part_order') {

                $state = [
                    'flow' => 'part_order',
                    'step' => 'po_select_manufacturer'
                ];

                session(['chat_state' => $state]);

                return app(\App\Services\DealerAssistance\PartOrderFlow::class)
                    ->handle('', $state);
            }
        }

        /* ================= INIT ================= */

        if ($msg === 'init') {

            // AUTO RESUME PART FLOW
            if (($state['flow'] ?? '') === 'part_order' && !empty($state['step'])) {
                return app(\App\Services\DealerAssistance\PartOrderFlow::class)
                    ->handle('', $state);
            }

            // AUTO RESUME WARRANTY FLOW
            if (($state['flow'] ?? '') === 'warranty' && !empty($state['step'])) {

                $step = $state['step'];

                if (method_exists($this, $step)) {
                    return $this->$step('', $state);
                }
            }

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

        /* ================= RESET / DONE ================= */

        if ($msg === 'done' || $msg === 'reset') {

            session()->forget('chat_state');

            return response()->json([
                'reply' => $msg === 'done'
                    ? '✅ Flow completed. Starting fresh...'
                    : '🔄 Starting new flow...',
                'options' => [
                    ['label' => '🔧 Warranty Claim', 'value' => 'warranty'],
                    ['label' => '📦 Part Order', 'value' => 'part_order']
                ]
            ]);
        }

        /* ================= RESUME ================= */

        if ($msg === 'resume') {

            if (($state['flow'] ?? '') === 'part_order') {
                return app(\App\Services\DealerAssistance\PartOrderFlow::class)
                    ->resume($state);
            }

            return $this->resume($state);
        }

        /* ================= START FLOWS (BUTTONS) ================= */

        if ($msg === 'warranty') {

            $state = [
                'flow' => 'warranty',
                'step' => 'select_manufacturer'
            ];

            session(['chat_state' => $state]);

            return $this->select_manufacturer('', $state);
        }

        if ($msg === 'part_order') {

            $state = [
                'flow' => 'part_order',
                'step' => 'po_select_manufacturer'
            ];

            session(['chat_state' => $state]);

            return app(\App\Services\DealerAssistance\PartOrderFlow::class)
                ->handle('', $state);
        }

        /* ================= FORCE PART FLOW (CRITICAL) ================= */

        if (($state['flow'] ?? '') === 'part_order') {
            return app(\App\Services\DealerAssistance\PartOrderFlow::class)
                ->handle($msg, $state);
        }

        /* ================= WARRANTY GLOBAL SHORTCUTS ================= */

        if (
            ($state['flow'] ?? '') === 'warranty' &&
            !empty($state['warranty_id']) &&
            in_array($msg, ['parts', 'labour', 'notes', 'attachment', 'summary'])
        ) {
            $state['step'] = 'post_create_options';
            session(['chat_state' => $state]);

            return $this->post_create_options($msg, $state);
        }

        /* ================= NAVIGATION ================= */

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

        if ($msg === 'back_boat') {

            $state['step'] = 'select_boat';
            session(['chat_state' => $state]);

            return $this->select_boat('', $state);
        }

        if (str_starts_with($msg, 'open_received_')) {

            $orderId = str_replace('open_received_', '', $msg);

            return response()->json([
                'reply' => 'Opening Received Report...',
                'redirect' => url("product-orders/$orderId/edit")
            ]);
        }

        /* ================= SAFETY ================= */

        if (empty($state['flow'])) {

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

        /* ================= STEP EXECUTION ================= */

        $step = $state['step'] ?? 'start';

        if (method_exists($this, $step)) {
            return $this->$step($msg, $state);
        }

        /* ================= FAILSAFE ================= */

        session()->forget('chat_state');

        return response()->json([
            'reply' => '⚠️ Something went wrong. Restarting...',
            'options' => [
                ['label' => 'Start Again', 'value' => 'warranty']
            ]
        ]);
    }

    private function detectIntent($msg)
    {
        $msg = strtolower($msg);

        $msg = str_replace(
            ['file', 'create', 'submit', 'make', 'add', 'start'],
            'start',
            $msg
        );

        // Warranty
        if (preg_match('/\b(warranty|claim)\b/', $msg)) {
            return 'warranty';
        }

        // Part Order
        if (preg_match('/\b(part|order|po)\b/', $msg)) {
            return 'part_order';
        }

        return null;
    }

    // ================= STEP 1 =================
    private function start($msg, $state)
    {

        $user = auth()->user()->name ?? 'there';
        if ($msg === 'warranty') {

            $state[ 'step' ] = 'select_manufacturer';
            session(['chat_state' => $state]);

            return $this->select_manufacturer('', $state);
        }

        return response()->json([
            'reply' => "👋 <b>Hi {$user}!</b><br><br>
How can I help you today?<br><br>
• File a warranty claim<br>
• Create a part order<br><br>
Or choose an option below 👇",
            'options' => [
                ['label' => '🛠 Warranty Claim', 'value' => 'warranty'],
                ['label' => '📦 Part Order', 'value' => 'part_order']
            ]
        ]);
    }

    private function select_manufacturer($msg, $state)
    {
        // ? ALWAYS show options if no selection yet
        if ($msg === '' || !isset($state[ 'manufacturers' ])) {

            $user = DB::table('users')
                      ->select('warranty')
                      ->where('id', auth()->id())
                      ->first();

            $boat = json_decode($user->warranty, true);

            $manufacturers = is_array($boat)
                ? DB::table('boat_modules')
                    ->where(function ($q) use ($boat) {
                        foreach ($boat as $b) {
                            $q->orWhere('name', 'LIKE', '%' . $b . '%');
                        }
                    })
                    ->get()
                : collect();

            if ($manufacturers->isEmpty()) {

                session()->forget('chat_state');

                return response()->json([
                    'reply'   => 'No manufacturers configured for your account.',
                    'options' => [
                        ['label' => 'Start Again', 'value' => 'warranty']
                    ]
                ]);
            }

            // ✅ STORE AS ARRAY (consistent)
            $state[ 'manufacturers' ] = $manufacturers->map(function ($m) {
                return [
                    'id'   => $m->id,
                    'name' => $m->name
                ];
            })->values()->toArray();

            session(['chat_state' => $state]);

            $options = collect($state['manufacturers'])->map(function ($m, $i) {
                return [
                    'label' => $m['name'],
                    'value' => (string)$i
                ];
            })->values()->toArray();

// ✅ ADD BACK BUTTON
            $options[] = [
                'label' => '⬅ Back',
                'value' => 'back_main'
            ];

            return response()->json([
                'reply'   => 'Select Manufacturer:',
                'options' => $options
            ]);
        }

        // ? VALIDATE INPUT
        if ( !is_numeric($msg) || !isset($state[ 'manufacturers' ][ (int)$msg ])) {
            return response()->json([
                'reply'   => 'Please select a valid manufacturer',
                'options' => collect($state[ 'manufacturers' ])->map(function ($m, $i) {
                    return [
                        'label' => $m[ 'name' ],   // ✅ FIXED
                        'value' => (string)$i
                    ];
                })->values()->toArray()
            ]);
        }

        $selected = $state[ 'manufacturers' ][ (int)$msg ];

        // ✅ FIXED (array access)
        $state[ 'manufacturer_id' ] = $selected[ 'id' ];
        $state[ 'manufacturer_name' ] = $selected[ 'name' ];
        $state[ 'step' ] = 'select_boat';

        session(['chat_state' => $state]);

        return $this->select_boat('', $state);
    }

    // ================= STEP 2 =================
    private function select_boat($msg, $state)
    {

        // 🚨 BLOCK if manufacturer not selected
        if (empty($state[ 'manufacturer_id' ])) {

            $state[ 'step' ] = 'select_manufacturer';
            session(['chat_state' => $state]);

            return $this->select_manufacturer('', $state);
        }


        if ($msg === '') {

            $query = DB::table('boat_order')
                       ->where('user_id', auth()->id())
                       ->whereNotNull('hull_id')
                       ->where('delete_status', 0);

            if ( !empty($state[ 'manufacturer_name' ])) {
                $query->where('mfg', 'LIKE', '%' . $state[ 'manufacturer_name' ] . '%');
            }

            $boats = $query->limit(5)->get();

            $state[ 'boats' ] = $boats->map(function ($b) {
                return [
                    'id'      => $b->order_id,
                    'hull_id' => $b->hull_id,
                    'label'   => "{$b->hull_id} - {$b->mfg} {$b->model}"
                ];
            })->toArray();

            session(['chat_state' => $state]);

            $options = collect($state[ 'boats' ])->map(function ($b, $i) {
                return [
                    'label' => $b[ 'label' ],
                    'value' => (string)$i
                ];
            })->toArray();

            $options[] = [
                'label' => 'Search Global Boats',
                'value' => 'global'
            ];

            $options[] = ['label' => 'Main Menu', 'value' => 'back_main'];

            return response()->json([
                'reply'   => 'Select boat:',
                'options' => $options
            ]);
        }

        if ($msg === 'global') {
            $state[ 'step' ] = 'global_search';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Enter HULL (min 3 characters, partial allowed)'
            ]);
        }

        if ( !is_numeric($msg) || !isset($state[ 'boats' ][ (int)$msg ])) {
            return response()->json([
                'reply' => 'Please select a valid boat'
            ]);
        }

        $selected = $state[ 'boats' ][ (int)$msg ];

        $boat = DB::table('boat_order')
                  ->where('order_id', $selected[ 'id' ])
                  ->first();

        $customer = DB::table('customers')
                      ->leftJoin('customer_products', function ($join) {
                          $join->on('customers.id', '=', 'customer_products.customer_id');
                      })
                      ->where('customer_products.hull_id', $boat->hull_id)
                      ->where('customer_products.transfered_to', 0)
                      ->select('customers.*')
                      ->first();


        $state['boat'] = $boat;
        $state['customer'] = $customer;

// ? CHECK RECEIVED FORM
        $received = DB::table('boat_order_received_form')
                      ->where('order_id', $boat->order_id)
                      ->first();

// ? CHECK OWNERSHIP
        $isOwner = $boat->user_id == auth()->id();

        if (!$received && $isOwner) {
            $state['step'] = 'received_form_start';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => "⚠️ Received Report not filed.\n\nWould you like to fill it now?",
                'options' => [
                    ['label' => 'Start Received Form', 'value' => 'start_received'],
                    ['label' => 'Cancel', 'value' => 'resume']
                ]
            ]);
        }

        if (!$customer && !$received) {

            if ($isOwner) {
                // ✅ USER'S OWN BOAT → allow received form
                return response()->json([
                    'reply' => "⚠️ Received Report not filed for this boat.\n\nPlease complete the Received Report before creating a warranty claim.",
                    'options' => [
                        [
                            'label' => 'Go to Received Report',
                            'value' => 'open_received_' . $boat->order_id
                        ],
                        [
                            'label' => 'Select Another Boat',
                            'value' => 'back_boat'
                        ]
                    ]
                ]);
            } else {
                // ❌ NOT USER'S BOAT → block
                return response()->json([
                    'reply' => "⚠️ Received Report not available.\n\nPlease contact administrator.",
                    'options' => [
                        [
                            'label' => 'Select Another Boat',
                            'value' => 'back_boat'
                        ]
                    ]
                ]);
            }
        }

// ✅ CONTINUE NORMAL FLOW
        $state['step'] = 'confirm_product';
        session(['chat_state' => $state]);


        $reply = "Manufacturer: {$boat->mfg}
Model: {$boat->model} ({$boat->year})
HULL: {$boat->hull_id}
Status: {$boat->mfg_status}";

        if ($customer) {
            $reply .= "\nCustomer: {$customer->firstname} {$customer->lastname}";
        } else {
            $reply .= "\n⚠️ No customer assigned";
        }

        return response()->json([
            'reply'   => $reply . "\n\nIs this correct product?",
            'options' => [
                ['label' => 'Yes', 'value' => 'yes'],
                ['label' => 'No', 'value' => 'no']
            ]
        ]);
    }

    // ================= GLOBAL SEARCH =================
    private function global_search($msg, $state)
    {
        $search = trim($msg);

        if (strlen($search) < 3) {
            return response()->json([
                'reply' => 'Enter at least 3 characters of HULL'
            ]);
        }

        $boats = DB::table('boat_order')
                   ->where('delete_status', 0)
                   ->whereNotNull('hull_id')
                   ->whereRaw('LOWER(hull_id) LIKE ?', ['%' . strtolower($search) . '%']) // ✅ FIX
                   ->limit(5)
                   ->get();

        if ($boats->isEmpty()) {
            return response()->json([
                'reply' => "No boats found for '{$search}'. Try different characters."
            ]);
        }

        $state['boats'] = $boats->map(function ($b) {
            return [
                'id' => $b->order_id,
                'hull_id' => $b->hull_id,
                'label' => "{$b->hull_id} - {$b->mfg} {$b->model}"
            ];
        })->toArray();

        $state['step'] = 'select_boat';
        session(['chat_state' => $state]);

        return response()->json([
            'reply' => 'Select boat:',
            'options' => collect($state['boats'])->map(function ($b, $i) {
                return [
                    'label' => $b['label'],
                    'value' => (string)$i
                ];
            })->toArray()
        ]);
    }

    // ================= CONFIRM =================
    private function confirm_product($msg, $state)
    {
        if ($msg === 'no') {
            $state[ 'step' ] = 'select_manufacturer';
            session(['chat_state' => $state]);

            return $this->select_manufacturer('', $state);
        }

        if ($msg === 'yes') {

            if ( !$state[ 'customer' ]) {

                $state[ 'step' ] = 'ask_customer_action';
                session(['chat_state' => $state]);

                return response()->json([
                    'reply'   => 'No customer assigned. What would you like to do?',
                    'options' => [
                        ['label' => 'Select Existing Customer', 'value' => 'existing_customer'],
                        ['label' => 'Add New Customer', 'value' => 'new_customer'],
                        ['label' => 'Dealer Stock', 'value' => 'dealer_stock']
                    ]
                ]);
            }

            // IF CUSTOMER EXISTS → CREATE CLAIM
            $state[ 'step' ] = 'ask_dealer_claim';
            session(['chat_state' => $state]);

            return $this->ask_dealer_claim('', $state);
        }

        return response()->json([
            'reply' => 'Please select Yes or No'
        ]);
    }

    // ================= CUSTOMER ACTION =================
    private function ask_customer_action($msg, $state)
    {
        if ($msg === 'dealer_stock') {

            $state[ 'step' ] = 'ask_dealer_claim';
            session(['chat_state' => $state]);

            return $this->ask_dealer_claim('', $state);
        }

        if ($msg === 'existing_customer') {

            $dealer_id = auth()->id();

            $parentuser = DB::table('users')->where('id', $dealer_id)->first();

            $parentid = ($parentuser->parent_company == 0)
                ? $dealer_id
                : $parentuser->parent_company;

            $userids = DB::table('users')
                         ->where('parent_company', $parentid)
                         ->pluck('id')
                         ->toArray();

            array_push($userids, $parentid);

            // ✅ SAME LOGIC AS YOUR MAIN SYSTEM
            $customers = DB::table('customers')
                           ->whereIn('customers.dealer', $userids)
                           ->where('in_customer', 1)
                           ->where('customers.delete_status', 0)
                           ->orderBy('customers.updated_at', 'DESC')
                           ->limit(5)
                           ->get();

            if ($customers->isEmpty()) {
                return response()->json([
                    'reply'   => 'No customers found.',
                    'options' => [
                        ['label' => 'Add New Customer', 'value' => 'new_customer'],
                        ['label' => 'Dealer Stock', 'value' => 'dealer_stock']
                    ]
                ]);
            }

            // store only needed data
            $state[ 'customers' ] = $customers->map(function ($c) {
                return [
                    'id'   => $c->id,
                    'name' => $c->firstname . ' ' . $c->lastname
                ];
            })->toArray();

            $state[ 'step' ] = 'select_customer';
            session(['chat_state' => $state]);

            return response()->json([
                'reply'   => 'Select customer:',
                'options' => collect($state[ 'customers' ])->map(function ($c, $i) {
                    return [
                        'label' => $c[ 'name' ],
                        'value' => (string)$i
                    ];
                })->toArray()
            ]);
        }

        if ($msg === 'new_customer') {

            $state[ 'step' ] = 'add_customer_first';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Enter First Name'
            ]);
        }

        return response()->json([
            'reply' => 'Please select an option'
        ]);
    }

    // ================= SELECT CUSTOMER =================
    private function select_customer($msg, $state)
    {
        if ( !is_numeric($msg) || !isset($state[ 'customers' ][ (int)$msg ])) {
            return response()->json([
                'reply' => 'Please select a valid customer'
            ]);
        }

        $customer = $state[ 'customers' ][ (int)$msg ];

        // ✅ ASSIGN CUSTOMER TO BOAT
        DB::table('customer_products')->insert([
            'customer_id'   => $customer[ 'id' ],
            'hull_id'       => $state[ 'boat' ]->hull_id,
            'date_owned'    => now(),
            'transfered_to' => 0,
            'created_at'    => now(),
            'updated_at'    => now()
        ]);

        $state[ 'step' ] = 'ask_dealer_claim';
        session(['chat_state' => $state]);

        return $this->ask_dealer_claim('', $state);
    }

    // ================= ADD CUSTOMER =================
    private function add_customer_first($msg, $state)
    {
        $state[ 'first_name' ] = $msg;
        $state[ 'step' ] = 'add_customer_last';
        session(['chat_state' => $state]);

        return response()->json(['reply' => 'Enter Last Name']);
    }

    private function add_customer_last($msg, $state)
    {
        $state[ 'last_name' ] = $msg;
        $state[ 'step' ] = 'add_customer_email';
        session(['chat_state' => $state]);

        return response()->json(['reply' => 'Enter Email']);
    }

    private function add_customer_email($msg, $state)
    {
        $customerId = DB::table('customers')->insertGetId([
            'firstname'  => $state[ 'first_name' ],
            'lastname'   => $state[ 'last_name' ],
            'email'      => $msg,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('customer_products')->insert([
            'customer_id'   => $customerId,
            'hull_id'       => $state[ 'boat' ]->hull_id,
            'date_owned'    => now(),
            'transfered_to' => 0,
            'created_at'    => now(),
            'updated_at'    => now()
        ]);

        $state[ 'step' ] = 'ask_dealer_claim';
        session(['chat_state' => $state]);

        return $this->ask_dealer_claim('', $state);
    }

    private function ask_dealer_claim($msg, $state)
    {
        // first time → ask input
        if ($msg === '') {
            return response()->json([
                'reply' => 'Enter Dealer Claim #'
            ]);
        }

        // save dealer claim
        $state[ 'dealer_claim' ] = $msg;
        $state[ 'step' ] = 'create_claim';

        session(['chat_state' => $state]);

        return $this->create_claim('', $state);
    }

    // ================= FINAL STEP =================
    private function create_claim($msg, $state)
    {
        $boat = $state[ 'boat' ];

        $request = new \Illuminate\Http\Request([
            'order_id'       => $boat->order_id,
            'customer_id'    => isset($state[ 'customer' ]->id) ? $state[ 'customer' ]->id : 0,
            'dealer_claim'   => $state[ 'dealer_claim' ] ?? null,
            'hull_id_text'   => $boat->hull_id,
            'manufacture_id' => $state[ 'manufacturer_id' ] ?? null
        ]);

        $controller = new \App\Http\Controllers\WarrantyClaimsController();
        $response = $controller->storeWarrantyClaims($request);

        $data = json_decode($response->getContent(), true);
        $id = $data[ 'id' ] ?? null;

        $state[ 'warranty_id' ] = $id;
        $state[ 'step' ] = 'post_create_options';

        session(['chat_state' => $state]);

        return response()->json([
            'reply'   => "✅ Warranty Created\nDealer Claim #: {$state['dealer_claim']}\nID: {$id}",
            'options' =>
                [
                    ['label' => '➕ Add Parts', 'value' => 'parts'],
                    ['label' => '🔧 Add Labour', 'value' => 'labour'],
                    ['label' => '📝 Add Notes', 'value' => 'notes'],
                    ['label' => '📎 Add Attachment', 'value' => 'attachment'],
                    ['label' => '📊 View Summary', 'value' => 'summary'],
                    ['label' => '✅ Finish', 'value' => 'done']
                ]

        ]);
    }

    private function post_create_options($msg, $state)
    {
        if ($msg === 'parts') {

            $state[ 'step' ] = 'part_type';
            unset($state[ 'parts' ], $state[ 'selected_part' ]);

            session(['chat_state' => $state]);

            return response()->json([
                'reply'   => 'How would you like to add part?',
                'options' => [
                    ['label' => 'Search Part', 'value' => 'search_part'],
                    ['label' => 'Custom Part', 'value' => 'custom_part'],
                    ['label' => 'Cancel', 'value' => 'resume']
                ]
            ]);
        }

        // ✅ FIXED ATTACHMENT FLOW
        if ($msg === 'attachment') {

            $state[ 'step' ] = 'post_create_options'; // stay here
            session(['chat_state' => $state]);

            return response()->json([
                'reply'         => 'Upload files below:',
                'show_dropzone' => true,
                'warranty_id'   => $state[ 'warranty_id' ],
                'options'       => $this->postClaimOptions()
            ]);
        }

        if ($msg === 'labour') {

            $state[ 'step' ] = 'labor_type';
            session(['chat_state' => $state]);

            return response()->json([
                'reply'   => 'How would you like to add labor?',
                'options' => [
                    ['label' => 'Standard Labor', 'value' => 'standard_labor'],
                   ['label' => 'Cancel', 'value' => 'resume']
                   /* ['label' => 'Custom Labor', 'value' => 'custom_labor']*/
                ]
            ]);
        }

        if ($msg === 'notes') {

            $state[ 'step' ] = 'add_note';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Enter note'
            ]);
        }

        if ($msg === 'done') {
            session()->forget('chat_state');

            return response()->json([
                'reply'   => 'Claim completed ✅',
                'options' => [
                    ['label' => 'New Warranty', 'value' => 'warranty']
                ]
            ]);
        }

        return response()->json([
            'reply'   => 'Choose an option',
            'options' => $this->postClaimOptions()
        ]);
    }

    private function add_note($msg, $state)
    {
        $msg = trim($msg);

        if ($msg === '') {
            return response()->json([
                'reply' => 'Note cannot be empty. Enter note'
            ]);
        }

        // build request
        $request = request()->merge([
            'user_id'     => auth()->id(),
            'warranty_id' => $state[ 'warranty_id' ],
            'note_desc'   => $msg
        ]);

        // force ajax
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');

        $note = app(\App\Http\Controllers\WarrantyClaimsController::class)
            ->AddNewNote($request);

        // reset step
        $state[ 'step' ] = 'post_create_options';
        session(['chat_state' => $state]);

        $noteText = $note->notes ?? $msg;
        $userName = $note->name ?? auth()->user()->name;

        return response()->json([
            'reply'   => "📝 {$userName}: {$noteText}",
            'options' => $this->postClaimOptions()
        ]);
    }

    private function part_type($msg, $state)
    {

        if ($msg === 'resume') {
            return $this->chat(new Request(['message' => 'resume']));
        }
        if ($msg === 'search_part') {

            $state[ 'step' ] = 'part_search';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Search part by name or number (or click cancel)',
                'options' => [
                    ['label' => 'Cancel', 'value' => 'resume']
                ]
            ]);
        }

        if ($msg === 'custom_part') {

            $state[ 'step' ] = 'custom_part_desc';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Enter Part Description'
            ]);
        }

        return response()->json([
            'reply' => 'Please select an option',
            'options' => [
                ['label' => 'Search Part', 'value' => 'search_part'],
                ['label' => 'Custom Part', 'value' => 'custom_part'],
                ['label' => 'Cancel', 'value' => 'resume']
            ]
        ]);
    }

    private function part_search($msg, $state)
    {


        if ($msg === 'resume' || $msg === 'cancel') {
            $state['step'] = 'post_create_options';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Back to options',
                'options' => $this->postClaimOptions()
            ]);
        }
        $boat = $state[ 'boat' ];

        $request = new \Illuminate\Http\Request([
            'manufacturer_id' => $state[ 'manufacturer_id' ] ?? 0,
            'order_id'        => $boat->order_id,
            'searchTerm'      => $msg,
            'page'            => 1
        ]);

       /* $controller = new \App\Http\Controllers\Parts\AddPartsOrder(); // 🔁 change
        $response = $controller->apiSearchProductParts($request);*/

        $response = app(\App\Http\Controllers\Parts\AddPartsOrder::class)
            ->apiSearchProductParts($request);

        $data = $response->getData(true);

        if (empty($data[ 'results' ])) {
            return response()->json([
                'reply' => 'No parts found. Try again or cancel.',
                'options' => [
                    ['label' => 'Cancel', 'value' => 'resume']
                ]
            ]);
        }

        // save parts
        $state[ 'parts' ] = $data[ 'results' ];
        $state[ 'step' ] = 'select_part';

        session(['chat_state' => $state]);

        $options = collect($data['results'])->map(function ($p, $i) {
            return [
                'label' => $p['text'],
                'value' => (string)$i
            ];
        })->toArray();

// ✅ ADD CANCEL
        $options[] = [
            'label' => 'Cancel',
            'value' => 'resume'
        ];

        return response()->json([
            'reply'   => 'Select part:',
            'options' => $options
        ]);
    }

    private function getManufacturerId($mfg)
    {
        return DB::table('boat_modules')
                 ->where('name', 'LIKE', "%{$mfg}%")
                 ->value('id');
    }

    private function select_part($msg, $state)
    {


        if ($msg === 'resume') {
            $state['step'] = 'post_create_options';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Cancelled',
                'options' => $this->postClaimOptions()
            ]);
        }
        $part = $state[ 'parts' ][ $msg ] ?? null;

        if ( !$part) {
            return response()->json(['reply' => 'Invalid selection']);
        }

        $state[ 'selected_part' ] = $part;
        $state[ 'step' ] = 'part_qty';

        session(['chat_state' => $state]);

        return response()->json([
            'reply'   => "Selected:\n{$part['text']}\n\nEnter quantity",
            'options' => [
                ['label' => 'Cancel', 'value' => 'resume'] // ✅ ADD
            ]
        ]);
    }

    private function part_qty($msg, $state)
    {

        if ($msg === 'resume') {
            $state['step'] = 'post_create_options';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Cancelled',
                'options' => $this->postClaimOptions()
            ]);
        }
        $state[ 'qty' ] = (int)$msg;

        // ✅ your rule
        $state[ 'dns' ] = 0;

        return $this->save_part('', $state);
    }

    private function part_ship($msg, $state)
    {
        $state[ 'do_not_ship' ] = $msg === 'yes' ? 1 : 0;

        return $this->save_part('', $state);
    }

    private function save_part($msg, $state)
    {
        $part = $state[ 'selected_part' ];

        $data = app(\App\Http\Controllers\WarrantyClaimsController::class)
            ->buildEditData($state[ 'warranty_id' ]);

        $parts = $data[ 'total_parts' ] ?? 0;

        $shipping = $data[ 'total_shipping_cost' ] ?? 0;

        $partpercentage = $data['partpercentage'] ?? 0;

        $total_labor_cost = $data[ 'total_labor_cost' ] ?? 0;

        $warranty = DB::table('warranty')
                      ->select('total_labor', 'total_shipping')
                      ->where('id', $state[ 'warranty_id' ])
                      ->first();

        $request = request()->merge([
            'user_id'         => auth()->id(),
            'part_id'         => $part[ 'id' ],
            'qty'             => $state[ 'qty' ],
            'dns'             => 0,
            'manufacturer_id' => $state[ 'manufacturer_id' ] ?? 0,
            'warranty_id'     => $state[ 'warranty_id' ],
            'partpercentage'  => $partpercentage,
            'total_labor'     => $total_labor_cost ?? 0,
            'total_shipping'  => $shipping ?? 0
        ]);

        app(\App\Http\Controllers\WarrantyClaimsController::class)
            ->AddPartWarranty($request);

        // cleanup
        unset($state[ 'selected_part' ], $state[ 'qty' ]);

        $state[ 'step' ] = 'post_create_options';
        session(['chat_state' => $state]);

        return response()->json([
            'reply'   => "✅ Part added",
            'options' => $this->postClaimOptions()
        ]);
    }

    private function custom_part_desc($msg, $state)
    {

        if ($msg === 'resume') {
            $state['step'] = 'post_create_options';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Cancelled',
                'options' => $this->postClaimOptions()
            ]);
        }

        $state[ 'part_desc' ] = $msg;
        $state[ 'step' ] = 'custom_part_qty';

        session(['chat_state' => $state]);

        return response()->json([
            'reply' => 'Enter Quantity'
        ]);
    }

    private function custom_part_qty($msg, $state)
    {

        if ($msg === 'resume') {
            $state['step'] = 'post_create_options';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Cancelled',
                'options' => $this->postClaimOptions()
            ]);
        }

        $state[ 'qty' ] = (int)$msg;

        // ✅ AUTO VALUES
        $state[ 'dns' ] = 0;
        $state[ 'price' ] = 1;

        $state[ 'step' ] = 'custom_part_comment';

        session(['chat_state' => $state]);

        return response()->json([
            'reply' => 'Add comment (or type skip)'
        ]);
    }

    private function custom_part_comment($msg, $state)
    {

        if ($msg === 'resume') {
            $state['step'] = 'post_create_options';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Cancelled',
                'options' => $this->postClaimOptions()
            ]);
        }
        $state[ 'comment' ] = $msg === 'skip' ? '' : $msg;

        return $this->save_custom_part($state);
    }

    private function save_custom_part($state)
    {


        $data = app(\App\Http\Controllers\WarrantyClaimsController::class)
            ->buildEditData($state[ 'warranty_id' ]);

        $parts = $data[ 'total_parts' ] ?? 0;

        $shipping = $data[ 'total_shipping_cost' ] ?? 0;

        $partpercentage = $data['partpercentage'] ?? 0;

        $total_labor_cost = $data[ 'total_labor_cost' ] ?? 0;

        $request = request()->merge([
            'user_id'         => auth()->id(),
            'part_desc'       => $state[ 'part_desc' ],
            'unit_price'      => 1,
            'comments'        => $state[ 'comment' ],
            'quanity_value'   => $state[ 'qty' ],
            'dns'             => 0,
            'manufacturer_id' => $state[ 'manufacturer_id' ] ?? 0,
            'warranty_id'     => $state[ 'warranty_id' ],
            'total_parts'     =>$parts ?? 0,
            'total_labor'     =>$total_labor_cost ?? 0,
            'total_shipping'  => $shipping ?? 0
        ]);

        /* $controller = new \App\Http\Controllers\WarrantyClaimsController();
         $controller->AddNewPartWarranty($request);*/
        app(\App\Http\Controllers\WarrantyClaimsController::class)
            ->AddNewPartWarranty($request);
        // cleanup
        unset(
            $state[ 'part_desc' ],
            $state[ 'qty' ],
            $state[ 'comment' ]
        );

        $state[ 'step' ] = 'post_create_options';
        session(['chat_state' => $state]);

        return response()->json([
            'reply'   => "✅ Custom Part Added\n{$request->part_desc} (Qty: {$request->quanity_value})",
            'options' => [
                ['label' => '➕ Add More Parts', 'value' => 'parts'],
                ['label' => 'Done', 'value' => 'resume']
            ]
        ]);
    }

    private function postClaimOptions()
    {
        return [
            ['label' => '➕ Add Parts', 'value' => 'parts'],
            ['label' => '🔧 Add Labour', 'value' => 'labour'],
            ['label' => '📝 Add Notes', 'value' => 'notes'],
            ['label' => '📎 Add Attachment', 'value' => 'attachment'],
            ['label' => '📊 View Summary', 'value' => 'summary'],
            ['label' => '✅ Finish', 'value' => 'done']
        ];
    }

    public function dropzoneStore(Request $request)
    {


        $organizationkey = Session::get('organization_key');
        $env = env('AWS_SERVER') . '/' . $organizationkey;
        $userid = DB::table('warranty')
                    ->where('id', $request->warranty_iddropzone)
                    ->first()
            ->user_id;
        $image = $request->file('file');
        $fileInfo = $image->getClientOriginalName();
        $filename = pathinfo($fileInfo, PATHINFO_FILENAME);
        $extension = pathinfo($fileInfo, PATHINFO_EXTENSION);
        $file_name = $filename . '-' . time() . '.' . $extension;
        //  $image->move(public_path('uploads/gallery'),$file_name);
        Storage::disk('s3')->putFileAs(
            $env . '/' . $userid . '/warrantyattachments/' . $request->warranty_iddropzone,
            $image,
            $file_name
        );

        $imageUpload = new WarrantyAttachments();
        $imageUpload->warranty_id = $request->warranty_iddropzone;
        $imageUpload->created_by = Auth::id();
        $imageUpload->user_id = $userid;


        $imageUpload->original_filename = $fileInfo;
        $imageUpload->filename = $file_name;
        $imageUpload->save();

        $insert = DB::getPdo()->lastInsertId();

        $lastinsert = DB::table('warranty_attachments')
                        ->select('warranty_attachments.*', 'users.name')
                        ->join('users', 'warranty_attachments.created_by', '=', 'users.id')
                        ->where('warranty_attachments.id', $insert)->first();


        $name = Auth::user()->name;
        $log = $name . " added new Attachment <b>Warranty Claim ID: " . $request->warranty_iddropzone . "</b><br>Image Name:  " . $file_name . '';
        \OrderLogActivity::OrderaddToLog($log, $type = 'warranty', $request->warranty_iddropzone);
        NotificationMessageCenter::adminNotification(Auth::id(), $request->warranty_iddropzone, 'warranty', $log);

        return response()->json(['success' => $file_name, 'lastinsert' => $lastinsert]);
    }

    private function labor_type($msg, $state)
    {


        if ($msg === 'resume') {
            return $this->chat(new Request(['message' => 'resume']));
        }

        if ($msg === 'standard_labor') {


            $labors = DB::table('warranty_labor_group')->distinct()->select('*')
                        ->where('mfg', $state[ 'manufacturer_id' ])
                        ->get();

            $state[ 'labor_groups' ] = $labors->map(fn($l) => [
                'id'   => $l->id,
                'name' => $l->group
            ])->toArray();

            $state[ 'step' ] = 'select_labor_group';
            session(['chat_state' => $state]);

            return response()->json([
                'reply'   => 'Select Labor Group',
                'options' => collect($state[ 'labor_groups' ])->map(function ($g, $i) {
                    return [
                        'label' => $g[ 'name' ],
                        'value' => (string)$i
                    ];
                })->toArray()
            ]);
        }

        if ($msg === 'custom_labor') {

            $state[ 'step' ] = 'custom_labor_name';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Enter Labor Name'
            ]);
        }

        return response()->json([
            'reply' => 'Invalid option',
            'options' => [
                ['label' => 'Standard Labor', 'value' => 'standard_labor'],
                ['label' => 'Cancel', 'value' => 'resume']
            ]
        ]);
    }

    private function select_labor_group($msg, $state)
    {

        if ($msg === 'resume') {
            $state['step'] = 'post_create_options';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Cancelled',
                'options' => $this->postClaimOptions()
            ]);
        }

        $group = $state[ 'labor_groups' ][ $msg ] ?? null;

        if ( !$group) {
            return response()->json(['reply' => 'Invalid group']);
        }

        // ✅ USE CORRECT TABLE
        $items = DB::table('warranty_labor_option')
                   ->where('mfg', $state['manufacturer_id'])
                   ->where('group', $group['id']) // ✅ CORRECT
                   ->get(['id', 'labor_item']);

        if ($items->isEmpty()) {
            return response()->json([
                'reply' => 'No labor items found for this group'
            ]);
        }

        $state[ 'labor_items' ] = $items->map(fn($i) => [
            'id'   => $i->id,
            'name' => $i->labor_item
        ])->toArray();

        $state[ 'selected_group' ] = $group;
        $state[ 'step' ] = 'select_labor_item';

        session(['chat_state' => $state]);

        return response()->json([
            'reply'   => 'Select Labor Item',
            'options' => collect($state[ 'labor_items' ])->map(function ($i, $k) {
                return [
                    'label' => $i[ 'name' ],
                    'value' => (string)$k
                ];
            })->toArray()
        ]);
    }

    private function select_labor_item($msg, $state)
    {

        if ($msg === 'resume') {
            $state['step'] = 'post_create_options';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Cancelled',
                'options' => $this->postClaimOptions()
            ]);
        }

        $item = $state['labor_items'][$msg] ?? null;

        if (!$item) {
            return response()->json(['reply' => 'Invalid selection']);
        }

        // ? GET FULL ITEM FROM DB (IMPORTANT)
        $laborItem = DB::table('warranty_labor_option')
                       ->where('id', $item['id'])
                       ->first();

        if (!$laborItem) {
            return response()->json(['reply' => 'Labor item not found']);
        }

        // ? AUTO SET HOURS FROM DB
        $state['selected_labor_item'] = $item;
        $state['labor_hours'] = $laborItem->hours ?? 1; // fallback

        session(['chat_state' => $state]);

        return $this->save_labor($state); // ? DIRECT SAVE
    }

    private function save_labor($state)
    {
        $data = app(\App\Http\Controllers\WarrantyClaimsController::class)
            ->buildEditData($state[ 'warranty_id' ]);

        $parts = $data[ 'total_parts' ] ?? 0;

        $shipping = $data[ 'total_shipping_cost' ] ?? 0;

        $hourrate = $data['hourrate'] ?? 0;

        $request = request()->merge([
            'user_id'        => auth()->id(),
            'warranty_id'    => $state[ 'warranty_id' ],
            'groupid'        => $state[ 'selected_group' ][ 'id' ],
            'laboritemid'    => $state[ 'selected_labor_item' ][ 'id' ],
            'laborcomment'   => $state[ 'labor_comment' ] ?? '',
            'hourrate'       => $hourrate,
            'laborhours'     => $state[ 'labor_hours' ],
            'flatfee'        => 0,
            'total_parts'    => $parts ?? 0,
            'total_shipping' => $shipping ?? 0
        ]);

        // ✅ FORCE AJAX (CRITICAL)
        $request->headers->set('X-Requested-With', 'XMLHttpRequest');

        $labor = app(\App\Http\Controllers\WarrantyClaimsController::class)
            ->AddNewLabor($request);
        $laborName = $state['selected_labor_item']['name'] ?? 'Labor';
        // cleanup
        unset(
            $state[ 'selected_group' ],
            $state[ 'selected_labor_item' ],
            $state[ 'labor_hours' ],
            $state[ 'labor_comment' ]
        );

        $state[ 'step' ] = 'post_create_options';
        session(['chat_state' => $state]);

        return response()->json([
            'reply'   => "? Labor added: {$laborName} ({$request->laborhours} hrs)",
            'options' => $this->postClaimOptions()
        ]);
    }

    private function claim_summary($state)
    {
        $data = app(\App\Http\Controllers\WarrantyClaimsController::class)
            ->buildEditData($state[ 'warranty_id' ]);

        $parts = $data[ 'total_parts' ] ?? 0;
        $labor = $data[ 'total_labor_cost' ] ?? 0;
        $shipping = $data[ 'total_shipping_cost' ] ?? 0;
        $total = $data[ 'total_claim' ] ?? 0;

        $notesCount = count($data[ 'notes' ] ?? []);
        $attachmentsCount = count($data[ 'attachments' ] ?? []);

        return response()->json([
            'reply'   => "📊 Claim Summary

🧩 Parts: $parts
🔧 Labor: $labor
🚚 Shipping: $shipping

📝 Notes: $notesCount
📎 Attachments: $attachmentsCount

💰 Total Claim: $total",
            'options' => [
                ['label' => '➕ Add Parts', 'value' => 'parts'],
                ['label' => '🔧 Add Labour', 'value' => 'labour'],
                ['label' => '📝 Add Notes', 'value' => 'notes'],
                ['label' => '📎 Add Attachment', 'value' => 'attachment'],
                ['label' => '✅ Finish', 'value' => 'done']
            ]
        ]);
    }

    private function received_form_start($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if ($msg === 'start_received') {

            $state['received'] = [];
            $state['step'] = 'received_dealer_rep';

            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Enter Dealer Rep Name',
                'options' => [['label' => 'Cancel', 'value' => 'resume']]
            ]);
        }

        return response()->json(['reply' => 'Invalid option']);
    }

    private function validateInput($msg, $rules)
    {
        $msg = trim(strip_tags($msg)); // sanitize

        if (in_array('required', $rules) && $msg === '') {
            return 'This field is required';
        }

        if (in_array('date', $rules) && !strtotime($msg)) {
            return 'Invalid date format (YYYY-MM-DD)';
        }

        if (in_array('yesno', $rules)) {
            $msg = ucfirst(strtolower($msg));
            if (!in_array($msg, ['Yes', 'No'])) {
                return 'Please select Yes or No';
            }
        }

        if (in_array('max:255', $rules) && strlen($msg) > 255) {
            return 'Maximum 255 characters allowed';
        }

        return null;
    }

    private function received_dealer_rep($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if ($error = $this->validateInput($msg, ['required'])) {
            return response()->json(['reply' => $error]);
        }

        $state['received']['dealer_rep'] = $msg;
        $state['step'] = 'received_date';

        session(['chat_state' => $state]);

        return response()->json([
            'reply' => 'Enter Date Received (YYYY-MM-DD)',
            'options' => [['label' => 'Cancel', 'value' => 'resume']]
        ]);
    }

    private function received_date($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if ($error = $this->validateInput($msg, ['required','date'])) {
            return response()->json(['reply' => $error]);
        }

        $state['received']['date_received_at_dealership'] = date('Y-m-d', strtotime($msg));
        $state['step'] = 'received_damage';

        session(['chat_state' => $state]);

        return response()->json([
            'reply' => 'Was there damage during transit?',
            'options' => [
                ['label' => 'Yes', 'value' => 'Yes'],
                ['label' => 'No', 'value' => 'No'],
                ['label' => 'Cancel', 'value' => 'resume']
            ]
        ]);
    }

    private function received_damage($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if ($error = $this->validateInput($msg, ['required','yesno'])) {
            return response()->json(['reply' => $error]);
        }

        $msg = ucfirst(strtolower($msg));

        $state['received']['damage_during_transit'] = $msg;
        $state['step'] = 'received_missing_parts';

        session(['chat_state' => $state]);

        return response()->json([
            'reply' => 'Any missing parts?',
            'options' => [
                ['label' => 'Yes', 'value' => 'Yes'],
                ['label' => 'No', 'value' => 'No'],
                ['label' => 'Cancel', 'value' => 'resume']
            ]
        ]);
    }

    private function received_missing_parts($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if ($error = $this->validateInput($msg, ['required','yesno'])) {
            return response()->json(['reply' => $error]);
        }

        $msg = ucfirst(strtolower($msg));

        $state['received']['boat_shipped_without'] = $msg;
        $state['step'] = 'received_exterior';

        session(['chat_state' => $state]);

        return response()->json([
            'reply' => 'Describe Cosmetic Exterior Issues',
            'options' => [['label' => 'Cancel', 'value' => 'resume']]
        ]);
    }

    private function received_exterior($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if ($error = $this->validateInput($msg, ['required'])) {
            return response()->json(['reply' => $error]);
        }

        $state['received']['cosmetic_exterior'] = $msg;
        $state['step'] = 'received_interior';

        session(['chat_state' => $state]);

        return response()->json([
            'reply' => 'Describe Cosmetic Interior Issues',
            'options' => [['label' => 'Cancel', 'value' => 'resume']]
        ]);
    }

    private function received_interior($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if ($error = $this->validateInput($msg, ['required'])) {
            return response()->json(['reply' => $error]);
        }

        $state['received']['cosmetic_interior'] = $msg;

        // 🔥 FIX HERE
        $state['step'] = 'received_components';

        session(['chat_state' => $state]);

        return response()->json([
            'reply' => 'Describe Component Discrepancies',
            'options' => [['label' => 'Skip', 'value' => 'skip'], ['label' => 'Cancel', 'value' => 'resume']]
        ]);
    }
    private function received_components($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if ($msg === 'skip') {
            $state['received']['component_discrepancies'] = '';
        } else {
            $state['received']['component_discrepancies'] = $msg;
        }

        $state['step'] = 'received_review';
        session(['chat_state' => $state]);

        return $this->received_review('', $state);
    }

    private function received_review($msg, $state)
    {
        if ($msg === 'resume') return $this->resume($state);

        if ($msg === 'edit') {
            $state['step'] = 'received_dealer_rep';
            session(['chat_state' => $state]);

            return response()->json([
                'reply' => 'Enter Dealer Rep Name again'
            ]);
        }

        if ($msg === 'submit') {
            return $this->received_submit($state);
        }

        $d = $state['received'] ?? [];

        $reply = "📋 <b>Review</b><br><br>
Dealer: " . ($d['dealer_rep'] ?? '-') . "<br>
Date: " . ($d['date_received_at_dealership'] ?? '-') . "<br>
Damage: " . ($d['damage_during_transit'] ?? '-') . "<br>
Missing Parts: " . ($d['boat_shipped_without'] ?? '-') . "<br>
Exterior: " . ($d['cosmetic_exterior'] ?? '-') . "<br>
Interior: " . ($d['cosmetic_interior'] ?? '-') . "<br>
Component Issues: " . (!empty($d['component_discrepancies']) ? $d['component_discrepancies'] : 'None') . "<br><br>
Submit?";

        return response()->json([
            'reply' => $reply,
            'options' => [
                ['label' => '✅ Submit', 'value' => 'submit'],
                ['label' => '✏️ Edit', 'value' => 'edit'],
                ['label' => '❌ Cancel', 'value' => 'resume']
            ]
        ]);
    }

    private function received_submit($state)
    {
        $boat = $state['boat'];
        $data = $state['received'];

        $data = $state['received'] ?? [];

        $data = array_merge([
            'component_discrepancies' => ''
        ], $data);

        $request = new Request([
            'order_id' => $boat->order_id,
            'dealership_name' => auth()->user()->name,
            'hull_sn' => $boat->hull_id,
            'model_year' => $boat->year,
            'boat_model' => $boat->model,
            'today_date' => now()->format('Y-m-d'),

            'dealer_rep' => $data['dealer_rep'],
            'date_received_at_dealership' => $data['date_received_at_dealership'],
            'damage_during_transit' => $data['damage_during_transit'],
            'boat_shipped_without' => $data['boat_shipped_without'],
            'cosmetic_exterior' => $data['cosmetic_exterior'],
            'cosmetic_interior' => $data['cosmetic_interior'],
            'component_discrepancies' => $data['component_discrepancies'] ?? '',
        ]);


        $required = [
            'dealer_rep',
            'date_received_at_dealership',
            'damage_during_transit',
            'boat_shipped_without',
            'cosmetic_exterior',
            'cosmetic_interior',
            'component_discrepancies'
        ];

        foreach ($required as $field) {

            if ($field !== 'component_discrepancies' && empty($data[$field])) {
                return response()->json([
                    'reply' => "Missing required field: $field"
                ]);
            }
        }
        app(BoatOrdersController::class)->customerUpdateForm($request);

        unset($state['received']);

        $state['step'] = 'ask_dealer_claim';
        session(['chat_state' => $state]);

        return response()->json([
            'reply' => "✅ Received Report submitted successfully.\n\nContinuing...",
            'options' => [
                ['label' => 'Continue', 'value' => 'yes']
            ]
        ]);
    }

    private function resume($state)
    {
        if (!empty($state['warranty_id'])) {
            $state['step'] = 'post_create_options';
            $options = $this->postClaimOptions();
        } else {
            $state['step'] = 'select_manufacturer';
            session(['chat_state' => $state]);

            return $this->select_manufacturer('', $state);
        }

        session(['chat_state' => $state]);

        return response()->json([
            'reply' => 'Cancelled',
            'options' => $options
        ]);
    }

}
