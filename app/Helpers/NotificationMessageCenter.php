<?php namespace App\Helpers;

use App\Models\User;
use http\Env\Response;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

/**
 * NotificationMessageCenter class
 */
class NotificationMessageCenter
{

    /**
     * For user
     *
     * @param $log
     * @param $type
     * @param $orderId
     * @param $userId
     * @return void
     */
    public static function userNotification($userId, $orderId, $type, $title = '', $extra = '')
    {

        if($title != "") {
            $store = [
                'user_id'    => $userId,
                'order_id'   => $orderId,
                'status'     => 0,
                'type'       => $type,
                'title'      => $title,
                'extra'      => $extra,
                'created_by' => Auth::id(),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            return DB::table('notification_user')->insertGetId($store);
        }
    }

    /**
     * For admin
     *
     * @param $userId
     * @param $orderId
     * @param $type
     * @return void
     */
    public static function adminNotification($userId, $orderId, $type, $title = '', $extra = '')
    {
        //Do not touch the below line
        $users = User::role(['admin', 'SuperAdmin'])->get()->toArray();

        if($title != "") {
            foreach ($users as $value) {
                $store = [
                    'user_id'    => (int)$value[ 'id' ],
                    'order_id'   => $orderId,
                    'status'     => 0,
                    'type'       => $type,
                    'title'      => $title,
                    'extra'      => $extra,
                    'created_by' => Auth::id(),
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                DB::table('notification_admin')->insertGetId($store);
            }
        }
    }


    public static function DeleteUserNoteNotification($type, $note_id)
    {
        DB::table('notification_user')
          ->where('type', $type)
          ->where('extra', $note_id)
          ->delete();
    }

    /**
     * Notification for Update
     *
     * @param int    $orderId
     * @param string $title
     * @return void
     */
    public static function newsUpdateNotification(int $orderId, string $title = '')
    {
        $record = DB::table('notification_admin')->where(['order_id' => $orderId])
                    ->update(['title' => $title, 'updated_at' => date('Y-m-d H:i:s'),]);
        $record = DB::table('notification_user')->where(['order_id' => $orderId])
                    ->update(['title' => $title, 'updated_at' => date('Y-m-d H:i:s'),]);
    }

    /**
     * For news section
     *
     * @param $userId
     * @param $orderId
     * @param $type
     * @param $subcategory
     */
    public static function newsNotification($orderId, $type, $subcategory, $title, $extra)
    {
        $users = User::role(['customer', 'dealer', 'Dealer', 'Customer'])->get()->toArray();
        //Hullplan
        if ($subcategory == null) {
            foreach ($users as $value) {
                $store = [
                    'user_id'    => $value[ 'id' ],
                    'order_id'   => $orderId,
                    'status'     => 0,
                    'type'       => $type,
                    'title'      => $title,
                    'extra'      => $extra,
                    'created_at' => date('Y-m-d H:i:s'),
                    'updated_at' => date('Y-m-d H:i:s'),
                ];
                DB::table('notification_user')->insertGetId($store);
            }
        } else {
            //Manufacturer
            foreach ($users as $key => $value) {
                $newsArray = [
                    'id'   => $value[ 'id' ],
                    'news' => json_decode($value[ 'news' ]),
                ];

                $query = DB::table('news_categories')->select('id')
                           ->whereIn('id', $subcategory)
                           ->where('parent_category', 1)
                           ->get()->toArray();
                $query = json_decode(json_encode($query), true);

                foreach ($query as $notificationUser) {
                    if ($newsArray[ 'news' ] != null) {
                        if (in_array($notificationUser[ 'id' ], $newsArray[ 'news' ])) {
                            $store = [
                                'user_id'    => $value[ 'id' ],
                                'order_id'   => $orderId,
                                'status'     => 0,
                                'type'       => $type,
                                'title'      => $title,
                                'extra'      => $extra,
                                'created_at' => date('Y-m-d H:i:s'),
                                'updated_at' => date('Y-m-d H:i:s'),
                            ];
                            //dump($store);
                            DB::table('notification_user')->insertGetId($store);
                            break;
                        }
                    }
                }
            }
        }
    }

}
