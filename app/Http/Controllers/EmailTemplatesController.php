<?php

namespace App\Http\Controllers;

use App\Models\EmailTemplates;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Response;

class EmailTemplatesController extends Controller
{


    public function __construct()
    {
        $this->middleware('permission:admin-dashboard',
            ['only' => ['index', 'create', 'edit', 'update', 'destroy', 'store']]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $data = EmailTemplates::all();

        return view('emailtemplates.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {

        $categories = array(
            'create_boat_order',
            'update_boat_order',
            'boat_order_received_form',
            'update_boat_schedule',
            'create_part_order',
            'resubmitted_part_order',
            'part_notes',
            'update_part_order',
            'create_warranty_claim',
            'status_warranty_claim',
            'warranty_notes',
            'marketplace_added',
            'marketplace_removed',
            'marketplace_interest',
            'marketplace_notinterest',
            'part_tracking_email',
            'warranty_tracking_email',
            'login_otp_email',
        );

        return view('emailtemplates.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {


        $defaultcount = DB::table('email_templates')->where('template_type',
            $request->input('template_type'))->where('user_type', $request->input('user_type'))->get()->count();
        if ($defaultcount == 0) {
            $default = 1;
        } else {
            $default = 0;
        }
        $input = [
            'subject'       => $request->input('title'),
            'body'          => $request->input('ckeditor'),
            'template_type' => $request->input('template_type'),
            'user_type'     => $request->input('user_type'),
            'user_id'       => Auth::id(),
            'default'       => $default,
            'created_at'    => date('Y-m-d H:i:s'),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];

        $db = DB::table('email_templates')->insertGetId($input);

        if ($request->redirect == 'on') {
            return redirect()->route('email-templates.index')->with('success', 'Template Created successfully.');
        } elseif ($request->redirect == 'off') {
            return redirect()->route('email-templates.create')->with('success', 'Template Created successfully.');
        }
    }

    /**
     * Display the specified resource.
     *
     * @param \App\Models\EmailTemplates $emailTemplates
     * @return \Illuminate\Http\Response
     */
    public function show(EmailTemplates $emailTemplates)
    {

        die;

        $queryForEmail = DB::table('boat_order')->select('order_id', 'mfg', 'year', 'model', 'status')
                           ->where('order_id', 153)->first();

        $edit_preferences = DB::table('email_preferences_admin')->select('email')
                              ->where(['type' => 'boat',])->get()->toArray();
        $email = [];
        foreach ($edit_preferences as $value) {
            $email[] = trim($value->email);
        }

        $send = [
            'email'    => $email,
            'order_id' => 153,
            'subject'  => env('APP_NAME') . " - New Boat Order Notification",
            'content'  => [
                'user_name' => Auth::user()->name,
                'brand'     => $queryForEmail->mfg,
                'year'      => $queryForEmail->year,
                'model'     => $queryForEmail->model,
            ],
        ];

        $this->sendEmail($send, "create_boat_order", "admin");
        // return view('emailtemplates.show', compact('emailTemplates'));
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param \App\Models\EmailTemplates $emailTemplates
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {

        $emailtemplates = EmailTemplates::find($id);
        $categories = array(
            'create_boat_order',
            'update_boat_order',
            'boat_order_received_form',
            'update_boat_schedule',
            'create_part_order',
            'resubmitted_part_order',
            'part_notes',
            'update_part_order',
            'create_warranty_claim',
            'status_warranty_claim',
            'warranty_notes',
            'marketplace_added',
            'marketplace_removed',
            'marketplace_interest',
            'marketplace_notinterest',
            'part_tracking_email',
            'warranty_tracking_email',
            'login_otp_email',
        );

        return view('emailtemplates.edit', compact('categories', 'emailtemplates'));
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request   $request
     * @param \App\Models\EmailTemplates $emailTemplates
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //$input = $request->all();

        $emailtemplate = EmailTemplates::find($id);

        // $emailtemplate->update($input);
        $input = [
            'subject'       => $request->input('subject'),
            'body'          => $request->input('ckeditor'),
            'template_type' => $request->input('template_type'),
            'user_type'     => $request->input('user_type'),
            'user_id'       => Auth::id(),
            'updated_at'    => date('Y-m-d H:i:s'),
        ];


        $db = DB::table('email_templates')->where('id', $id)->update($input);
        if ($request->redirect == 'on') {
            return redirect()->route('email-templates.index')->with('success', 'Template Created successfully.');
        } elseif ($request->redirect == 'off') {

            return redirect('/email-templates/' . $id . '/edit')->with('success', 'Template Edited successfully.');
            //return redirect()->route('email-templates.create')->with('success', 'Template Created successfully.');
        }

    }

    /**
     * Remove the specified resource from storage.
     *
     * @param \App\Models\EmailTemplates $emailTemplates
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        $post = EmailTemplates::find($id);

        $name = Auth::user()->name;
        $log = $name . " Deleted Email Template " . $post->subject;
        \LogActivity::addToLog($log, $type = 'emails');

        $del = EmailTemplates::where('id', $id)->where('default', 0)->delete();


        if ($del == 0) {
            return redirect()->route('email-templates.index')->with('success',
                'Template cannot be Deleted please set deafult.');
        } else {
            return redirect()->route('email-templates.index')->with('success', 'Template Deleted successfully.');
        }
    }

    public static function sendEmail($send, $template_type, $user_type)
    {


        $templates = DB::table('email_templates')->where('template_type',
            $template_type)->where('user_type', $user_type)->where('default', 1)->get()->first();


        $subject = $templates->subject;
        $body = $templates->body;
        $body = str_replace('{APP_URL}', env('APP_URL'), $body);
        $body = str_replace('{APP_NAME}', env('APP_NAME'), $body);
        $body = str_replace('{USER_NAME}', @$send[ 'content' ][ 'user_name' ], $body);
        $body = str_replace('{USER_EMAIL}', @$send[ 'content' ][ 'user_email' ], $body);
        $body = str_replace('{BRAND}', @$send[ 'content' ][ 'brand' ], $body);
        $body = str_replace('{YEAR}', @$send[ 'content' ][ 'year' ], $body);
        $body = str_replace('{MODEL}', @$send[ 'content' ][ 'model' ], $body);
        $body = str_replace('{ORDER_ID}', @$send[ 'order_id' ], $body);
        $body = str_replace('{STATUS}', @$send[ 'content' ][ 'status' ], $body);
        $body = str_replace('{NOTES}', @$send[ 'content' ][ 'notes' ], $body);
        $body = str_replace('{NOTES_ADDED_BY}', @$send[ 'content' ][ 'notes_added_by' ], $body);
        $body = str_replace('{MARKET_PRICE}', @$send[ 'content' ][ 'market_price' ], $body);

        $body = str_replace('{PARTS_NAME}', @$send[ 'content' ][ 'parts_name' ], $body);
        $body = str_replace('{TRACKING_ID}', @$send[ 'content' ][ 'trackparts_id' ], $body);

        $body = str_replace('{SCHEDULE_EMAIL}', @$send[ 'content' ][ 'message' ], $body);


        $subject = str_replace('{APP_NAME}', env('APP_NAME'), $subject);
        $subject = str_replace('{ORDER_ID}', @$send[ 'order_id' ], $subject);

        $emails = $send[ 'email' ];
        foreach ($emails as $to_send) {
            Mail::send([], [], function ($message) use ($to_send, $subject, $body) {
                $message->to($to_send)
                        ->subject($subject)->addPart($body, 'text/html');
            });
        }
        /*$send = [
            'email'   => $email,
            'name'    => $emailId->name,
            'subject' => env('APP_NAME') . " - Notification for Part Order ID: $id",
            'id'      => $id,
            'status'  => $mfg_status,
            'message' => '<div>Hey ' . ucfirst($emailId->name) . ',</div><br>
                                <div>Your status for Part Order ID: ' . $id . ' has been updated to Status: ' . $mfg_status . '.</div><br>
                                <div>Please log in to ' . env('APP_URL') . ' for more details. </div>
                                <br><div>Regards,</div>
                                <div>' . env('APP_NAME') . ' Team</div>
                                ',
        ];

        Mail::send([], [], function ($message) use ($send) {
            $message->to($send[ 'email' ])
                    ->subject($send[ 'subject' ])->addPart($send[ 'message' ], 'text/html');
        });*/

    }

    public function MakeDefault(Request $request)
    {

        if ($request->ajax()) {

            $input = $request->all();

            $template_id = $input[ 'e_id' ];
            $template = EmailTemplates::find($template_id);

            $defaultcount = DB::table('email_templates')->where('template_type',
                $template->template_type)->where('user_type', $template->user_type)->get()->count();
            if ($defaultcount == 1) {
                return response()->json(2);
            } elseif ($defaultcount > 1) {


                $default = 1;
                $input = [

                    'default'    => $default,
                    'updated_at' => date('Y-m-d H:i:s'),
                ];


                $db = DB::table('email_templates')->where('id', $template_id)->update($input);

                $tids = DB::table('email_templates')->where('template_type',
                    $template->template_type)->where('user_type', $template->user_type)->where('id', '!=',
                    $template_id)->pluck('id');
                $input = [

                    'default'    => 0,
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                $db = DB::table('email_templates')->whereIn('id', $tids)->update($input);

                return response()->json(1);
            }
            // print_r($input);

            // return response()->json($request);
        }
    }

}
