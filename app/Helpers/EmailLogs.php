<?php namespace App\Helpers;

use Illuminate\Support\Facades\DB;

/**
 * Email
 */
class EmailLogs
{

    /**
     * Save data in Database
     *
     * @param $userId
     * @param $typeId
     * @param $type
     * @param $to
     * @param $subject
     * @param $body
     * @return void
     */
    public static function sendLogs($userId, $typeId, $type, $to, $subject, $body)
    {


        $store = [
            'user_id'    => $userId,
            'type_id'    => $typeId,
            'type'       => $type,
            'to'         => json_encode($to),
            'subject'    => $subject,
            'body'       => $body,
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        DB::table('email_logs')->insertGetId($store);

    }

}
