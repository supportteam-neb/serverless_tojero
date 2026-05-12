<?php namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Support\Facades\Request;

/**
 * Class NotificationAdminController
 *
 * @package    App\Http\Controllers
 * @author     Acconect
 */
class NotificationAdminController extends Controller
{

    public $userType = ['SuperAdmin', 'admin', 'Admin','master'];

    /**
     *
     */
    public function __construct()
    {

    }

    /**
     * Display a listing of the resource.
     * It will get data of 2 types
     * Already read & Read
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //return view('notification-message-center.bootstrap');
        $isAdmin = Auth::user();
        $admin = $isAdmin->getRoleNames('admin')->toArray();

        if (in_array($admin[ 0 ], $this->userType)) {
            //DB::enableQueryLog();
            $read = DB::table('notification_admin')
                      ->select('notification_admin.id', 'order_id',
                          'user_id', 'status', 'name', 'type', 'title', 'extra',
                          'notification_admin.updated_at as updated')
                      ->join('users', 'users.id', '=', 'notification_admin.user_id')
                      ->where('status', 0)
                      ->where('user_id', Auth::id())
                      ->where('created_by', '!=', Auth::id())
                      ->orderBy('notification_admin.updated_at', 'DESC')
                      ->get()->toArray();
            $read = json_decode(json_encode($read), true);
            $unread = DB::table('notification_admin')
                        ->select('notification_admin.id', 'order_id',
                            'user_id', 'status', 'name', 'type', 'title', 'extra',
                            'notification_admin.updated_at as updated')
                        ->join('users', 'users.id', '=', 'notification_admin.user_id')
                        ->where('status', 1)
                        ->where('user_id', Auth::id())
                        ->where('created_by', '!=', Auth::id())
                        ->orderBy('notification_admin.updated_at', 'DESC')
                        ->get()->toArray();
            $unread = json_decode(json_encode($unread), true);

            return view('notification-message-center.index', ['read' => $read, 'unread' => $unread]);

//            $messages = DB::table('notification_message')
//                          ->select('id', 'subject', 'user_id',
//                              'order_id', 'type', 'view', 'updated_at', 'created_at')
//                          ->where('view', 0)
//                          ->orderBy('id', 'DESC')
//                          ->get()->toArray();
//            $messages = json_decode(json_encode($messages), true);
//
//            foreach ($messages as $key => $msg) {
//                //$messages[ $key ]['new'][]
//                DB::enableQueryLog();
//                $notificationMsgStatus = DB::table('notification_message_status')
//                                           ->select('notification_message_status.id', 'notification_message_id',
//                                               'user_id', 'message_center_id', 'status', 'name',
//                                               'notification_message_status.updated_at as updated')
//                                           ->join('users', 'users.id', '=', 'notification_message_status.user_id')
//                                           ->where('status', 0)
//                                           ->where('user_id', Auth::id())
//                                           ->orderBy('notification_message_status.updated_at', 'DESC')
//                                           ->get()->toArray();
//                dd(DB::getQueryLog());
//                $notificationMsgStatus = json_decode(json_encode($notificationMsgStatus), true);
//
//                foreach ($notificationMsgStatus as $nms) {
//                    if ((int)$msg[ 'id' ] == (int)$nms[ 'notification_message_id' ]) {
//                        //$messages[ $key ][ 'new' ] = $notificationMsgStatus;
//                        $msg[ 'new' ] = $nms; //An important line to check
//                        $output[] = $msg; //An important line to check
//
//                    }
//                }
//                //$messages[] = $notificationMsgStatus;
//                //$messages[ $key ][ 'new' ][ 0 ] = $notificationMsgStatus;
//            }
//            foreach ($messages as $key => $msg) {
//                $notificationMsgStatus = DB::table('notification_message_status')
//                                           ->select('notification_message_status.id', 'notification_message_id',
//                                               'user_id', 'message_center_id', 'status', 'name',
//                                               'notification_message_status.updated_at as updated')
//                                           ->join('users', 'users.id', '=', 'notification_message_status.user_id')
//                                           ->where('status', 1)
//                                           ->where('user_id', Auth::id())
//                                           ->orderBy('notification_message_status.updated_at', 'DESC')
//                                           ->get()->toArray();
//                $notificationMsgStatus = json_decode(json_encode($notificationMsgStatus), true);
//
//                foreach ($notificationMsgStatus as $nms) {
//                    if ((int)$msg[ 'id' ] == (int)$nms[ 'notification_message_id' ]) {
//                        //$messages[ $key ][ 'new' ] = $notificationMsgStatus;
//                        $msg[ 'new' ] = $nms; //An important line to check
//                        $unread[] = $msg; //An important line to check
//
//                    }
//                }
//            }
            //dd(DB::getQueryLog());
        } else {

            $userId = Auth::id();

            $parentusercheck = User::find($userId);

            if ($parentusercheck->parent_company == 0) {

                $parentid = $userId;
            } else {

                $parentid = $parentusercheck->parent_company;
            }

            $userids = DB::table('users')
                         ->where('parent_company', $parentid)->pluck('id')->toArray();

            array_push($userids, $parentid);

            $read = DB::table('notification_user')
                      ->select('notification_user.id', 'order_id',
                          'user_id', 'status', 'name', 'type', 'title', 'extra',
                          'notification_user.updated_at as updated')
                      ->join('users', 'users.id', '=', 'notification_user.user_id')
                      ->where('status', 0)
                     // ->where('user_id', Auth::id())
                     ->whereIn('user_id', $userids)
                      ->where('created_by', '!=', Auth::id())
                      ->orderBy('notification_user.updated_at', 'DESC')
                      ->get()->toArray();
            $read = json_decode(json_encode($read), true);
            $unread = DB::table('notification_user')
                        ->select('notification_user.id', 'order_id',
                            'user_id', 'status', 'name', 'type', 'title', 'extra',
                            'notification_user.updated_at as updated')
                        ->join('users', 'users.id', '=', 'notification_user.user_id')
                        ->where('status', 1)
                        //->where('user_id', Auth::id())
                        ->whereIn('user_id', $userids)
                        ->where('created_by', '!=', Auth::id())
                        ->orderBy('notification_user.updated_at', 'DESC')
                        ->get()->toArray();
            $unread = json_decode(json_encode($unread), true);

            return view('notification-message-center.customer', ['read' => $read, 'unread' => $unread]);
            //abort(403);
        }
    }

    /**
     * Count the no of data to be used in navigation
     *
     * @param Request $request
     * @return int
     */
    public function getCount(Request $request)
    {
        $isAdmin = Auth::user();
        $admin = $isAdmin->getRoleNames('admin')->toArray();
        if (in_array($admin[ 0 ], $this->userType)) {
            $count = DB::table('notification_admin')
                       ->where('user_id', Auth::id())
                       ->where('created_by', '!=', Auth::id())
                       ->where('status', 0)
                       ->count('id');

            return $count;
        } else {

            $userId = Auth::id();

            $parentusercheck = User::find($userId);

            if ($parentusercheck->parent_company == 0) {

                $parentid = $userId;
            } else {

                $parentid = $parentusercheck->parent_company;
            }

            $userids = DB::table('users')
                         ->where('parent_company', $parentid)->pluck('id')->toArray();

            array_push($userids, $parentid);
            $count = DB::table('notification_user')
                       //->where('user_id', Auth::id())
                       ->whereIn('user_id', $userids)
                       ->where('created_by', '!=', Auth::id())
                       ->where('status', 0)
                       ->count('id');

            return $count;
        }
    }

    /**
     * Get data used for Admin & User
     *
     * @param Request $request
     * @return array
     */
    public function menuCenter(Request $request)
    {
        $isAdmin = Auth::user();
        $admin = $isAdmin->getRoleNames('admin')->toArray();
        if (in_array($admin[ 0 ], $this->userType)) {
            $data1 = DB::table('notification_admin')
                       ->select('id', 'user_id', 'order_id', 'type', 'title', 'extra',
                           'created_at', 'status', DB::raw('1 as admin'))
                       ->where('user_id', Auth::id())
                       ->where('created_by', '!=', Auth::id())
                       ->where('status', 0)
                       ->orderBy('updated_at', 'DESC')
                       //->limit(20) //Maximum
                       ->get()->toArray();


            $data2 = DB::table('notification_admin')
                       ->select('id', 'user_id', 'order_id', 'type', 'title', 'extra',
                           'created_at', 'status', DB::raw('1 as admin'))
                       ->where('user_id', Auth::id())
                       ->where('created_by', '!=', Auth::id())
                       ->where('status', 1)
                       ->orderBy('updated_at', 'DESC')
                       ->limit(10) //Maximum
                       ->get()->toArray();

            $data = array_merge($data1, $data2);
            if (count($data) == 0) {
                $data = "1";
            }

            return $data;
        } else {

            $userId = Auth::id();

            $parentusercheck = User::find($userId);

            if ($parentusercheck->parent_company == 0) {

                $parentid = $userId;
            } else {

                $parentid = $parentusercheck->parent_company;
            }

            $userids = DB::table('users')
                         ->where('parent_company', $parentid)->pluck('id')->toArray();

            array_push($userids, $parentid);
            $data1 = DB::table('notification_user')
                       ->select('id', 'user_id', 'order_id', 'type', 'title', 'extra',
                           'created_at', 'status')
                       ->selectRaw('0 as admin')
                       //->where('user_id', Auth::id())
                       ->whereIn('user_id', $userids)
                       ->where('created_by', '!=', Auth::id())
                       ->where('status', 0)
                       ->orderBy('notification_user.updated_at', 'DESC')
                       //->limit(10)
                       ->get()->toArray();


            $data2 = DB::table('notification_user')
                       ->select('id', 'user_id', 'order_id', 'type', 'title', 'extra',
                           'created_at', 'status')
                       ->selectRaw('0 as admin')
                       //->where('user_id', Auth::id())
                       ->whereIn('user_id', $userids)
                       ->where('created_by', '!=', Auth::id())
                       ->where('status', 1)
                       ->orderBy('notification_user.updated_at', 'DESC')
                       ->limit(10)
                       ->get()->toArray();

            $data = array_merge($data1, $data2);
            if (count($data) == 0) {
                $data = "1";
            }

            return $data;
        }
    }

    /**
     * Delete the count
     *
     * @param Request $request
     * @return void
     */
    public function deleteCount(Request $request)
    {
        $isAdmin = Auth::user();
        $admin = $isAdmin->getRoleNames('admin')->toArray();
        if (in_array($admin[ 0 ], $this->userType)) {
            return DB::table('notification_admin')
                     ->where(['user_id' => Auth::id()])
                     ->update(['status' => 1]);
        } else {
            return DB::table('notification_user')
                     ->where(['user_id' => Auth::id()])
                     ->update(['status' => 1]);
        }

    }

    /**
     * Read
     *
     * @param Request $request
     * @param         $id
     * @return int
     */
    public function read(Request $request, $id)
    {

        $isAdmin = Auth::user();
        $admin = $isAdmin->getRoleNames('admin')->toArray();
        if (in_array($admin[ 0 ], $this->userType)) {
            $updated = DB::table('notification_admin')
                         ->where('id', $id)->update(['status' => 1]);

            return DB::table('notification_admin')->where('id', $id)
                     ->update(['updated_at' => Carbon::now()]);
        } else {

            $updated = DB::table('notification_user')
                         ->where('id', $id)->update(['status' => 1]);

            return DB::table('notification_user')->where('id', $id)
                     ->update(['updated_at' => Carbon::now()]);
        }

    }

    /**
     * Unread
     *
     * @param Request $request
     * @param         $id
     * @return int
     */
    public function unread(Request $request, $id)
    {
        $updated = DB::table('notification_admin')
                     ->where('id', $id)->update(['status' => 0]);

        return DB::table('notification_admin')->where('id', $id)
                 ->update(['updated_at' => Carbon::now()]);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function notificationUser(Request $request)
    {
        $read = DB::table('notification_user')
                  ->select('notification_user.id', 'order_id',
                      'user_id', 'status', 'name', 'type', 'title', 'extra',
                      'notification_user.updated_at as updated')
                  ->join('users', 'users.id', '=', 'notification_user.user_id')
                  ->where('status', 0)
                  ->where('user_id', Auth::id())
                  ->orderBy('notification_user.updated_at', 'DESC')
                  ->get()->toArray();
        $read = json_decode(json_encode($read), true);
        $unread = DB::table('notification_user')
                    ->select('notification_user.id', 'order_id',
                        'user_id', 'status', 'name', 'type', 'title', 'extra',
                        'notification_user.updated_at as updated')
                    ->join('users', 'users.id', '=', 'notification_user.user_id')
                    ->where('status', 1)
                    ->where('user_id', Auth::id())
                    ->orderBy('notification_user.updated_at', 'DESC')
                    ->get()->toArray();
        $unread = json_decode(json_encode($unread), true);

        return view('notification-message-center.customer', ['read' => $read, 'unread' => $unread]);
    }

    /**
     * @param Request $request
     * @param         $id
     * @return int
     */
    public function readUser(Request $request, $id)
    {
        $updated = DB::table('notification_user')
                     ->where('id', $id)->update(['status' => 1]);

        return DB::table('notification_user')->where('id', $id)
                 ->update(['updated_at' => Carbon::now()]);

    }

    /**
     * @param Request $request
     * @param         $id
     * @return int
     */
    public function unreadUser(Request $request, $id)
    {
        $updated = DB::table('notification_user')
                     ->where('id', $id)->update(['status' => 0]);

        return DB::table('notification_user')->where('id', $id)
                 ->update(['updated_at' => Carbon::now()]);
    }

    /**
     * Change Status
     *
     * @param Request $request
     */
    public function checked(Request $request)
    {
        $id = (int)$request->id;
        $adminColor = DB::table('notification_admin')
                        ->where(['id' => $id, 'user_id' => Auth::id()])
                        ->update(['status' => 1]);
        $userColor = DB::table('notification_user')
                       ->where(['id' => $request->id, 'user_id' => Auth::id()])
                       ->update(['status' => 1]);

        return;
    }

    /**
     * @param Request $request
     * @param         $id
     * @return int
     */
    public function clickUpdate(Request $request, $orderId)
    {
        return DB::table('notification_user')->where(['order_id' => $orderId, 'user_id' => $request->user_id])
                 ->update(['updated_at' => Carbon::now(), 'status' => 1,]);
    }

    public function clickUpdateAdmin(Request $request, $orderId)
    {
        return DB::table('notification_admin')->where(['order_id' => $orderId, 'user_id' => $request->user_id])
                 ->update(['updated_at' => Carbon::now(), 'status' => 1,]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param \Illuminate\Http\Request $request
     * @param int                      $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param int $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
