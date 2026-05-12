<?php

namespace Modules\AdminDashboard\Entities;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Support\Facades\DB;

class Transactions extends Model
{

    use HasFactory;

    protected $fillable = [];

    protected static function newFactory()
    {
        return \Modules\AdminDashboard\Database\factories\TransactionsFactory::new();
    }

    public static function InserTransactions($paymentarray)
    {

        $transaction_id = $paymentarray[ 'tid' ];
        $invoice_id = $paymentarray[ 'invoice_id' ];
        $user_id = $paymentarray[ 'user_id' ];
        $amountd = $paymentarray[ 'amount' ];
        // $transaction_fees = $paymentarray[ 'transactionfees' ];
        $transaction_fees = "";
        $payment_method = $paymentarray[ 'paymentmethod' ];
        $currency = $paymentarray[ 'currency' ];
        $bank_account = $paymentarray[ 'bank_account' ];
        $internal_invoice_reference = $paymentarray[ 'internal_invoice_reference' ];
        $date_added = date('Y-m-d H:m:s', strtotime($paymentarray[ 'date_added' ]));
        $specvalues = array(
            'transaction_id'             => $transaction_id,
            'invoice_id'                 => $invoice_id,
            'user_id'                    => $user_id,
            'amount'                     => $amountd,
            'transaction_fees'           => $transaction_fees,
            'payment_method'             => $payment_method,
            'currency'                   => $currency,
            'date_added'                 => $date_added,
            'bank_account'               => $bank_account,
            'internal_invoice_reference' => $internal_invoice_reference,
            'created_at'                 => Carbon::now(),
            'updated_at'                 => Carbon::now()
        );

        $inserttransactionid = DB::table('payment_transactions')->insertGetId($specvalues);

        return $inserttransactionid;

    }

    public static function InserRefundTransactions($paymentarray)
    {

        $transaction_id = $paymentarray[ 'transactions' ];
        $invoice_id = $paymentarray[ 'invoice_id' ];
        $order_id = $paymentarray[ 'order_id' ];
        $amountd = $paymentarray[ 'amountrefund' ];
        $refundtype = $paymentarray[ 'refundtype' ];
        $refundtransaction_id = "";
        $currency = $paymentarray[ 'currency' ];
        if (isset($paymentarray[ 'refundid' ])) {
            $refundtransaction_id = $paymentarray[ 'refundid' ];
        }
        $transaction_fees = 0.0;
        $refundtypemethod = "";
        if ($refundtype == "manual") {

            $refundtypemethod = "Manual Refund Processed Externally";
        } elseif ($refundtype == "sendtogateway") {

            $refundtypemethod = "Refund through Gateway (Ifsupported by module)";

        }

        $specvalues = array(
            'order_id'               => $order_id,
            'invoice_id'             => $invoice_id,
            'payment_transaction_id' => $transaction_id,
            'amount'                 => $amountd,
            'refundtransaction_id'   => $refundtransaction_id,
            'refund_type'            => $refundtypemethod,
            'transaction_fees'       => $transaction_fees,
            'currency'               => $currency,
            'created_at'             => Carbon::now(),
            'updated_at'             => Carbon::now()
        );

        $insertrefundtransactionid = DB::table('refund_transactions')->insertGetId($specvalues);

        return $insertrefundtransactionid;
    }
}
