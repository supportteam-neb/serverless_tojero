<?php namespace App\Http\Controllers;

use App\Models\Organization;
use App\Models\ProspectiveDealers;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Spatie\Permission\Models\Role;
use App\Models\LogActivity;
use App\Models\OrderLogActivity;
use Illuminate\Http\Request;
use Illuminate\Contracts\Support\Renderable;
use DataTables;
use Carbon\Carbon;

/**
 * Class LoginController
 *
 * @package App\Http\Controllers\HomeController
 * @author  Ashish.Jain
 */
class HomeController extends Controller
{

    public $userType = ['admin', 'Admin'];

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Show the home page
     *
     * @return object
     */
    public function index()
    {
        //dd(Session::all());

        $dbname = Session::get('database_name');

        $user = Auth::user();
        if ( !$user) {
            if ($dbname == "master_details") {

                return redirect('/loginroot');
            } else {
                return view('auth.login');
            }
        }
        //$config = \Config::get('database.connections.mysql');
        //  print_r($config); die;
        if ($user[ 'delete_status' ] == 1) {

            Auth::logout();
            Session::flush();
            abort(403, 'Please Contact System Admin');

        }

        $product_name = $this->getproductname();
        if ($user->hasRole('admin') || $user->hasRole('Admin') || $user->hasRole('SuperAdmin') || $user->hasRole('master')) {


            $users = json_decode($user->news);

            //DB::enableQueryLog();
            $post = DB::table('posts')
                      ->select('posts.id', 'posts.title', 'posts.body', 'category', 'posts.sub_category',
                          'news_categories.name', 'posts.created_at',
                          'posts.updated_at', 'news_categories.name as sub')
                      ->join('news_categories', 'news_categories.id', '=', 'posts.category')
                      ->orderBy('posts.id', 'DESC')->get()->toArray();
            //dd(DB::getQueryLog());

            $Manufacturer = [];
            $Hullplan = [];
            foreach ($post as $value) {
                if ($value->sub == 'Manufacturer') {
                    $jsonDecode = json_decode($value->sub_category);
                    if (is_array($jsonDecode) and $users != null) {
                        $intersect = array_intersect($users, $jsonDecode);
                        if ($intersect == true) {
                            $newsName = DB::table('news_categories')->select('name')
                                          ->whereIn('id', $jsonDecode)->get()->toArray();
                            $value->modules = $newsName;
                            $Manufacturer[] = $value;
                        }
                    }
                }
                if ($value->sub == 'Hullplan') {
                    $Hullplan[] = $value;
                }
            }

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

            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);

            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }
            $allids = array_merge($userids, $dealer_list);


            $logactivities = DB::table('log_activities')
                               ->leftJoin('users', 'log_activities.user_id', '=', 'users.id')
                               ->whereIn('user_id', $allids)
                               ->select('log_activities.*', 'users.name')
                               ->orderBy('log_activities.updated_at', 'DESC')->limit(10)->get()->toArray();

            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $authorizedRoles = ['Dealer', 'Prospective Dealer'];

                $allusers = User::select([
                    'users.id',
                    'users.name',
                    'users.email',
                    'users.phone',
                    'users.state',
                    'users.country',
                    'users.city',
                    'users.longitude',
                    'users.lattitude',
                    //  'countries.name as countryname',
                    //    'countries.sortname as countrycode',
                ])//->leftJoin('countries', 'users.country', '=', 'countries.id')
                                ->where('parent_company', 0)
                                ->where('delete_status', 0)->with('roles')->whereHas('roles',
                        static function ($query) use ($authorizedRoles) {

                            return $query->whereIn('name', $authorizedRoles);

                        })->orderBy('id', 'desc')->get()->toArray();

            } else {

                $authorizedRoles = ['Dealer', 'Prospective Dealer'];

                $allusers = User::select([
                    'users.id',
                    'users.name',
                    'users.email',
                    'users.phone',
                    'users.state',
                    'users.country',
                    'users.city',
                    'users.longitude',
                    'users.lattitude',
                    //  'countries.name as countryname',
                    //    'countries.sortname as countrycode',
                ])//->leftJoin('countries', 'users.country', '=', 'countries.id')
                                ->where('parent_company', 0)
                                ->where('delete_status', 0)->with('roles')->whereHas('roles',
                        static function ($query) use ($authorizedRoles) {

                            return $query->whereIn('name', $authorizedRoles);

                        })->whereIn('id', $dealer_list)
                                ->orderBy('id', 'desc')->get()->toArray();
            }

            $prospectivedealer = [];
            $dealers = [];
            $worldmap = [];

            /* $address = 'Brooklyn, NY, USA';
             $address = str_replace(' ', '+', $address);
             $result = $this->getGeoCode($address);
             echo 'Latitude: ' . $result['lat'] . ', Longitude: ' . $result['lng'];
             die;*/
            $i = 1;
            foreach ($allusers as $entry => $vals) {


                if ($vals[ 'roles' ][ 0 ][ 'name' ] == "Dealer") {

                    $usersarray = [];
                    //  $usersarray[ 'id' ] = $vals[ 'id' ];
                    //   $usersarray[ 'name' ] = $vals[ 'name' ];
                    //  $usersarray[ 'city' ] = $vals[ 'city' ];
                    //  $usersarray[ 'state' ] = $vals[ 'state' ];
                    // $usersarray[ 'countryname' ] = $vals[ 'countryname' ];
                    // $usersarray[ 'latitude' ] = number_format((float)$lat, 2, '.', '');
                    //  $usersarray[ 'longitude' ] = number_format((float)$lon, 2, '.', '');
                    $usersarray[ 'latitude' ] = $vals[ 'lattitude' ];
                    $usersarray[ 'longitude' ] = $vals[ 'longitude' ];
                    $usersarray[ 'href' ] = "/users/" . $vals[ 'id' ] . "?page=dealer";
                    $usersarray[ 'text' ] = array(
                        'position'   => "left",
                        //  'content'    => $vals[ 'name' ],
                        'attrs'      => array('fill' => "green", "font-weight" => "normal"),
                        'attrsHover' => array("fill" => "green", "font-weight" => "bold")
                    );
                    $usersarray[ 'tooltip' ] = array('content' => $vals[ 'name' ]);
                    $usersarray[ 'value' ] = "Dealers";
                    //  $worldmap[ $vals[ 'roles' ][ 0 ][ 'name' ] ][ 'areas' ][ $vals[ 'countrycode' ] ][] = $usersarray;
                    // $dealers[$vals['countrycode']][] = $usersarray;
                    $dealers[ $vals[ 'name' ] ] = $usersarray;

                }
                if ($vals[ 'roles' ][ 0 ][ 'name' ] == "Prospective Dealer") {
                    $usersarray = [];
                    //    $usersarray[ 'id' ] = $vals[ 'id' ];
                    //   $usersarray[ 'name' ] = $vals[ 'name' ];
                    //    $usersarray[ 'city' ] = $vals[ 'city' ];
                    //     $usersarray[ 'state' ] = $vals[ 'state' ];
                    //  $usersarray[ 'countryname' ] = $vals[ 'countryname' ];
                    //$usersarray[ 'latitude' ] = "40.717079,";
                    //$usersarray[ 'longitude' ] = "-74.00116";
                    $usersarray[ 'latitude' ] = $vals[ 'lattitude' ];
                    $usersarray[ 'longitude' ] = $vals[ 'longitude' ];
                    $usersarray[ 'href' ] = "/users/" . $vals[ 'id' ] . "?page=dealer";
                    $usersarray[ 'text' ] = array(
                        'position'   => "left",
                        // 'content'    => $vals[ 'name' ],
                        'attrs'      => array('fill' => "red", "font-weight" => "normal"),
                        'attrsHover' => array("fill" => "red", "font-weight" => "bold")
                    );
                    $usersarray[ 'tooltip' ] = array('content' => $vals[ 'name' ]);
                    $usersarray[ 'value' ] = "Prospective Dealers";

                    //   $worldmap[ $vals[ 'roles' ][ 0 ][ 'name' ] ][ 'areas' ][ $vals[ 'countrycode' ] ][] = $usersarray;
                    // $dealers[$vals['countrycode']][] = $usersarray;
                    $dealers[ $vals[ 'name' ] ] = $usersarray;
                }

                $i + 5;
            }
            // print_r($dealers);

            $start_year = \Carbon\Carbon::createFromFormat('Y-m-d H:s:i',
                date('Y', strtotime("-1 year")) . '-07-01 00:00:00');
            $end_year = \Carbon\Carbon::createFromFormat('Y-m-d H:s:i',
                date('Y', strtotime("-1 year")) . '-06-30 23:59:59');


            if (now() < $start_year) {
                $start_year = $start_year->subYear(1);
            } else {
                $end_year = $end_year->addYear(1);
            }

            $currentdate = strtotime(date('Y-m-d'));
            $last_date = date("Y-m-t", $currentdate);
            $last_date = strtotime($last_date);
            $last_day = date("Y-m-d", $last_date);

            $toyear = $last_day . ' 23:59:59';
            $fromyear = date('Y-m-d', strtotime("-1 year")) . " 00:00:00";
            $fromyearcheck = date("Y-m-d", strtotime("-11 months")) . " 00:00:00";
            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {
                $boatorders = DB::table('boat_order')
                                ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                                ->select('boat_order.*', 'invoices.exchange_rate', 'invoices.master_dealer_price')
                                ->where('boat_order.delete_status', 0)
                                ->where('boat_order.mfg_status', "!=", "Drafted")
                    // ->whereBetween('created_at',[$currentdate,$nextdate])
                                ->whereBetween('boat_order.created_at', [$fromyear, $toyear])
                                ->get()->toArray();


                $partorders = DB::table('part_order')
                                ->select('part_order.*')
                                ->where('part_order.delete_status', 0)
                                ->where('part_order.mfg_status', "!=", "Drafted")
                    // ->whereBetween('created_at',[$currentdate,$nextdate])
                                ->whereBetween('created_at', [$fromyear, $toyear])
                                ->get()->toArray();

                $allboatorders = DB::table('boat_order')
                                   ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                                   ->select('boat_order.*', 'invoices.exchange_rate', 'invoices.master_dealer_price')
                                   ->where('boat_order.delete_status', 0)
                                   ->where('boat_order.mfg_status', "!=", "Drafted")
                                   ->get()->toArray();


                $alltotalusd = 0;
                $alltotalaud = 0;
                $alldepositaud = 0;
                $alldepositusd = 0;

                $alltransactionsusd = DB::table("payment_transactions")->where('currency', 'usd')->get()->sum("amount");
                $allrefundusd = DB::table("refund_transactions")->where('currency', 'usd')->get()->sum("amount");
                $alldepositusd = $alldepositusd + $alltransactionsusd - $allrefundusd;
                $alltransactionsaud = DB::table("payment_transactions")->where('currency', 'aud')->get()->sum("amount");
                $allrefundaud = DB::table("refund_transactions")->where('currency', 'aud')->get()->sum("amount");
                $alldepositaud = $alldepositaud + $alltransactionsaud - $allrefundaud;
            } else {
                $boatorders = DB::table('boat_order')
                                ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                                ->select('boat_order.*', 'invoices.exchange_rate', 'invoices.master_dealer_price')
                                ->where('boat_order.delete_status', 0)
                                ->where('boat_order.mfg_status', "!=", "Drafted")
                                ->whereIn('boat_order.user_id', $dealer_list)
                    // ->whereBetween('created_at',[$currentdate,$nextdate])
                                ->whereBetween('boat_order.created_at', [$fromyear, $toyear])
                                ->get()->toArray();


                $partorders = DB::table('part_order')
                                ->select('part_order.*')
                                ->where('part_order.delete_status', 0)
                                ->where('part_order.mfg_status', "!=", "Drafted")
                                ->whereIn('part_order.user_id', $dealer_list)
                    // ->whereBetween('created_at',[$currentdate,$nextdate])
                                ->whereBetween('created_at', [$fromyear, $toyear])
                                ->get()->toArray();


                $allboatorders = DB::table('boat_order')
                                   ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                                   ->select('boat_order.*', 'invoices.exchange_rate', 'invoices.master_dealer_price')
                                   ->where('boat_order.delete_status', 0)
                                   ->whereIn('boat_order.user_id', $dealer_list)
                                   ->where('boat_order.mfg_status', "!=", "Drafted")
                                   ->get()->toArray();


                $alltotalusd = 0;
                $alltotalaud = 0;
                $alldepositaud = 0;
                $alldepositusd = 0;

                $alltransactionsusd = DB::table("payment_transactions")->where('currency', 'usd')->whereIn('user_id',
                    $dealer_list)->get()->sum("amount");

                $allrefundusd = DB::table("refund_transactions")->leftJoin('boat_order', 'refund_transactions.order_id',
                    '=', 'boat_order.order_id')->where('refund_transactions.currency',
                    'usd')->whereIn('boat_order.user_id', $dealer_list)->get()->sum("refund_transactions.amount");


                //  $allrefundusd = DB::table("refund_transactions")->where('currency', 'usd')->get()->sum("amount");
                $alldepositusd = $alldepositusd + $alltransactionsusd - $allrefundusd;
                $alltransactionsaud = DB::table("payment_transactions")->where('currency', 'aud')->whereIn('user_id',
                    $dealer_list)->get()->sum("amount");

                $allrefundaud = DB::table("refund_transactions")->leftJoin('boat_order', 'refund_transactions.order_id',
                    '=', 'boat_order.order_id')->where('refund_transactions.currency',
                    'aud')->whereIn('boat_order.user_id', $dealer_list)->get()->sum("refund_transactions.amount");
                // $allrefundaud = DB::table("refund_transactions")->where('currency', 'aud')->get()->sum("amount");
                $alldepositaud = $alldepositaud + $alltransactionsaud - $allrefundaud;


            }
            foreach ($allboatorders as $boatorder) {
                $percentage = DB::table('users')->select('*')->where('id', $boatorder->user_id)->first();
                $per = 0;
                $product_percentage = json_decode(@$percentage->product_percentage, true) ?? [];

                $boatname = $boatorder->mfg;
                $boat_modules = DB::table('boat_modules')
                                  ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

                $boat_id = $boat_modules->id;
                $per = @$product_percentage[ $boat_id ] ?? 0;


                $field_name = "retail_price";
                $baseFieldName = 'retail_price';
                // if ($user->hasPermissionTo('retail-price')) {

                //   $field_name = "retail_price";
                //  $baseFieldName = 'retail_price';
                // } elseif ($user->hasPermissionTo('dealer-price')) {
                //  $field_name = "dealer_cost";
                // $baseFieldName = 'dealer_price';
                //  }
                $childproduct = DB::table('boat_order_child_product_trailer_option')
                                  ->select('*')
                                  ->where('order_id', $boatorder->order_id)
                                  ->first();

                $additems = DB::table("invoice_items")->where('order_id',
                    $boatorder->order_id)->get()->sum("amount");

                if (@$boatorder->master_dealer_price > 0) {

                    $master_total = $boatorder->master_dealer_price + $additems;
                    $finalusd = $master_total;
                    $nomaster = 0;
                } else {

                    $master_total = $boatorder->total_amount + $additems;
                    $nomaster = 1;
                    $finalusd = $master_total;
                }


                if ($boatorder->exchange_rate > 0) {
                    $aud_con = ($master_total / $boatorder->exchange_rate);
                    $aud_gst = ($master_total / $boatorder->exchange_rate) * 0.1;

                    $aud_final = $aud_gst + $aud_con;

                    //return number_format((float)$aud_final, 2, '.', '');
                    $alltotalaud = $alltotalaud + $aud_final;

                }

                if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                    $priceDB = DB::table('boat_models_options_specifications')
                                 ->select($field_name, 'model_options_id', 'description')->where('id',
                            $childproduct->child_model_options_id)->get()->first();
                    if ($per >= 0) {

                        $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                        $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                    }
                    // $totalamount = $master_total - $newprice;
                    //  $final = $totalamount + $childproduct->total_amount;

                    $childtrailersselecteds = json_decode($childproduct->data);

                    $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                    $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

                    $totalamount = $master_total - $basedealerchildprice;
                    $finalusd = $totalamount + $childproduct->total_amount;

                    // return number_format((float)$final, 2, '.', '');
                    //  return $final;
                }

                $alltotalusd = $alltotalusd + $finalusd;

            }

            $jan = 0;
            $feb = 0;
            $mar = 0;
            $apr = 0;
            $may = 0;
            $jun = 0;
            $jul = 0;
            $aug = 0;
            $sep = 0;
            $oct = 0;
            $nov = 0;
            $dec = 0;
            $partjan = 0;
            $partfeb = 0;
            $partmar = 0;
            $partapr = 0;
            $partmay = 0;
            $partjun = 0;
            $partjul = 0;
            $partaug = 0;
            $partsep = 0;
            $partoct = 0;
            $partnov = 0;
            $partdec = 0;
            $tigeorder1 = 0;
            $atxorder1 = 0;
            $supraorder1 = 0;
            $moombaorder1 = 0;
            $barlettaorder1 = 0;
            $tigeorder2 = 0;
            $atxorder2 = 0;
            $supraorder2 = 0;
            $moombaorder2 = 0;
            $barlettaorder2 = 0;

            $tigeorder3 = 0;
            $atxorder3 = 0;
            $supraorder3 = 0;
            $moombaorder3 = 0;
            $barlettaorder3 = 0;

            $tigeorder4 = 0;
            $atxorder4 = 0;
            $supraorder4 = 0;
            $moombaorder4 = 0;
            $barlettaorder4 = 0;

            $totalusd = 0;
            $totalaud = 0;
            $depositaud = 0;
            $depositusd = 0;

            $todayusd = 0;
            $todayaud = 0;
            $monthusd = 0;
            $monthaud = 0;
            $yearusd = 0;
            $yearaud = 0;

            $current_year = date('Y');
            $current_month = date('n');

            foreach ($boatorders as $boatorder) {


                $created_at = $boatorder->created_at;
                $month = date("n", strtotime($created_at));

                $current_year = date("Y");
                //echo $current_year; die;
                $boatname = $boatorder->mfg;
                if ($month > 6 && $month < 10) {
                    if ($created_at > $fromyearcheck) {
                        if (stripos($boatname, 'tige') !== false) {

                            $tigeorder1 = $tigeorder1 + 1;
                        }
                        if (stripos($boatname, 'supra') !== false) {

                            $supraorder1 = $supraorder1 + 1;
                        }
                        if (stripos($boatname, 'moomba') !== false) {

                            $moombaorder1 = $moombaorder1 + 1;
                        }
                        if (stripos($boatname, 'atx') !== false) {

                            $atxorder1 = $atxorder1 + 1;
                        }
                        if (stripos($boatname, 'barletta') !== false) {

                            $barlettaorder1 = $barlettaorder1 + 1;
                        }
                    }

                }
                if ($month > 9 && $month <= 12) {

                    if ($created_at > $fromyearcheck) {
                        if (stripos($boatname, 'tige') !== false) {

                            $tigeorder2 = $tigeorder2 + 1;
                        }
                        if (stripos($boatname, 'supra') !== false) {

                            $supraorder2 = $supraorder2 + 1;
                        }
                        if (stripos($boatname, 'moomba') !== false) {

                            $moombaorder2 = $moombaorder2 + 1;
                        }
                        if (stripos($boatname, 'atx') !== false) {

                            $atxorder2 = $atxorder2 + 1;
                        }
                        if (stripos($boatname, 'barletta') !== false) {

                            $barlettaorder2 = $barlettaorder2 + 1;
                        }
                    }
                }
                if ($month > 0 && $month < 4) {
                    if ($created_at > $fromyearcheck) {

                        if (stripos($boatname, 'tige') !== false) {

                            $tigeorder3 = $tigeorder3 + 1;
                        }
                        if (stripos($boatname, 'supra') !== false) {

                            $supraorder3 = $supraorder3 + 1;
                        }
                        if (stripos($boatname, 'moomba') !== false) {

                            $moombaorder3 = $moombaorder3 + 1;
                        }
                        if (stripos($boatname, 'atx') !== false) {

                            $atxorder3 = $atxorder3 + 1;
                        }
                        if (stripos($boatname, 'barletta') !== false) {

                            $barlettaorder3 = $barlettaorder3 + 1;
                        }
                    }

                }
                if ($month > 3 && $month < 7) {

                    if ($created_at > $fromyearcheck) {
                        if (stripos($boatname, 'tige') !== false) {

                            $tigeorder4 = $tigeorder4 + 1;
                        }
                        if (stripos($boatname, 'supra') !== false) {

                            $supraorder4 = $supraorder4 + 1;
                        }
                        if (stripos($boatname, 'moomba') !== false) {

                            $moombaorder4 = $moombaorder4 + 1;
                        }
                        if (stripos($boatname, 'atx') !== false) {

                            $atxorder4 = $atxorder4 + 1;
                        }
                        if (stripos($boatname, 'barletta') !== false) {

                            $barlettaorder4 = $barlettaorder4 + 1;
                        }
                    }
                }

                switch ($month) {

                    case 1:
                        if ($created_at > $fromyearcheck) {
                            $jan = $jan + 1;
                        }
                        break;
                    case 2:
                        if ($created_at > $fromyearcheck) {
                            $feb = $feb + 1;
                        }
                        break;
                    case 3:
                        if ($created_at > $fromyearcheck) {
                            $mar = $mar + 1;
                        }
                        break;
                    case 4:
                        if ($created_at > $fromyearcheck) {
                            $apr = $apr + 1;
                        }
                        break;
                    case 5:
                        if ($created_at > $fromyearcheck) {
                            $may = $may + 1;
                        }
                        break;
                    case 6:
                        $jun = $jun + 1;
                        break;
                    case 7:
                        if ($created_at > $fromyearcheck) {
                            $jul = $jul + 1;
                        }
                        break;
                    case 8:
                        if ($created_at > $fromyearcheck) {
                            $aug = $aug + 1;
                        }
                        break;
                    case 9:
                        if ($created_at > $fromyearcheck) {
                            $sep = $sep + 1;
                        }
                        break;
                    case 10:
                        if ($created_at > $fromyearcheck) {
                            $oct = $oct + 1;
                        }
                        break;
                    case 11:
                        if ($created_at > $fromyearcheck) {
                            $nov = $nov + 1;
                        }
                        break;
                    case 12:
                        if ($created_at > $fromyearcheck) {
                            $dec = $dec + 1;
                        }
                        break;

                }


                $transactions = DB::table('payment_transactions')
                                  ->where('invoice_id', $boatorder->invoice)
                                  ->get()->toArray();
                $refundtransactions = DB::table('refund_transactions')
                                        ->where('invoice_id', $boatorder->invoice)
                                        ->get()->toArray();

                $TodayDateBegin = strtotime(date('Y-m-d') . " 00:00:00");
                $TodayDateEnd = strtotime(date('Y-m-d') . " 23:59:59");

                $MonthDateBegin = strtotime(date('Y-m-d', strtotime("-1 month")) . " 00:00:00");

                $YearDateBegin = strtotime(date('Y-m-d', strtotime("-1 year")) . " 00:00:00");
                $trusd = 0;
                $traud = 0;
                $refundusd = 0;
                $refundaud = 0;
                foreach ($transactions as $transaction) {

                    if ($transaction->currency == "usd") {
                        $trusd += $transaction->amount;

                        $boatorderdate = strtotime($transaction->updated_at);
                        if ($boatorderdate > $TodayDateBegin && $boatorderdate < $TodayDateEnd) {
                            $todayusd = $todayusd + $transaction->amount;
                        }
                        if ($boatorderdate > $MonthDateBegin && $boatorderdate < $TodayDateEnd) {
                            $monthusd = $monthusd + $transaction->amount;
                        }
                        if ($boatorderdate > $YearDateBegin && $boatorderdate < $TodayDateEnd) {
                            $yearusd = $yearusd + $transaction->amount;
                        }
                    }
                    if ($transaction->currency == "aud") {
                        $traud += $transaction->amount;
                        $boatorderdate = strtotime($transaction->updated_at);

                        if ($boatorderdate > $TodayDateBegin && $boatorderdate < $TodayDateEnd) {
                            $todayaud = $todayaud + $transaction->amount;
                        }


                        if ($boatorderdate > $MonthDateBegin && $boatorderdate < $TodayDateEnd) {
                            $monthaud = $monthaud + $transaction->amount;
                        }

                        if ($boatorderdate > $YearDateBegin && $boatorderdate < $TodayDateEnd) {
                            $yearaud = $yearaud + $transaction->amount;
                        }
                    }
                }

                foreach ($refundtransactions as $refundtransaction) {

                    if ($refundtransaction->currency == "usd") {
                        $refundusd += $refundtransaction->amount;
                    }
                    if ($refundtransaction->currency == "aud") {
                        $refundaud += $refundtransaction->amount;
                    }

                }

                $depositaud = $depositaud + $traud - $refundaud;


                $depositusd = $depositusd + $trusd - $refundusd;


            }

            $current_year = date('Y');
            foreach ($partorders as $partorder) {

                $created_at = $partorder->created_at;
                $month = date("n", strtotime($created_at));
                $year_to_check = date("Y", strtotime($created_at));
                // $current_year = $current_year -1;

                switch ($month) {

                    case 1:
                        if ($created_at > $fromyearcheck) {
                            $partjan = $partjan + 1;
                        }
                        break;
                    case 2:
                        if ($created_at > $fromyearcheck) {
                            $partfeb = $partfeb + 1;
                        }
                        break;
                    case 3:
                        if ($created_at > $fromyearcheck) {
                            $partmar = $partmar + 1;
                        }
                        break;
                    case 4:
                        if ($created_at > $fromyearcheck) {
                            $partapr = $partapr + 1;
                        }
                        break;
                    case 5:
                        if ($created_at > $fromyearcheck) {
                            $partmay = $partmay + 1;
                        }
                        break;
                    case 6:
                        if ($created_at > $fromyearcheck) {
                            $partjun = $partjun + 1;
                        }
                        break;
                    case 7:
                        if ($created_at > $fromyearcheck) {
                            $partjul = $partjul + 1;
                        }
                        break;
                    case 8:
                        if ($created_at > $fromyearcheck) {
                            $partaug = $partaug + 1;
                        }
                        break;
                    case 9:
                        if ($created_at > $fromyearcheck) {
                            $partsep = $partsep + 1;
                        }
                        break;
                    case 10:
                        if ($created_at > $fromyearcheck) {
                            $partoct = $partoct + 1;
                        }
                        break;
                    case 11:
                        if ($created_at > $fromyearcheck) {
                            $partnov = $partnov + 1;
                        }
                        break;
                    case 12:
                        if ($created_at > $fromyearcheck) {
                            $partdec = $partdec + 1;
                        }
                        break;

                }


            }

            $activated_orders = array(1 => $jan, $feb, $mar, $apr, $may, $jun, $jul, $aug, $sep, $oct, $nov, $dec);
            $activated_parts = array(
                1 =>
                    $partjan,
                $partfeb,
                $partmar,
                $partapr,
                $partmay,
                $partjun,
                $partjul,
                $partaug,
                $partsep,
                $partoct,
                $partnov,
                $partdec
            );

            $tier_id = Session::get('tier_id');
            $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();


            return view('admin',
                compact('Manufacturer', 'Hullplan', 'logactivities', 'activated_orders', 'activated_parts', 'todayusd',
                    'todayaud', 'depositusd', 'depositaud', 'start_year', 'end_year',
                    'monthusd', 'monthaud', 'yearusd', 'yearaud', 'prospectivedealer', 'dealers', 'fromyear',
                    'toyear', 'alltotalusd', 'alltotalaud', 'alldepositusd', 'alldepositaud', 'tiers', 'product_name'));
        } elseif ($user->hasRole('Prospective Dealer')) {

            return redirect()->route('prospectivedealer.index');

        } else {

            $users = json_decode($user->news);

            //DB::enableQueryLog();
            $post = DB::table('posts')
                      ->select('posts.id', 'posts.title', 'posts.body', 'category', 'posts.sub_category',
                          'news_categories.name', 'posts.created_at',
                          'posts.updated_at', 'news_categories.name as sub')
                      ->join('news_categories', 'news_categories.id', '=', 'posts.category')
                      ->orderBy('posts.id', 'DESC')->get()->toArray();
            //dd(DB::getQueryLog());

            $Manufacturer = [];
            $Hullplan = [];
            foreach ($post as $value) {
                if ($value->sub == 'Manufacturer') {
                    $jsonDecode = json_decode($value->sub_category);
                    if (is_array($jsonDecode) and $users != null) {
                        $intersect = array_intersect($users, $jsonDecode);
                        if ($intersect == true) {
                            $newsName = DB::table('news_categories')->select('name')
                                          ->whereIn('id', $jsonDecode)->get()->toArray();
                            $value->modules = $newsName;
                            $Manufacturer[] = $value;
                        }
                    }
                }
                if ($value->sub == 'Hullplan') {
                    $Hullplan[] = $value;
                }
            }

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

            $logactivities = DB::table('log_activities')
                               ->leftJoin('users', 'log_activities.user_id', '=', 'users.id')
                               ->whereIn('user_id', $userids)
                               ->select('log_activities.*', 'users.name')
                               ->orderBy('log_activities.updated_at', 'DESC')->limit(10)->get()->toArray();

            $currentyear = date('Y');
            $currentdate = "'.$currentyear.'-07-01 00:00:00";
            $nextyear = date("Y", strtotime('+1 year'));
            $nextdate = "'.$nextyear.'-06-30 23:59:59";

            $start_year = \Carbon\Carbon::createFromFormat('Y-m-d H:s:i',
                date('Y', strtotime("-1 year")) . '-07-01 00:00:00');
            $end_year = \Carbon\Carbon::createFromFormat('Y-m-d H:s:i',
                date('Y', strtotime("-1 year")) . '-06-30 23:59:59');

            $start_yearnew = \Carbon\Carbon::createFromFormat('Y-m-d H:s:i', date('Y') . '-07-01 00:00:00');
            $end_yearnew = \Carbon\Carbon::createFromFormat('Y-m-d H:s:i', date('Y') . '-06-30 23:59:59');

            if (now() < $start_year) {
                $start_year = $start_year->subYear(1);
            } else {
                $end_year = $end_year->addYear(1);
            }

            if (now() < $start_yearnew) {
                $start_yearnew = $start_yearnew->subYear(1);
            } else {
                $end_yearnew = $end_yearnew->addYear(1);
            }

            $year = date('Y', strtotime($end_yearnew));
            $years = DB::table('boat_order')
                       ->whereNotNull('created_at')
                       ->whereRaw("YEAR(created_at) > 2000")
                       ->selectRaw("DISTINCT YEAR(created_at) as financial_year")
                       ->orderByDesc('financial_year')
                       ->pluck('financial_year');


            $currentdate = strtotime(date('Y-m-d'));
            $last_date = date("Y-m-t", $currentdate);
            $last_date = strtotime($last_date);
            $last_day = date("Y-m-d", $last_date);

            $toyear = $last_day . ' 23:59:59';
            $fromyear = date('Y-m-d', strtotime("-1 year")) . " 00:00:00";
            $boatorders = DB::table('boat_order')
                            ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                            ->select('boat_order.*', 'invoices.exchange_rate', 'invoices.master_dealer_price')
                            ->whereIn('boat_order.user_id', $userids)
                            ->where('boat_order.delete_status', 0)
                            ->where('boat_order.mfg_status', "!=", "Drafted")
                // ->whereBetween('created_at',[$currentdate,$nextdate])
                            ->whereBetween('boat_order.created_at', [$fromyear, $toyear])
                            ->get()->toArray();

            $boatordersnew = DB::table('boat_order')
                               ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                               ->select('boat_order.*', 'invoices.exchange_rate', 'invoices.master_dealer_price')
                               ->whereIn('boat_order.user_id', $userids)
                               ->where('boat_order.year', $year)
                               ->where('boat_order.delete_status', 0)
                               ->where('boat_order.mfg_status', "!=", "Drafted")
                // ->whereBetween('created_at',[$currentdate,$nextdate])
                               ->whereBetween('boat_order.created_at', [$start_yearnew, $end_yearnew])
                               ->get()->toArray();


            $partorders = DB::table('part_order')
                            ->select('part_order.*')
                            ->whereIn('part_order.user_id', $userids)
                            ->where('part_order.delete_status', 0)
                            ->where('part_order.mfg_status', "!=", "Drafted")
                // ->whereBetween('created_at',[$currentdate,$nextdate])
                            ->whereBetween('first_submitted', [$fromyear, $toyear])
                            ->get()->toArray();

            $allboatorders = DB::table('boat_order')
                               ->leftJoin('invoices', 'boat_order.order_id', '=', 'invoices.order_id')
                               ->select('boat_order.*', 'invoices.exchange_rate', 'invoices.master_dealer_price')
                               ->whereIn('boat_order.user_id', $userids)
                               ->where('boat_order.delete_status', 0)
                               ->where('boat_order.mfg_status', "!=", "Drafted")
                               ->get()->toArray();

            $percentage = DB::table('users')->select('*')->where('id', Auth::id())->first();
            $per = 0;
            $alltotalusd = 0;
            $alltotalaud = 0;
            $alldepositusd = 0;
            $alldepositaud = 0;


            foreach ($allboatorders as $boatorder) {


                $boatname = $boatorder->mfg;

                $product_percentage = json_decode(@$percentage->product_percentage, true) ?? [];
                $boat_modules = DB::table('boat_modules')
                                  ->where('name', 'LIKE', '%' . $boatname . '%')->get()->first();

                $boat_id = $boat_modules->id;
                $per = @$product_percentage[ $boat_id ] ?? 0;


                if (@$user->hasPermissionTo('retail-price')) {

                    $field_name = "retail_price";
                    $baseFieldName = 'retail_price';
                } elseif (@$user->hasPermissionTo('dealer-price')) {
                    $field_name = "dealer_cost";
                    $baseFieldName = 'dealer_price';
                }
                $childproduct = DB::table('boat_order_child_product_trailer_option')
                                  ->select('*')
                                  ->where('order_id', $boatorder->order_id)
                                  ->first();

                $additems = DB::table("invoice_items")->where('order_id',
                    $boatorder->order_id)->get()->sum("amount");

                if (@$boatorder->master_dealer_price > 0) {

                    $master_total = $boatorder->master_dealer_price + $additems;
                    $finalusd = $master_total;
                    $nomaster = 0;
                } else {

                    $master_total = $boatorder->total_amount + $additems;
                    $nomaster = 1;
                    $finalusd = $master_total;
                }


                if ($boatorder->exchange_rate > 0) {
                    $aud_con = ($master_total / $boatorder->exchange_rate);
                    $aud_gst = ($master_total / $boatorder->exchange_rate) * 0.1;

                    $aud_final = $aud_gst + $aud_con;

                    //return number_format((float)$aud_final, 2, '.', '');
                    $alltotalaud = $alltotalaud + $aud_final;

                }

                if ($childproduct != "" && $field_name != "" && $nomaster == 1) {
                    $priceDB = DB::table('boat_models_options_specifications')
                                 ->select($field_name, 'model_options_id', 'description')->where('id',
                            $childproduct->child_model_options_id)->get()->first();
                    if ($per >= 0) {

                        $priceDBpercent = ($per / 100) * $priceDB->$field_name;

                        $newprice = (float)($priceDB->$field_name + $priceDBpercent);

                    }


                    $childtrailersselecteds = json_decode($childproduct->data);

                    $basedealerchildprice = $childtrailersselecteds[ 0 ]->base_price_dealer;
                    $baseretailchildprice = $childtrailersselecteds[ 0 ]->base_price_retail;

                    $totalamount = $master_total - $basedealerchildprice;
                    $finalusd = $totalamount + $childproduct->total_amount;

                    // return number_format((float)$final, 2, '.', '');
                    //  return $final;
                }

                $alltotalusd = $alltotalusd + $finalusd;

                $alltransactionsusdsingle = DB::table("payment_transactions")->where('invoice_id',
                    $boatorder->invoice)->where('currency', 'usd')->get()->sum("amount");
                $allrefundusdsingle = DB::table("refund_transactions")->where('invoice_id',
                    $boatorder->invoice)->where('currency', 'usd')->get()->sum("amount");
                $alldepositusd = $alldepositusd + $alltransactionsusdsingle - $allrefundusdsingle;
                $alltransactionsaudsingle = DB::table("payment_transactions")->where('invoice_id',
                    $boatorder->invoice)->where('currency', 'aud')->get()->sum("amount");
                $allrefundaudsingle = DB::table("refund_transactions")->where('invoice_id',
                    $boatorder->invoice)->where('currency', 'aud')->get()->sum("amount");
                $alldepositaud = $alldepositaud + $alltransactionsaudsingle - $allrefundaudsingle;
            }


            $jan = 0;
            $feb = 0;
            $mar = 0;
            $apr = 0;
            $may = 0;
            $jun = 0;
            $jul = 0;
            $aug = 0;
            $sep = 0;
            $oct = 0;
            $nov = 0;
            $dec = 0;
            $partjan = 0;
            $partfeb = 0;
            $partmar = 0;
            $partapr = 0;
            $partmay = 0;
            $partjun = 0;
            $partjul = 0;
            $partaug = 0;
            $partsep = 0;
            $partoct = 0;
            $partnov = 0;
            $partdec = 0;
            $tigeorder1 = 0;
            $atxorder1 = 0;
            $supraorder1 = 0;
            $moombaorder1 = 0;
            $barlettaorder1 = 0;
            $tigeorder2 = 0;
            $atxorder2 = 0;
            $supraorder2 = 0;
            $moombaorder2 = 0;
            $barlettaorder2 = 0;

            $tigeorder3 = 0;
            $atxorder3 = 0;
            $supraorder3 = 0;
            $moombaorder3 = 0;
            $barlettaorder3 = 0;

            $tigeorder4 = 0;
            $atxorder4 = 0;
            $supraorder4 = 0;
            $moombaorder4 = 0;
            $barlettaorder4 = 0;

            $totalusd = 0;
            $totalaud = 0;


            $depositaud = 0;
            $depositusd = 0;

            foreach ($boatorders as $boatorder) {

                $created_at = $boatorder->created_at;
                $month = date("n", strtotime($created_at));

                $boatname = $boatorder->mfg;


                switch ($month) {

                    case 1:
                        $jan = $jan + 1;
                        break;
                    case 2:
                        $feb = $feb + 1;
                        break;
                    case 3:
                        $mar = $mar + 1;
                        break;
                    case 4:
                        $apr = $apr + 1;
                        break;
                    case 5:
                        $may = $may + 1;
                        break;
                    case 6:
                        $jun = $jun + 1;
                        break;
                    case 7:
                        $jul = $jul + 1;
                        break;
                    case 8:
                        $aug = $aug + 1;
                        break;
                    case 9:
                        $sep = $sep + 1;
                        break;
                    case 10:
                        $oct = $oct + 1;
                        break;
                    case 11:
                        $nov = $nov + 1;
                        break;
                    case 12:
                        $dec = $dec + 1;
                        break;

                }


                $transactions = DB::table('payment_transactions')
                                  ->where('invoice_id', $boatorder->invoice)
                                  ->get()->toArray();
                $refundtransactions = DB::table('refund_transactions')
                                        ->where('invoice_id', $boatorder->invoice)
                                        ->get()->toArray();

                $trusd = 0;
                $traud = 0;
                $refundusd = 0;
                $refundaud = 0;
                foreach ($transactions as $transaction) {

                    if ($transaction->currency == "usd") {
                        $trusd += $transaction->amount;
                    }
                    if ($transaction->currency == "aud") {
                        $traud += $transaction->amount;
                    }
                }

                foreach ($refundtransactions as $refundtransaction) {

                    if ($refundtransaction->currency == "usd") {
                        $refundusd += $refundtransaction->amount;
                    }
                    if ($refundtransaction->currency == "aud") {
                        $refundaud += $refundtransaction->amount;
                    }

                }

                $depositaud = $depositaud + $traud - $refundaud;


                $depositusd = $depositusd + $trusd - $refundusd;


            }


            foreach ($partorders as $partorder) {

                $created_at = $partorder->created_at;
                $month = date("n", strtotime($created_at));


                switch ($month) {

                    case 1:
                        $partjan = $partjan + 1;
                        break;
                    case 2:
                        $partfeb = $partfeb + 1;
                        break;
                    case 3:
                        $partmar = $partmar + 1;
                        break;
                    case 4:
                        $partapr = $partapr + 1;
                        break;
                    case 5:
                        $partmay = $partmay + 1;
                        break;
                    case 6:
                        $partjun = $partjun + 1;
                        break;
                    case 7:
                        $partjul = $partjul + 1;
                        break;
                    case 8:
                        $partaug = $partaug + 1;
                        break;
                    case 9:
                        $partsep = $partsep + 1;
                        break;
                    case 10:
                        $partoct = $partoct + 1;
                        break;
                    case 11:
                        $partnov = $partnov + 1;
                        break;
                    case 12:
                        $partdec = $partdec + 1;
                        break;

                }


            }


            foreach ($boatordersnew as $boatorder) {

                $created_at = $boatorder->created_at;
                $month = date("n", strtotime($created_at));

                $boatname = $boatorder->mfg;
                if ($month > 6 && $month < 10) {

                    if (stripos($boatname, 'tige') !== false) {

                        $tigeorder1 = $tigeorder1 + 1;
                    }
                    if (stripos($boatname, 'supra') !== false) {

                        $supraorder1 = $supraorder1 + 1;
                    }
                    if (stripos($boatname, 'moomba') !== false) {

                        $moombaorder1 = $moombaorder1 + 1;
                    }
                    if (stripos($boatname, 'atx') !== false) {

                        $atxorder1 = $atxorder1 + 1;
                    }
                    if (stripos($boatname, 'barletta') !== false) {

                        $barlettaorder1 = $barlettaorder1 + 1;
                    }


                }
                if ($month > 9 && $month <= 12) {
                    if (stripos($boatname, 'tige') !== false) {

                        $tigeorder2 = $tigeorder2 + 1;
                    }
                    if (stripos($boatname, 'supra') !== false) {

                        $supraorder2 = $supraorder2 + 1;
                    }
                    if (stripos($boatname, 'moomba') !== false) {

                        $moombaorder2 = $moombaorder2 + 1;
                    }
                    if (stripos($boatname, 'atx') !== false) {

                        $atxorder2 = $atxorder2 + 1;
                    }
                    if (stripos($boatname, 'barletta') !== false) {

                        $barlettaorder2 = $barlettaorder2 + 1;
                    }
                }
                if ($month > 0 && $month < 4) {
                    if (stripos($boatname, 'tige') !== false) {

                        $tigeorder3 = $tigeorder3 + 1;
                    }
                    if (stripos($boatname, 'supra') !== false) {

                        $supraorder3 = $supraorder3 + 1;
                    }
                    if (stripos($boatname, 'moomba') !== false) {

                        $moombaorder3 = $moombaorder3 + 1;
                    }
                    if (stripos($boatname, 'atx') !== false) {

                        $atxorder3 = $atxorder3 + 1;
                    }
                    if (stripos($boatname, 'barletta') !== false) {

                        $barlettaorder3 = $barlettaorder3 + 1;
                    }
                }
                if ($month > 3 && $month < 7) {
                    if (stripos($boatname, 'tige') !== false) {

                        $tigeorder4 = $tigeorder4 + 1;
                    }
                    if (stripos($boatname, 'supra') !== false) {

                        $supraorder4 = $supraorder4 + 1;
                    }
                    if (stripos($boatname, 'moomba') !== false) {

                        $moombaorder4 = $moombaorder4 + 1;
                    }
                    if (stripos($boatname, 'atx') !== false) {

                        $atxorder4 = $atxorder4 + 1;
                    }
                    if (stripos($boatname, 'barletta') !== false) {

                        $barlettaorder4 = $barlettaorder4 + 1;
                    }
                }

            }

            $years = DB::table('boat_order')
                       ->whereNotNull('created_at')
                       ->whereRaw("YEAR(created_at) > 2000")
                       ->selectRaw("DISTINCT YEAR(created_at) as financial_year")
                       ->orderByDesc('financial_year')
                       ->pluck('financial_year');

            if (@$years[ 0 ] > 0) {
                $year = $years[ 0 ];

            }
            $models_plans = DB::table('purchase_plan')->select('*')
                // ->where('user_id', Auth::id())
                              ->whereIn('user_id', $userids)
                //->where('boat_id', $boat_id)
                // ->where('year', $year)
                              ->where('year', $year)
                              ->get()->toArray();


            $tigecommitment1 = 0;
            $atxcommitment1 = 0;
            $supracommitment1 = 0;
            $moombacommitment1 = 0;
            $barlettacommitment1 = 0;
            $tigecommitment2 = 0;
            $atxcommitment2 = 0;
            $supracommitment2 = 0;
            $moombacommitment2 = 0;
            $barlettacommitment2 = 0;

            $tigecommitment3 = 0;
            $atxcommitment3 = 0;
            $supracommitment3 = 0;
            $moombacommitment3 = 0;
            $barlettacommitment3 = 0;

            $tigecommitment4 = 0;
            $atxcommitment4 = 0;
            $supracommitment4 = 0;
            $moombacommitment4 = 0;
            $barlettacommitment4 = 0;

            if ($models_plans) {


                foreach ($models_plans as $models_plan) {

                    $models_datas = json_decode($models_plan->models_plan);


                    $boats = DB::table('boat_modules')->select('*')->where('id', $models_plan->boat_id)->first();
                    $boatname = $boats->name;

                    foreach ($models_datas as $key => $values) {

                        $j = 0;
                        foreach ($values as $value) {

                            if ($j < 3) {
                                if (stripos($boatname, 'tige') !== false) {

                                    $tigecommitment1 = $tigecommitment1 + $values[ $j ];
                                }
                                if (stripos($boatname, 'supra') !== false) {

                                    $supracommitment1 = $supracommitment1 + $values[ $j ];
                                }
                                if (stripos($boatname, 'moomba') !== false) {

                                    $moombacommitment1 = $moombacommitment1 + $values[ $j ];
                                }
                                if (stripos($boatname, 'atx') !== false) {

                                    $atxcommitment1 = $atxcommitment1 + $values[ $j ];
                                }
                                if (stripos($boatname, 'barletta') !== false) {

                                    $barlettacommitment1 = $barlettacommitment1 + $values[ $j ];
                                }
                            }
                            if ($j >= 3 && $j < 6) {
                                if (stripos($boatname, 'tige') !== false) {

                                    $tigecommitment2 = $tigecommitment2 + $values[ $j ];
                                }
                                if (stripos($boatname, 'supra') !== false) {

                                    $supracommitment2 = $supracommitment2 + $values[ $j ];
                                }
                                if (stripos($boatname, 'moomba') !== false) {

                                    $moombacommitment2 = $moombacommitment2 + $values[ $j ];
                                }
                                if (stripos($boatname, 'atx') !== false) {

                                    $atxcommitment2 = $atxcommitment2 + $values[ $j ];
                                }
                                if (stripos($boatname, 'barletta') !== false) {

                                    $barlettacommitment2 = $barlettacommitment2 + $values[ $j ];
                                }
                            }
                            if ($j >= 6 && $j < 9) {
                                if (stripos($boatname, 'tige') !== false) {

                                    $tigecommitment3 = $tigecommitment3 + $values[ $j ];
                                }
                                if (stripos($boatname, 'supra') !== false) {

                                    $supracommitment3 = $supracommitment3 + $values[ $j ];
                                }
                                if (stripos($boatname, 'moomba') !== false) {

                                    $moombacommitment3 = $moombacommitment3 + $values[ $j ];
                                }
                                if (stripos($boatname, 'atx') !== false) {

                                    $atxcommitment3 = $atxcommitment3 + $values[ $j ];
                                }
                                if (stripos($boatname, 'barletta') !== false) {

                                    $barlettacommitment3 = $barlettacommitment3 + $values[ $j ];
                                }
                            }
                            if ($j >= 9 && $j < 12) {
                                if (stripos($boatname, 'tige') !== false) {

                                    $tigecommitment4 = $tigecommitment4 + $values[ $j ];
                                }
                                if (stripos($boatname, 'supra') !== false) {

                                    $supracommitment4 = $supracommitment4 + $values[ $j ];
                                }
                                if (stripos($boatname, 'moomba') !== false) {

                                    $moombacommitment4 = $moombacommitment4 + $values[ $j ];
                                }
                                if (stripos($boatname, 'atx') !== false) {

                                    $atxcommitment4 = $atxcommitment4 + $values[ $j ];
                                }
                                if (stripos($boatname, 'barletta') !== false) {

                                    $barlettacommitment4 = $barlettacommitment4 + $values[ $j ];
                                }

                            }


                            $j++;

                        }
                    }
                }

            }

            if ($tigecommitment1 == $tigeorder1) {
                $tigecommitment1 = $tigecommitment1 - $tigeorder1;
            }
            if ($tigecommitment1 < $tigeorder1) {

            }
            if ($tigecommitment1 > $tigeorder1) {

            }

            $quarterpiechart[ 'Tige' ] = array(
                array($tigecommitment1, $tigeorder1),
                array($tigecommitment2, $tigeorder2),
                array($tigecommitment3, $tigeorder3),
                array($tigecommitment4, $tigeorder4),
                array(
                    $tigecommitment1 + $tigecommitment2 + $tigecommitment3 + $tigecommitment4,
                    $tigeorder1 + $tigeorder2 + $tigeorder3 + $tigeorder4
                )
            );

            $quarterpiechart[ 'Atx' ] = array(

                array($atxcommitment1, $atxorder1),
                array($atxcommitment2, $atxorder2),
                array($atxcommitment3, $atxorder3),
                array($atxcommitment4, $atxorder4),
                array(
                    $atxcommitment1 + $atxcommitment2 + $atxcommitment3 + $atxcommitment4,
                    $atxorder1 + $atxorder2 + $atxorder3 + $atxorder4
                )

            );

            $quarterpiechart[ 'Moomba' ] = array(

                array($moombacommitment1, $moombaorder1),
                array($moombacommitment2, $moombaorder2),
                array($moombacommitment3, $moombaorder3),
                array($moombacommitment4, $moombaorder4),
                array(
                    $moombacommitment1 + $moombacommitment2 + $moombacommitment3 + $moombacommitment4,
                    $moombaorder1 + $moombaorder2 + $moombaorder3 + $moombaorder4
                )

            );

            $quarterpiechart[ 'Supra' ] = array(

                array($supracommitment1, $supraorder1),
                array($supracommitment2, $supraorder2),
                array($supracommitment3, $supraorder3),
                array($supracommitment4, $supraorder4),
                array(
                    $supracommitment1 + $supracommitment2 + $supracommitment3 + $supracommitment4,
                    $supraorder1 + $supraorder2 + $supraorder3 + $supraorder4
                )

            );

            $quarterpiechart[ 'Barletta' ] = array(

                array($barlettacommitment1, $barlettaorder1),
                array($barlettacommitment2, $barlettaorder2),
                array($barlettacommitment3, $barlettaorder3),
                array($barlettacommitment4, $barlettaorder4),
                array(
                    $barlettacommitment1 + $barlettacommitment2 + $barlettacommitment3 + $barlettacommitment4,
                    $barlettaorder1 + $barlettaorder2 + $barlettaorder3 + $barlettaorder4
                )

            );


            $j = 0;
            $k = 0;
            foreach ($quarterpiechart as $key => $values) {
                $i = 0;
                foreach ($values as $value) {
                    /*if ($values[ $i ][ 0 ] == $values[ $i ][ 1 ]) {
                        $quarterpiechart[ $key ][ $i ][ 0 ] = $values[ $i ][ 0 ] - $values[ $i ][ 1 ];
                    }*/


                    //if first quarter Commitment is greater than orders
                    if ($quarterpiechart[ $key ][ $i ][ 0 ] > $quarterpiechart[ $key ][ $i ][ 1 ]) {

                        $reminingorders = $quarterpiechart[ $key ][ $i ][ 0 ] - $quarterpiechart[ $key ][ $i ][ 1 ];

                        //if Second quarter has orders
                        if ($i == 0 && $quarterpiechart[ $key ][ $j + 1 ][ 1 ] > 0) {


                            if ($quarterpiechart[ $key ][ $j + 1 ][ 1 ] >= $reminingorders) {


                                $quarterpiechart[ $key ][ $i ][ 1 ] = $quarterpiechart[ $key ][ $i ][ 1 ] + $reminingorders;
                                $quarterpiechart[ $key ][ $j + 1 ][ 1 ] = $quarterpiechart[ $key ][ $j + 1 ][ 1 ] - $reminingorders;
                                $reminingfromsecond = $quarterpiechart[ $key ][ $j + 1 ][ 1 ];


                            } elseif ($quarterpiechart[ $key ][ $j + 1 ][ 1 ] < $reminingorders) {

                                $reminingfromsecond = $reminingorders - $quarterpiechart[ $key ][ $j + 1 ][ 1 ];
                                $quarterpiechart[ $key ][ $j + 1 ][ 1 ] = $reminingorders - $quarterpiechart[ $key ][ $j + 1 ][ 1 ];
                                $quarterpiechart[ $key ][ $i ][ 1 ] = $quarterpiechart[ $key ][ $i ][ 1 ] + $reminingfromsecond;
                            }

                        } //if Third quarter has orders
                        elseif ($i <= 1 && $quarterpiechart[ $key ][ $j + 2 ][ 1 ] > 0) {

                            if ($quarterpiechart[ $key ][ $j + 2 ][ 1 ] >= @$reminingfromsecond) {

                                @$quarterpiechart[ $key ][ $j + 2 ][ 1 ] = @$quarterpiechart[ $j + 2 ][ 1 ] - $reminingfromsecond;
                                @$quarterpiechart[ $key ][ $i ][ 2 ] = @$quarterpiechart[ $i ][ 2 ] + $reminingfromsecond;
                                @$reminingfromthird = @$quarterpiechart[ $j + 2 ][ 1 ];
                            } elseif ($quarterpiechart[ $key ][ $j + 2 ][ 1 ] < $reminingfromsecond) {

                                $reminingfromthird = $reminingorders - $quarterpiechart[ $key ][ $j + 2 ][ 1 ];
                                $quarterpiechart[ $key ][ $j + 2 ][ 1 ] = $reminingfromsecond - $quarterpiechart[ $key ][ $j + 2 ][ 1 ];
                                $quarterpiechart[ $key ][ $i ][ 1 ] = $quarterpiechart[ $key ][ $i ][ 1 ] + $reminingfromthird;
                            }


                        } //if Fourth quarter has orders
                        elseif ($i <= 2 && $quarterpiechart[ $key ][ $j + 3 ][ 1 ] > 0) {

                            if ($quarterpiechart[ $key ][ $j + 3 ][ 1 ] >= $reminingfromthird) {

                                $quarterpiechart[ $key ][ $j + 3 ][ 1 ] = $quarterpiechart[ $key ][ $j + 3 ][ 1 ] - $reminingfromthird;
                                $quarterpiechart[ $key ][ $i ][ 1 ] = $quarterpiechart[ $key ][ $i ][ 1 ] + $reminingfromthird;
                                $reminingfromthird = $quarterpiechart[ $key ][ $j + 3 ][ 1 ] - $reminingfromthird;
                            } elseif ($quarterpiechart[ $key ][ $j + 3 ][ 1 ] < $reminingfromthird) {

                                $reminingfromforth = $reminingfromthird - $quarterpiechart[ $key ][ $j + 1 ][ 1 ];
                                $quarterpiechart[ $key ][ $j + 3 ][ 1 ] = $reminingfromthird - $quarterpiechart[ $key ][ $j + 3 ][ 1 ];
                                $quarterpiechart[ $key ][ $i ][ 1 ] = $quarterpiechart[ $key ][ $i ][ 1 ] + $reminingfromthird;
                            }

                        }
                    }
                    //if first quarter orders is greater than commitment

                    if ($quarterpiechart[ $key ][ $i ][ 0 ] < $quarterpiechart[ $key ][ $i ][ 1 ]) {


                        $extraorders1 = $quarterpiechart[ $key ][ $i ][ 1 ] - $quarterpiechart[ $key ][ $i ][ 0 ];
                        $quarterpiechart[ $key ][ $i ][ 1 ] = $quarterpiechart[ $key ][ $i ][ 1 ] - $extraorders1;


                        //if Second quarter orders is greater than commitment
                        if ($quarterpiechart[ $key ][ $j + 1 ][ 0 ] < $quarterpiechart[ $key ][ $j + 1 ][ 1 ]) {
                            $extraorders2 = $quarterpiechart[ $key ][ $j + 1 ][ 1 ] - $quarterpiechart[ $key ][ $j + 1 ][ 0 ];
                            $quarterpiechart[ $key ][ $j + 1 ][ 1 ] = $quarterpiechart[ $key ][ $j + 1 ][ 1 ] - $extraorders2;
                            $extraorders1 = $extraorders1 + $extraorders2;

                        }/* elseif ($quarterpiechart[ $key ][ $j + 1 ][ 0 ] == $quarterpiechart[ $key ][ $j + 1 ][ 1 ]) {

                            $quarterpiechart[ $key ][ $j + 1 ][ 0 ] = $values[ $j + 1 ][ 0 ] - $values[ $j + 1 ][ 1 ];

                        }*/ elseif ($quarterpiechart[ $key ][ $j + 1 ][ 0 ] > $quarterpiechart[ $key ][ $j + 1 ][ 1 ]) {

                            $secondorder = $quarterpiechart[ $key ][ $j + 1 ][ 0 ] - $quarterpiechart[ $key ][ $j + 1 ][ 1 ];

//echo $i."--------".$secondorder; die;
                            if ($extraorders1 >= $secondorder) {

                                $quarterpiechart[ $key ][ $j + 1 ][ 1 ] = $quarterpiechart[ $key ][ $j + 1 ][ 1 ] + $secondorder;

                                $extraorders1 = $extraorders1 - $secondorder;
                            }
                            if ($extraorders1 < $secondorder && $extraorders1 > 0) {

                                $secondordern = $secondorder - $extraorders1;
                                $quarterpiechart[ $key ][ $j + 1 ][ 1 ] = $quarterpiechart[ $key ][ $j + 1 ][ 1 ] + $secondordern;

                                $extraorders1 = 0;
                            }


                        }


                        if ($quarterpiechart[ $key ][ $j + 2 ][ 0 ] < $quarterpiechart[ $key ][ $j + 2 ][ 1 ]) {
                            $extraorders3 = $quarterpiechart[ $key ][ $j + 2 ][ 1 ] - $quarterpiechart[ $key ][ $j + 2 ][ 0 ];
                            $quarterpiechart[ $key ][ $j + 2 ][ 1 ] = $quarterpiechart[ $key ][ $j + 2 ][ 1 ] - $extraorders3;
                            $extraorders1 = $extraorders1 + $extraorders3;
                        } /*elseif ($quarterpiechart[ $key ][ $j + 2 ][ 0 ] == $quarterpiechart[ $key ][ $j + 2 ][ 1 ]) {

                            $quarterpiechart[ $key ][ $j + 2 ][ 0 ] = $quarterpiechart[ $key ][ $j + 2 ][ 0 ] - $quarterpiechart[ $key ][ $j + 2 ][ 1 ];

                        }*/ elseif ($quarterpiechart[ $key ][ $j + 2 ][ 0 ] > $quarterpiechart[ $key ][ $j + 2 ][ 1 ]) {

                            $thirdorder = $quarterpiechart[ $key ][ $j + 2 ][ 0 ] - $quarterpiechart[ $key ][ $j + 2 ][ 1 ];


                            if ($extraorders1 >= $thirdorder) {

                                $quarterpiechart[ $key ][ $j + 2 ][ 1 ] = $quarterpiechart[ $key ][ $j + 2 ][ 1 ] + $thirdorder;

                                $extraorders1 = $extraorders1 - $thirdorder;
                            }
                            if ($extraorders1 < $thirdorder && $extraorders1 > 0) {
                                //echo $thirdorder."-----".$key."--------".$extraorders1;
                                $thirdordern = $thirdorder - $extraorders1;
                                $quarterpiechart[ $key ][ $j + 2 ][ 1 ] = $quarterpiechart[ $key ][ $j + 2 ][ 1 ] + $thirdordern;

                                $extraorders1 = 0;
                            }


                        }


                        if ($quarterpiechart[ $key ][ $j + 3 ][ 0 ] < $quarterpiechart[ $key ][ $j + 3 ][ 1 ]) {
                            $extraorders4 = $quarterpiechart[ $key ][ $j + 3 ][ 1 ] - $quarterpiechart[ $key ][ $j + 3 ][ 0 ];
                            $quarterpiechart[ $key ][ $j + 3 ][ 1 ] = $quarterpiechart[ $key ][ $j + 3 ][ 1 ] - $extraorders4;
                            $extraorders1 = $extraorders1 + $extraorders4;
                        } /*elseif ($quarterpiechart[ $key ][ $j + 3 ][ 0 ] == $quarterpiechart[ $key ][ $j + 3 ][ 1 ]) {

                            $quarterpiechart[ $key ][ $j + 3 ][ 0 ] = $quarterpiechart[ $key ][ $j + 3 ][ 0 ] - $quarterpiechart[ $key ][ $j + 3 ][ 1 ];

                        } */ elseif ($quarterpiechart[ $key ][ $j + 3 ][ 0 ] > $quarterpiechart[ $key ][ $j + 3 ][ 1 ]) {

                            $fourthorder = $quarterpiechart[ $key ][ $j + 3 ][ 0 ] - $quarterpiechart[ $key ][ $j + 3 ][ 1 ];


                            if ($extraorders1 >= $fourthorder) {

                                $quarterpiechart[ $key ][ $j + 3 ][ 1 ] = $quarterpiechart[ $key ][ $j + 3 ][ 1 ] + $fourthorder;

                                $extraorders1 = $extraorders1 - $fourthorder;
                            }
                            if ($extraorders1 < $fourthorder && $extraorders1 > 0) {

                                $fourthordern = $fourthorder - $extraorders1;
                                $quarterpiechart[ $key ][ $j + 3 ][ 1 ] = $quarterpiechart[ $key ][ $j + 3 ][ 1 ] + $fourthordern;

                                $extraorders1 = 0;
                            }


                        }


                    }


                    $i++;

                }
                $k++;
                if ($k == 5) {
                    break;
                }
            }


            // print_r($quarterpiechart); die;
            $activated_orders = array(1 => $jan, $feb, $mar, $apr, $may, $jun, $jul, $aug, $sep, $oct, $nov, $dec);
            $activated_parts = array(
                1 =>
                    $partjan,
                $partfeb,
                $partmar,
                $partapr,
                $partmay,
                $partjun,
                $partjul,
                $partaug,
                $partsep,
                $partoct,
                $partnov,
                $partdec
            );

            //die;
            $tier_id = Session::get('tier_id');
            $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();

            $prospectivedata = ProspectiveDealers::where("user_id", Auth::id())->first();

            return view('home',
                compact('Manufacturer', 'Hullplan', 'logactivities', 'activated_orders', 'activated_parts',
                    'alltotalusd',
                    'alltotalaud', 'quarterpiechart', 'depositusd', 'depositaud', 'start_year', 'end_year', 'fromyear',
                    'toyear', 'alldepositusd', 'alldepositaud', 'tiers', 'product_name', 'prospectivedata'));


            // return redirect()->route('boat-orders.index');
        }
        //return view('home');
    }


    public function indexhome()
    {

        $user = Auth::user();


        if ($user[ 'delete_status' ] == 1) {

            Auth::logout();
            Session::flush();
            abort(403, 'Please Contact System Admin');

        }
        $data = Organization::where('delete_status', 0)->orderBy('id', 'desc')->paginate(15);


        return view('organization.index', compact('data'));
        // return view('homeroot');
    }

    /**
     * Show the admin page
     *
     * @return object
     */
    public function adminHome()
    {
        return view('admin');
    }

    public function logActivity(Request $request)
    {
        $user = DB::table('users')
                  ->select('id', 'name', 'email')
                  ->where(['delete_status' => 0])
                  ->get();

        //  $logs = \LogActivity::logActivityLists();

        // $logs = LogActivity::orderby('created_at', 'desc')->paginate(100);

        return view('logActivity', ['user' => $user]);
    }

    public function WarrantylogActivity(Request $request)
    {
        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->warranty_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $user = DB::table('users')
                  ->select('id', 'name', 'email')
                  ->where(['delete_status' => 0])
                  ->get();
        $warranty = DB::table('warranty')
                      ->select('id')
                      ->where(['delete_status' => 0])
                      ->get();

        return view('WarrantylogActivity', ['user' => $user, 'warranty' => $warranty]);
    }

    public function LibrarylogActivity(Request $request)
    {
        $user = DB::table('users')
                  ->select('id', 'name', 'email')
                  ->where(['delete_status' => 0])
                  ->get();

        return view('LibrarylogActivity', ['user' => $user]);
    }

    public function OrderlogActivity(Request $request)
    {
        $user = DB::table('users')
                  ->select('id', 'name', 'email')
                  ->where(['delete_status' => 0])
                  ->get();

        $boatOrder = DB::table('boat_order')
                       ->select('order_id', 'dc_id')
                       ->where(['delete_status' => 0])
                       ->get();
        //$logs = \OrderLogActivity::logActivityLists();
        //$type = ['order', 'document'];

        //$logs = OrderLogActivity::where(['type' => $type])->orderBy('created_at', 'desc')->paginate(100);
        // $logs = OrderLogActivity::where(function ($query) {
        //   $query->where('type', 'order')->orWhere('type', 'document');
        // })->orderBy('created_at', 'desc')->paginate(100);
        $product_name = $this->getproductname();

        return view('orderlogActivity', ['user' => $user, 'boat_order' => $boatOrder, 'product_name' => $product_name]);
    }

    public function NewslogActivity(Request $request)
    {
        //$logs = \OrderLogActivity::logActivityLists();
        //$type = ['order', 'document'];

        //$logs = OrderLogActivity::where(['type' => $type])->orderBy('created_at', 'desc')->paginate(100);
        // $logs = OrderLogActivity::where(function ($query) {
        //   $query->where('type', 'order')->orWhere('type', 'document');
        // })->orderBy('created_at', 'desc')->paginate(100);

        return view('newslogActivity');
    }

    public function PrioritylogActivity(Request $request)
    {
        $user = DB::table('users')
                  ->select('id', 'name', 'email')
                  ->where(['delete_status' => 0])
                  ->get();

        //$logs = \OrderLogActivity::logActivityLists();
        //$type = ['order', 'document'];

        //$logs = OrderLogActivity::where(['type' => $type])->orderBy('created_at', 'desc')->paginate(100);
        // $logs = OrderLogActivity::where(function ($query) {
        //   $query->where('type', 'order')->orWhere('type', 'document');
        // })->orderBy('created_at', 'desc')->paginate(100);

        return view('prioritylogActivity', ['user' => $user]);
    }

    /**
     * Show Part Logs
     *
     * @param Request $request
     * @return \Illuminate\Contracts\View\View
     */
    public function partLogs(Request $request)
    {
        $tier_id = Session::get('tier_id');
        $tiers = DB::connection('master')->table('tiers')->where('id', $tier_id)->get()->first();
        if (@$tiers->parts_management == "No") {
            abort(503, 'User does not have the right permissions.');

        }
        $user = DB::table('users')
                  ->select('id', 'name', 'email')
                  ->where(['delete_status' => 0])
                  ->get()->toArray();

        $orders = DB::select('SELECT distinct(order_id) FROM order_log_activities order by order_id ASC');

        return view('part-logs', ['user' => $user, 'orders' => $orders]);
    }

    public function getPartLogs(Request $request)
    {
        $data = DB::table('order_log_activities')
                  ->where(function ($query) use ($request) {
                      $query->where('type', '=', 'part');
                  })
                  ->select('order_log_activities.*')
                  ->orderBy('order_log_activities.updated_at', 'DESC');

        return Datatables::of($data)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {
                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('order_log_activities.subject', 'like', "%{$request->get('search')}%");
                             }
                         })
                         ->rawColumns(['subject', 'user_id'])
                         ->make(true);
    }

    public function allLogs(Request $request)
    {
        $user = DB::table('users')
                  ->select('id', 'name', 'email')
                  ->where(['delete_status' => 0])
                  ->get()->toArray();
        $type = DB::select('SELECT distinct(type) FROM log_activities');

        return view('all-logs', ['user' => $user, 'type' => $type]);
    }

    public function getAllLogs(Request $request)
    {
        $orderLogActivity = DB::select('SELECT * FROM (  SELECT id,subject,ip, method, type,user_id, updated_at  FROM log_activities
                                                    UNION ALL
                                                  SELECT id,subject, ip,method, type,user_id, updated_at  FROM order_log_activities) as a  order by updated_at desc LIMIT 1000');

        return Datatables::of($orderLogActivity)
                         ->addIndexColumn()
            //->filter(function ($query) use ($request) {})
                         ->editColumn('id', function ($row) {
                if ($row->id) {
                    return '<span title="' . $row->id . '">' . $row->id . '</span>';
                }
            })
                         ->editColumn('ip', function ($row) {
                             if ($row->ip) {
                                 return '<span title="' . $row->ip . '">' . $row->ip . '</span>';
                             }
                         })
                         ->editColumn('type', function ($row) {
                             if ($row->type) {
                                 return '<span title="' . $row->type . '">' . $row->type . '</span>';
                             }
                         })
                         ->editColumn('user_id', function ($row) {
                             if ($row->user_id) {
                                 return '<span title="' . $row->user_id . '">' . $row->user_id . '</span>';
                             }
                         })
                         ->editColumn('updated_at', function ($row) {
                             if ($row->updated_at) {
                                 return '<span title="' . $row->updated_at . '">' . $row->updated_at . '</span>';
                             }
                         })
                         ->rawColumns(['id', 'subject', 'ip', 'method', 'type', 'user_id', 'updated_at'])
                         ->make(true);
    }

    public function runQuery(Request $request)
    {

// Now, $result contains the summed values for duplicate keys
//        $warranty = DB::table('log_activities')
//                      ->select( 'subject')
//                      ->where(['type' => 'warranty'])->limit(100)
//                      ->get()->toArray();
//        $warranty = DB::table('log_activities')
//                      ->select('*')
//                      //->where(['type' => 'warranty'])->orderBy('id', 'desc')
//                      ->where(['type' => 'warranty'])->orderBy('id', 'desc')//->skip(500)->take(100)
//                      ->get()->toArray();
        $warranty = DB::select("SELECT * FROM log_activities WHERE type = 'warranty'");
        //$warranty = json_decode(json_encode($warranty), true);
        $warrantyCount = [];
        $allWarranty = '';
        foreach ($warranty as $value) {

            //preg_match_all('/ ORDER ID : ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/Warranty Claim ID : ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/<b>Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/Restored the <b> Warranty ID: ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/Restored the <b>Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/Permanently Deleted the <b>Warranty ID: ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/added new Custom Part  For Warranty Claim  ID :([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/added new Custom Part For <b>Warranty Claim  ID: ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/added new Note to Warranty Claim  ID : ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/Deleted Part  For Warranty Claim  ID : ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/new Labor Item to <b>Warranty Claim  ID: ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/added new Labor Item to Warranty Claim  ID : ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/Edited  Part  For Warranty Claim  ID : ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/Edited  Part  For <b>Warranty Claim  ID: ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/Shipping Cost Warranty Claim  ID : ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/added new Part  For Warranty Claim  ID : ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/new Part For <b> Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);

//--
            //preg_match_all('/added new Custom Part  For Warranty Claim  ID : ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/added new Custom Part For <b>Warranty Claim  ID: ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/added Note <b>Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/Deleted Part  For <b>Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);

            /////preg_match_all('/Updated <b>Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);

            //preg_match_all('/added new Attachment <b>Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);

            //preg_match_all('/Submitted  <b>Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/added new <b>Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);
            //preg_match_all('/ReSubmitted <b>Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);

            //preg_match_all('/added new Part For <b> Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);


            //preg_match_all('/Deleted  <b>Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);

            //preg_match_all('/added Shipping Cost <b>Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);


            //preg_match_all('/Deleted  Note from  <b>Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);


            //--preg_match_all('/new Part For Warranty Claim ID : ([\d\.]*)/i', $value->subject, $matches);

            //preg_match_all('/new Part For Warranty Claim ID : ([\d\.]*)/i| Part ID:([\d\.]*)/i', $value->subject, $matches);
            //solve it -- preg_match_all('/new Note to Warranty Claim  ID  (\D*)(\d+)/i', $value->subject, $matches);

            //preg_match_all('/Warranty Claim ID: ([\d\.]*)/i', $value->subject, $matches);

            //--preg_match_all('/Warranty Claim For Order ID : ([\d\.]*)/i', $value->subject, $matches);
            //--preg_match_all('/Warranty ID: ([\d\.]*)/i', $value->subject, $matches);
            //--preg_match_all('/Attachment Warranty Claim ID : ([\d\.]*)/i', $value->subject, $matches);

            if ( !empty($matches[ 1 ])) {
                //dump($matches);
                $warrantyCount[] = $matches[ 1 ];
                //$warrantyCount[] = $matches[1][0];
                //dump($matches[ 1 ][ 0 ]);
//                $order_id = $matches[1][0];
////                foreach ($matches[1] as $numbers) {
////                    if (!in_array($numbers, $warrantyValues)) {
////                        $warrantyValues[] = $numbers;
////                    }
////                }
                $insert = [
                    'subject'    => $value->subject,
                    'url'        => $value->url,
                    'method'     => $value->method,
                    'ip'         => $value->ip,
                    'agent'      => $value->agent,
                    'user_id'    => $value->user_id,
                    'order_id'   => (int)$matches[ 1 ][ 0 ],
                    'dc_id'      => null,
                    'type'       => 'warranty',
                    'created_at' => $value->created_at,
                    'updated_at' => $value->updated_at,
                ];

                $orderId = (int)$matches[ 1 ][ 0 ];
                $subject = str_replace("'", "\'", $value->subject);
                //$i = 10751;
                //$allWarranty .= "(\"$value->subject\", \"$value->url\", \"$value->method\", \"$value->ip\", \"$value->agent\", $value->user_id, $orderId, NULL, \"warranty\", \"$value->created_at\", \"$value->updated_at\"),";
                //$allWarranty .= '"' . $value->subject . '", "'.$value->url.'", "'.$value->method.'", "'.$value->ip.'", "'.$value->agent.'", "'.$value->user_id.'", "'.$orderId.'", "'.null.'" ,"warranty", "'.$value->created_at.'","'.$value->updated_at.'",';
                $allWarranty .= "('$subject','$value->url', '$value->method', '$value->ip', '$value->agent', $value->user_id, $orderId, 'warranty', '$value->created_at', '$value->updated_at'),";
                //$i++;
                //dump($allWarranty);
                //$insert = DB::insert('INSERT INTO warranty VALUES ()');
//dd();
                //DB::table('order_log_activities')->insert($insert);
//                dump($value->id);
//                //$query = DB::select("UPDATE log_activities SET order_id = $order_id WHERE id = $value->id and type = 'warranty' ");
////                $query = DB::table('log_activities')
////                           ->where(['type' => 'warranty', 'id' => $value->id])
////                           ->update(['order_id' => $order_id]);
            }
            //dump($matches[1]);
        }
        //dd($warrantyCount);
        $finalValues = rtrim($allWarranty, ',');
        //dd('INSERT INTO new_tiger (subject,url,method,ip,agent,user_id,order_id,type,created_at,updated_at) VALUES'.$finalValues);
        //DB::select("INSERT INTO new_tiger (subject,url,method,ip,agent,user_id,order_id,dc_id,type,created_at,updated_at) VALUES ($finalValues)");
        DB::select("INSERT INTO order_log_activities (subject,url,method,ip,agent,user_id,order_id,type,created_at,updated_at) VALUES $finalValues");

        //dd($warrantyValues);

        // DB::enableQueryLog();
        /*$query = DB::table('boat_models_options_specifications')
                   ->select('boat_models_options_specifications.id', 'boat_models_options_specifications.dealer_cost',
                       'boat_models_options_specifications.retail_price', 'boat_models.dealer_price')
            //->selectRaw('')
                   ->join('boat_models_options', 'boat_models_options.id', '=',
                'boat_models_options_specifications.model_options_id')
                   ->join('boat_models', 'boat_models.id', '=', 'boat_models_options.model_id')
                   ->where('boat_models.id', 87)
                   ->get();

        foreach ($query as $update) {
            $dealerCharger = $update->dealer_cost * 1.1;
            $retailPrice = $update->retail_price * 1.1;
            $id = $update->id;

            $updateQuery = DB::table('boat_models_options_specifications')
                             ->where('id', $id)
                             ->update(['dealer_cost' => $dealerCharger, 'retail_price' => $retailPrice]);
        }*/
        //For City
//        $query = DB::table('users')->select('id', 'city', 'state')
//                   ->where('id', $id)->first();
//        dd($query);
//
//        foreach ($query as $individual) {
//            if (is_numeric($individual->city) && is_numeric($individual->state)) {
//                $city = DB::table('cities')->select('name')
//                          ->where('id', $individual->city)->first();
//                $state = DB::table('states')->select('name')
//                           ->where('id', $individual->state)->first();
//                $update = DB::table('users')->where('id', $individual->id)
//                            ->update(['city' => $city->name, 'state' => $state->name]);
//                dump($individual);
//            }
//        }

        dd('query');
        $query = DB::select("select boat_order.order_id,mfg_status,delete_status
from boat_order inner join customer_products cp on boat_order.order_id = cp.order_id where delete_status=0 and mfg_status !='Recieved' limit 1");
        foreach ($query as $item) {
            //DB::table()->where(['order_id'=>$item->order_id])->update(['mfg_status'=>'Recieved']);
            dump($item);
        }

        dd('Done');
        $query = DB::table('users')->select('email')->where('id', $id)->first($id);
        $jsonSum = json_decode(json_encode($query), true);
        $boatView = [
            'user_id'    => $id,
            'type'       => 'boat',
            'email'      => $jsonSum[ 'email' ],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        DB::table('email_preferences_user')->insertGetId($boatView);
        $partView = [
            'user_id'    => $id,
            'type'       => 'part',
            'email'      => $jsonSum[ 'email' ],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        DB::table('email_preferences_user')->insertGetId($partView);
        $warrantyView = [
            'user_id'    => $id,
            'type'       => 'warranty',
            'email'      => $jsonSum[ 'email' ],
            'created_at' => date('Y-m-d H:i:s'),
            'updated_at' => date('Y-m-d H:i:s'),
        ];
        DB::table('email_preferences_user')->insertGetId($warrantyView);
        dd(1);
        $query = DB::table('users')->select('id', 'city', 'state')
                   ->where('id', $id)->first();
        if ( !isset($query)) {
            abort(403, 'Invalid User ID');
        }

        if (is_numeric($query->city) && is_numeric($query->state)) {
            $city = DB::table('cities')->select('name')
                      ->where('id', $query->city)->first();
            $state = DB::table('states')->select('name')
                       ->where('id', $query->state)->first();
            $update = DB::table('users')->where('id', $id)
                        ->update(['city' => $city->name, 'state' => $state->name]);
            echo '<h3 class="text-center">City and State are Successfully Updated</h3>';
            exit();
        }
        abort(403, 'Invalid User ID');
        //abort(201,'City and State are Successfully Updated');
//        foreach ($query as $individual) {
//            if (is_numeric($individual->city) && is_numeric($individual->state)) {
//                $city = DB::table('cities')->select('name')
//                          ->where('id', $individual->city)->first();
//                $state = DB::table('states')->select('name')
//                           ->where('id', $individual->state)->first();
//                $update = DB::table('users')->where('id', $individual->id)
//                            ->update(['city' => $city->name, 'state' => $state->name]);
//                dump($individual);
//            }
//        }
    }


    public function getOderLogs(Request $request)
    {
        $data = DB::table('order_log_activities')
                  ->where('type', 'order')
                  ->orWhere('type', 'document')
                  ->orWhere('type', 'transfer')
                  ->orWhere('type', 'copy')
                  ->select('order_log_activities.*')
                  ->orderBy('order_log_activities.updated_at', 'DESC');


        return Datatables::of($data)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {


                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('order_log_activities.subject', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('order_log_activities.order_id', 'like',
                                     "%{$request->get('search')}%");
                                 $query->orwhere('order_log_activities.dc_id', 'like', "%{$request->get('search')}%");

                             }
                         })
//                         ->editColumn('user_id', function ($row) {
//                             $user = DB::table('users')
//                                        ->select('id', 'name as user_name')
//                                        ->where(['id' => $row->user_id])
//                                        ->first();
//
//                            $data = empty($user->user_name) ? '' : $user->id.' - '.$user->user_name;
//
//                            return $data;
//                         })
                         ->rawColumns(['subject', 'user_id'])
                         ->make(true);

    }

    public function getWarrantyLogs(Request $request)
    {
        $data = DB::table('order_log_activities')
                  ->where('type', 'warranty')
                  ->select('*')
                  ->orderBy('updated_at', 'DESC');


        return Datatables::of($data)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {


                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('order_log_activities.subject', 'like', "%{$request->get('search')}%");
                                 $query->orwhere('order_log_activities.order_id', 'like',
                                     "%{$request->get('search')}%");
                                 $query->orwhere('order_log_activities.dc_id', 'like', "%{$request->get('search')}%");

                             }
                         })

//                         ->addColumn('warranty_id', function ($row) {
//                             preg_match_all('/Warranty Claim ID: ([\d\.]*)/i', $row->subject, $matches);
//                             if ( !empty($matches[ 1 ][ 0 ])) {
//                                 return $matches[ 1 ][ 0 ];
//                             } else {
//                                 return '';
//                             }
//                         })
                         ->rawColumns(['subject', 'warranty_id', 'user_id'])
                         ->make(true);

    }

    public function geLibraryLogs(Request $request)
    {
        $data = DB::table('log_activities')
                  ->where('type', 'library')
                  ->select('log_activities.*')
                  ->orderBy('log_activities.updated_at', 'DESC');


        return Datatables::of($data)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {


                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('log_activities.subject', 'like', "%{$request->get('search')}%");
                             }

                         })
                         ->rawColumns(['subject', 'user_id'])
                         ->make(true);

    }

    public function gePriorityLogs(Request $request)
    {
        $data = DB::table('log_activities')
                  ->where('type', 'priority')
                  ->select('log_activities.*')
                  ->orderBy('log_activities.updated_at', 'DESC');


        return Datatables::of($data)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {


                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('log_activities.subject', 'like', "%{$request->get('search')}%");
                                 // $query->orwhere('log_activities.order_id', 'like', "%{$request->get('search')}%");
                                 //  $query->orwhere('log_activities.dc_id', 'like', "%{$request->get('search')}%");


                             }

                         })
                         ->rawColumns(['subject', 'user_id'])
                         ->make(true);

    }

    public function getNewsLogs(Request $request)
    {
        $data = DB::table('log_activities')
                  ->where('type', 'news')
                  ->select('log_activities.*')
                  ->orderBy('log_activities.updated_at', 'DESC');


        return Datatables::of($data)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {


                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('log_activities.subject', 'like', "%{$request->get('search')}%");
                                 //  $query->orwhere('log_activities.order_id', 'like', "%{$request->get('search')}%");
                                 //  $query->orwhere('log_activities.dc_id', 'like', "%{$request->get('search')}%");


                             }

                         })
                         ->rawColumns(['subject'])
                         ->make(true);

    }

    public function getActivityLogs(Request $request)
    {
        $data = DB::table('log_activities')
            // ->where('type', 'user')
                  ->where(function ($query) use ($request) {
                $query->where('type', '=', 'user');
//                      ->orWhere('type', '=', 'boat')
//                      ->orWhere('type', '=', 'roles')
//                      ->orWhere('type', '=', 'permission')
//                      //->orWhere('type', '=', 'news')
//                      ->orWhere('type', '=', 'library')
//                      ->orWhere('type', '=', 'part')
//                      ->orWhere('type', '=', 'customer');
            })
                  ->select('log_activities.*')
                  ->orderBy('log_activities.updated_at', 'DESC');


        return Datatables::of($data)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {


                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('log_activities.subject', 'like', "%{$request->get('search')}%");
                                 //    $query->orwhere('log_activities.order_id', 'like', "%{$request->get('search')}%");
                                 //    $query->orwhere('log_activities.dc_id', 'like', "%{$request->get('search')}%");


                             }

                         })
                         ->rawColumns(['subject', 'user_id'])
                         ->make(true);

    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function customerLogs(Request $request)
    {
        $user = DB::table('users')
                  ->select('id', 'name', 'email')
                  ->where(['delete_status' => 0])
                  ->get()->toArray();

        return view('customer-logs', ['user' => $user]);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function getCustomerLogs(Request $request)
    {
        $data = DB::table('log_activities')
                  ->where(function ($query) use ($request) {
                      $query->where('type', '=', 'customer');
                  })
                  ->select('log_activities.*')
                  ->orderBy('log_activities.updated_at', 'DESC');

        return Datatables::of($data)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {
                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('log_activities.subject', 'like', "%{$request->get('search')}%");
                             }
                         })
                         ->rawColumns(['subject'])
                         ->make(true);
    }

    /**
     * @param Request $request
     * @return \Illuminate\Contracts\Foundation\Application|\Illuminate\Contracts\View\Factory|\Illuminate\Contracts\View\View
     */
    public function adminGeneralLogs(Request $request)
    {
        $user = DB::table('users')
                  ->select('id', 'name', 'email')
                  ->where(['delete_status' => 0])
                  ->get();

        return view('admin-general-logs', ['user' => $user]);
    }

    public function adminErrorLogs(Request $request)
    {
        $user = DB::table('users')
                  ->select('id', 'name', 'email')
                  ->where(['delete_status' => 0])
                  ->get();

        return view('admin-error-logs', ['user' => $user]);
    }

    /**
     * @param Request $request
     * @return mixed
     */
    public function getAdminGeneralLogs(Request $request)
    {
        $data = DB::table('log_activities')
                  ->where(function ($query) use ($request) {
                      $query->where('type', '=', 'role')
                            ->orWhere('type', '=', 'permission')
                            ->orWhere('type', '=', 'email-preferences')
                            ->orWhere('type', '=', 'boat')
                            ->orWhere('type', '=', 'form')
                            ->orWhere('type', '=', 'branding')
                            ->orWhere('type', '=', 'columns');
                  })
                  ->select('log_activities.*')
                  ->limit(500)
                  ->orderBy('log_activities.updated_at', 'DESC');

        return Datatables::of($data)
                         ->addIndexColumn()
                         ->filter(function ($query) use ($request) {
                             if ( !empty($request->get('search'))) {
                                 $query->orwhere('log_activities.subject', 'like', "%{$request->get('search')}%");
                             }
                         })
                         ->rawColumns(['subject'])
                         ->make(true);
    }

    public function getErrorLogs(Request $request)
    {
        $appUrl = config('app.url');

        $query = DB::table('error_logs')
                   ->where('page_url', 'like', "%{$appUrl}%")
                   ->select('error_logs.*')
                   ->orderByDesc('error_logs.updated_at')->limit(500);

        return datatables()->of($query)

                           ->addIndexColumn()

                           ->filter(function ($query) use ($request) {

                               $search = $request->input('search.value');

                               if (!empty($search)) {

                                   $query->where(function ($q) use ($search) {

                                       $q->where('error_logs.error_message', 'like', "%{$search}%")
                                         ->orWhere('error_logs.stack_trace', 'like', "%{$search}%")
                                         ->orWhere('error_logs.page_url', 'like', "%{$search}%")
                                         ->orWhere('error_logs.ip_address', 'like', "%{$search}%");
                                   });
                               }
                           })

                           ->make(true);
    }


    /**
     * Return Email Logs
     *
     * @param Request $request
     * @return View
     */
    public function adminEmailLogs(Request $request)
    {
        $data = DB::table('email_logs')
                  ->select('email_logs.id', 'user_id', 'type_id', 'type', 'to', 'subject', 'body',
                      'email_logs.updated_at', 'name')
                  ->join('users', 'users.id', '=', 'email_logs.user_id')
                  ->get();

        // Get unique users (user_id + name)
        $singleData = $data->unique('user_id')->map(function ($item) {
            return [
                'user_id' => $item->user_id,
                'name'    => $item->name,
            ];
        })->values()->toArray();

        $order_id = DB::table('email_logs')->select('type_id')->distinct()->get();
        $type = DB::table('email_logs')->select('type')->distinct()->get();

        return view('email-logs', compact('data', 'type', 'order_id', 'singleData'));
    }


    function getGeoCode($address)
    {
        // geocoding api url
        $url = "https://maps.google.com/maps/api/geocode/json?address=$address&key=AIzaSyCZAzV9IVlipqz4X5yl13CdnD47xNDvkbs";
        // send api request
        $geocode = file_get_contents($url);
        $json = json_decode($geocode);
        print_r($json);
        die;
        $data[ 'lat' ] = $json->results[ 0 ]->geometry->location->lat;
        $data[ 'lng' ] = $json->results[ 0 ]->geometry->location->lng;

        return $data;
    }

    public function getproductname()
    {
        $organizationkey = Session::get('organization_key');
        $organizations = DB::connection('master')->table('organizations')->where('organization_key',
            $organizationkey)->get()->first();
        $product_name = @$organizations->product;
        if ($product_name == "") {
            $product_name = "Product";
        }

        return $product_name;

    }

    public function SearchParas(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();

            $searchterm = $input[ 'search' ];
            $search = substr($searchterm, 0, 2);


            $assigned_dealers = DB::table('users_dealer_mapping')->select('*')->where('user_id', '=',
                Auth::id())->first();
            $dealer_list = json_decode(@$assigned_dealers->dealers);
            if ($dealer_list) {

            } else {
                $dealer_list = array();
            }

            $isAdmin = Auth::user();
            $admin = $isAdmin->getRoleNames('admin')->toArray();


            if (Auth::user()->hasRole('SuperAdmin') || Auth::user()->hasRole('master')) {


                if (stripos($search, "bo") !== false) {

                    $tosearch = substr($searchterm, 2, strlen($searchterm));
                    $data = DB::table('boat_order')
                              ->select('order_id')
                              ->where('order_id', 'LIKE', "%{$tosearch}%")
                              ->get()->toArray();

                    $html = "";
                    $html .= '<div id="boatgroup">';
                    foreach ($data as $value) {

                        $html .= '<ul>
   <li>
   <a id="searchredirect" href="/admindashboard/' . $value->order_id . '/edit">BO' . $value->order_id . '</a></li></ul>';

                    }

                    $html .= '</div>';

                } elseif (stripos($search, "po") !== false) {

                    $tosearch = substr($searchterm, 2, strlen($searchterm));
                    $data = DB::table('part_order')
                              ->select('order_id')
                              ->where('order_id', 'LIKE', "%{$tosearch}%")
                              ->get()->toArray();

                    $html = "";
                    $html .= '<div id="partgroup">';
                    foreach ($data as $value) {

                        $html .= '<ul>
   <li>
   <a id="searchredirect" href="/part-admin-dashboard/' . $value->order_id . '/edit">PO' . $value->order_id . '</a></li></ul>';

                    }
                    $html .= '</div>';
                } elseif (stripos($search, "wc") !== false) {


                    $tosearch = substr($searchterm, 2, strlen($searchterm));
                    $data = DB::table('warranty')
                              ->select('id')
                              ->where('id', 'LIKE', "%{$tosearch}%")
                              ->get()->toArray();

                    $html = "";
                    $html .= '<div id="warrantygroup">';
                    foreach ($data as $value) {

                        $html .= '<ul>
   <li>
   <a id="searchredirect" href="/warrantyclaimsadmin/' . $value->id . '/edit">WC' . $value->id . '</a></li></ul>';

                    }
                    $html .= '</div>';
                } else {
                    $html = "<ul>";
                    $data1 = DB::table('boat_order')
                               ->select('order_id')
                               ->where(function ($query) use ($searchterm) {
                                   $query->orwhere('order_id', 'LIKE', "%{$searchterm}%");
                                   $query->orwhere('hull_id', 'LIKE', "%{$searchterm}%");
                                   $query->orwhere('engine_no', 'LIKE', "%{$searchterm}%");
                                   $query->orwhere('dc_id', 'LIKE', "%{$searchterm}%");
                                   $query->orwhere('unique_id', 'LIKE', "%{$searchterm}%");

                               })
                        //->where('order_id','LIKE',"%{$searchterm}%")
                               ->get()->toArray();

                    $html .= '<div id="boatgroup">';
                    foreach ($data1 as $value) {

                        $html .= '
   <li>
   <a id="searchredirect" href="/admindashboard/' . $value->order_id . '/edit">BO' . $value->order_id . '</a></li>';

                    }
                    $html .= '</div>';

                    $data2 = DB::table('part_order')
                               ->select('order_id')
                               ->where(function ($query) use ($searchterm) {
                                   $query->orwhere('order_id', 'LIKE', "%{$searchterm}%");
                                   $query->orwhere('dc_order', 'LIKE', "%{$searchterm}%");
                                   $query->orwhere('dir_order', 'LIKE', "%{$searchterm}%");

                               })
                               ->get()->toArray();

                    $html .= '<div id="partgroup">';
                    foreach ($data2 as $value) {

                        $html .= '
   <li>
   <a id="searchredirect" href="/part-admin-dashboard/' . $value->order_id . '/edit">PO' . $value->order_id . '</a></li>';

                    }
                    $html .= '</div>';
                    $data3 = DB::table('warranty')
                               ->select('id')
                               ->where(function ($query) use ($searchterm) {
                                   $query->orwhere('id', 'LIKE', "%{$searchterm}%");
                                   $query->orwhere('hull_id', 'LIKE', "%{$searchterm}%");
                                   $query->orwhere('dc_claim_id', 'LIKE', "%{$searchterm}%");
                                   $query->orwhere('dealer_claim', 'LIKE', "%{$searchterm}%");


                               })
                               ->get()->toArray();

                    $html .= '<div id="warrantygroup">';
                    foreach ($data3 as $value) {

                        $html .= '
   <li>
   <a id="searchredirect" href="/warrantyclaimsadmin/' . $value->id . '/edit">WC' . $value->id . '</a></li>';

                    }
                    $html .= '</div>';
                    $html .= "</ul>";

                    //$data = array_merge($data1, $data2, $data3);

                }
            } else {

                if (in_array($admin[ 0 ], $this->userType)) {
                    if (stripos($search, "bo") !== false) {

                        $tosearch = substr($searchterm, 2, strlen($searchterm));
                        $data = DB::table('boat_order')
                                  ->select('order_id')
                                  ->wherein('boat_order.user_id', $dealer_list)
                                  ->where('order_id', 'LIKE', "%{$tosearch}%")
                                  ->where('delete_status', 0)
                                  ->get()->toArray();

                        $html = "";
                        $html .= '<div id="boatgroup">';
                        foreach ($data as $value) {

                            $html .= '<ul>
   <li>
   <a id="searchredirect" href="/admindashboard/' . $value->order_id . '/edit">BO' . $value->order_id . '</a></li></ul>';

                        }
                        $html .= '</div>';

                    } elseif (stripos($search, "po") !== false) {

                        $tosearch = substr($searchterm, 2, strlen($searchterm));
                        $data = DB::table('part_order')
                                  ->select('order_id')
                                  ->wherein('part_order.user_id', $dealer_list)
                                  ->where('order_id', 'LIKE', "%{$tosearch}%")
                                  ->where('delete_status', 0)
                                  ->get()->toArray();

                        $html = "";
                        $html .= '<div id="partgroup">';
                        foreach ($data as $value) {

                            $html .= '<ul>
   <li>
   <a id="searchredirect" href="/part-admin-dashboard/' . $value->order_id . '/edit">PO' . $value->order_id . '</a></li></ul>';

                        }

                        $html .= '</div>';
                    } elseif (stripos($search, "wc") !== false) {


                        $tosearch = substr($searchterm, 2, strlen($searchterm));
                        $data = DB::table('warranty')
                                  ->select('id')
                                  ->wherein('warranty.user_id', $dealer_list)
                                  ->where('delete_status', 0)
                                  ->where(function ($query) use ($searchterm) {
                                      $query->orwhere('id', 'LIKE', "%{$searchterm}%");
                                      $query->orwhere('hull_id', 'LIKE', "%{$searchterm}%");
                                      $query->orwhere('dc_claim_id', 'LIKE', "%{$searchterm}%");
                                      $query->orwhere('dealer_claim', 'LIKE', "%{$searchterm}%");


                                  })
                                  ->get()->toArray();

                        $html = "";
                        $html .= '<div id="warrantygroup">';
                        foreach ($data as $value) {

                            $html .= '<ul>
   <li>
   <a id="searchredirect" href="/warrantyclaimsadmin/' . $value->id . '/edit">WC' . $value->id . '</a></li></ul>';

                        }
                        $html .= '</div>';
                    } else {
                        $html = "<ul>";
                        $data1 = DB::table('boat_order')
                                   ->select('order_id')
                                   ->wherein('boat_order.user_id', $dealer_list)
                                   ->where('delete_status', 0)
                                   ->where(function ($query) use ($searchterm) {
                                       $query->orwhere('order_id', 'LIKE', "%{$searchterm}%");
                                       $query->orwhere('hull_id', 'LIKE', "%{$searchterm}%");
                                       $query->orwhere('engine_no', 'LIKE', "%{$searchterm}%");
                                       $query->orwhere('dc_id', 'LIKE', "%{$searchterm}%");
                                       $query->orwhere('unique_id', 'LIKE', "%{$searchterm}%");

                                   })
                            //->where('order_id','LIKE',"%{$searchterm}%")
                                   ->get()->toArray();

                        $html .= '<div id="boatgroup">';

                        foreach ($data1 as $value) {

                            $html .= '
   <li>
   <a id="searchredirect" href="/admindashboard/' . $value->order_id . '/edit">BO' . $value->order_id . '</a></li>';

                        }
                        $html .= '</div>';

                        $data2 = DB::table('part_order')
                                   ->select('order_id')
                                   ->wherein('part_order.user_id', $dealer_list)
                                   ->where('delete_status', 0)
                                   ->where(function ($query) use ($searchterm) {
                                       $query->orwhere('order_id', 'LIKE', "%{$searchterm}%");
                                       $query->orwhere('dc_order', 'LIKE', "%{$searchterm}%");
                                       $query->orwhere('dir_order', 'LIKE', "%{$searchterm}%");

                                   })
                                   ->get()->toArray();

                        $html .= '<div id="partgroup">';
                        foreach ($data2 as $value) {

                            $html .= '
   <li>
   <a id="searchredirect" href="/part-admin-dashboard/' . $value->order_id . '/edit">PO' . $value->order_id . '</a></li>';

                        }
                        $html .= '</div>';
                        $data3 = DB::table('warranty')
                                   ->select('id')
                                   ->wherein('warranty.user_id', $dealer_list)
                                   ->where('delete_status', 0)
                                   ->where(function ($query) use ($searchterm) {
                                       $query->orwhere('id', 'LIKE', "%{$searchterm}%");
                                       $query->orwhere('hull_id', 'LIKE', "%{$searchterm}%");
                                       $query->orwhere('dc_claim_id', 'LIKE', "%{$searchterm}%");
                                       $query->orwhere('dealer_claim', 'LIKE', "%{$searchterm}%");


                                   })
                                   ->get()->toArray();

                        $html .= '<div id="warrantygroup">';
                        foreach ($data3 as $value) {

                            $html .= '
   <li>
   <a id="searchredirect" href="/warrantyclaimsadmin/' . $value->id . '/edit">WC' . $value->id . '</a></li>';

                        }
                        $html .= '</div>';
                        $html .= "</ul>";

                        //$data = array_merge($data1, $data2, $data3);

                    }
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
                    $html = "";

                    if (stripos($search, "bo") !== false) {

                        if (Auth::user()->can('boat-order-create')) {

                            $tosearch = substr($searchterm, 2, strlen($searchterm));
                            $data = DB::table('boat_order')
                                      ->select('order_id')
                                      ->wherein('boat_order.user_id', $userids)
                                      ->where('delete_status', 0)
                                      ->where('order_id', 'LIKE', "%{$tosearch}%")
                                      ->get()->toArray();

                            $html = "";
                            $html .= '<div id="boatgroup">';
                            foreach ($data as $value) {

                                $html .= '<ul>
   <li>
   <a id="searchredirect" href="/product-orders/' . $value->order_id . '/edit">BO' . $value->order_id . '</a></li></ul>';

                            }
                            $html .= '</div>';

                        }
                    } elseif (stripos($search, "po") !== false) {

                        if (Auth::user()->can('parts-for-all')) {
                            $tosearch = substr($searchterm, 2, strlen($searchterm));
                            $data = DB::table('part_order')
                                      ->select('order_id')
                                      ->wherein('part_order.user_id', $userids)
                                      ->where('delete_status', 0)
                                      ->where('order_id', 'LIKE', "%{$tosearch}%")
                                      ->get()->toArray();


                            $html .= '<div id="partgroup">';
                            foreach ($data as $value) {

                                $html .= '<ul>
   <li>
   <a id="searchredirect" href="/add-parts-order/' . $value->order_id . '/edit">PO' . $value->order_id . '</a></li></ul>';

                            }

                            $html .= '</div>';
                        }
                    } elseif (stripos($search, "wc") !== false) {

                        if (Auth::user()->can('warrantyclaim-list')) {

                            $tosearch = substr($searchterm, 2, strlen($searchterm));

                            $data = DB::table('warranty')
                                      ->select('id')
                                      ->wherein('warranty.user_id', $userids)
                                      ->where('delete_status', 0)
                                      ->where(function ($query) use ($searchterm,$tosearch) {
                                          $query->orwhere('id', 'LIKE', "%{$tosearch}%");
                                          $query->orwhere('hull_id', 'LIKE', "%{$searchterm}%");
                                          $query->orwhere('dc_claim_id', 'LIKE', "%{$searchterm}%");
                                          $query->orwhere('dealer_claim', 'LIKE', "%{$searchterm}%");


                                      })
                                      ->get()->toArray();

                            $html = "";
                            $html .= '<div id="warrantygroup">';
                            foreach ($data as $value) {

                                $html .= '<ul>
   <li>
   <a id="searchredirect" href="/warrantyclaims/' . $value->id . '/edit">WC' . $value->id . '</a></li></ul>';

                            }
                            $html .= '</div>';
                        }
                    } else {

                        $html = "<ul>";

                        if (Auth::user()->can('boat-order-create')) {
                            $data1 = DB::table('boat_order')
                                       ->select('order_id')
                                       ->wherein('boat_order.user_id', $userids)
                                       ->where('delete_status', 0)
                                       ->where(function ($query) use ($searchterm) {
                                           $query->orwhere('order_id', 'LIKE', "%{$searchterm}%");
                                           $query->orwhere('hull_id', 'LIKE', "%{$searchterm}%");
                                           $query->orwhere('engine_no', 'LIKE', "%{$searchterm}%");
                                           $query->orwhere('dc_id', 'LIKE', "%{$searchterm}%");
                                           $query->orwhere('unique_id', 'LIKE', "%{$searchterm}%");

                                       })
                                //->where('order_id','LIKE',"%{$searchterm}%")
                                       ->get()->toArray();

                            $html .= '<div id="boatgroup">';

                            foreach ($data1 as $value) {

                                $html .= '
   <li>
   <a id="searchredirect" href="/product-orders/' . $value->order_id . '/edit">BO' . $value->order_id . '</a></li>';

                            }
                            $html .= '</div>';
                        }


                        if (Auth::user()->can('parts-for-all')) {
                            $data2 = DB::table('part_order')
                                       ->select('order_id')
                                       ->wherein('part_order.user_id', $userids)
                                       ->where('delete_status', 0)
                                       ->where(function ($query) use ($searchterm) {
                                           $query->orwhere('order_id', 'LIKE', "%{$searchterm}%");
                                           $query->orwhere('dc_order', 'LIKE', "%{$searchterm}%");
                                           $query->orwhere('dir_order', 'LIKE', "%{$searchterm}%");

                                       })
                                       ->get()->toArray();

                            $html .= '<div id="partgroup">';
                            foreach ($data2 as $value) {

                                $html .= '
   <li>
   <a id="searchredirect" href="/add-parts-order/' . $value->order_id . '/edit">PO' . $value->order_id . '</a></li>';

                            }
                            $html .= '</div>';
                        }

                        if (Auth::user()->can('warrantyclaim-list')) {
                            $data3 = DB::table('warranty')
                                       ->select('id')
                                       ->wherein('warranty.user_id', $userids)
                                       ->where('delete_status', 0)
                                       ->where(function ($query) use ($searchterm) {
                                           $query->orwhere('id', 'LIKE', "%{$searchterm}%");
                                           $query->orwhere('hull_id', 'LIKE', "%{$searchterm}%");
                                           $query->orwhere('dc_claim_id', 'LIKE', "%{$searchterm}%");
                                           $query->orwhere('dealer_claim', 'LIKE', "%{$searchterm}%");


                                       })
                                       ->get()->toArray();

                            $html .= '<div id="warrantygroup">';
                            foreach ($data3 as $value) {

                                $html .= '
   <li>
   <a id="searchredirect" href="/warrantyclaims/' . $value->id . '/edit">WC' . $value->id . '</a></li>';

                            }
                            $html .= '</div>';
                        }
                        $html .= "</ul>";

                        //$data = array_merge($data1, $data2, $data3);

                    }
                }
            }

            return response($html)->header('Content-Type', 'text/html');

        }

    }

    public function SearchHistory(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();


            $search = $input[ 'search' ];
            $href = $input[ 'href' ];


            $db = DB::table('search_history')->insertGetId([
                'user_id'    => Auth::id(),
                'search'     => $search,
                'url'        => $href,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ]);
        }
    }

    public function GetSearchHistory(Request $request)
    {
        if ($request->ajax()) {
            $input = $request->all();


            $search = $input[ 'search' ];
            $data = DB::table('search_history as sh1')
                      ->select('sh1.search')
                      ->where('sh1.user_id', Auth::id())
                      ->whereRaw('sh1.created_at = (
        SELECT MAX(sh2.created_at)
        FROM search_history as sh2
        WHERE sh2.user_id = sh1.user_id AND sh2.search = sh1.search
    )')
                      ->orderBy('sh1.created_at', 'desc')
                      ->limit(15)
                      ->get()
                      ->toArray();


            if ($data) {
                $html = "<ul>";

                foreach ($data as $value) {

                    $html .= '<i class="fa fa-history" aria-hidden="true" style="font-size: 11px;"></i> <li id="stxt" style="display: inline;cursor:pointer;">' . $value->search . '</li><br />';

                }
                $html .= "<ul>";

                return response($html)->header('Content-Type', 'text/html');

            }
        }
    }

    public function getOrdersStats(Request $request)
    {

        $usertype = $request->input('type');

        $fy = $request->input('financial_year', 'current');

        if ($fy === 'current') {
            $endDate = now()->endOfMonth();
            $startDate = $endDate->copy()->subMonths(11)->startOfMonth();
        } else {
            $startDate = Carbon::create($fy, 7, 1)->startOfDay();
            $endDate = Carbon::create($fy + 1, 6, 30)->endOfDay();
        }


        if ($usertype == "admin") {


            $boatOrders = DB::table('boat_order')
                            ->selectRaw("DATE_FORMAT(created_at, '%b %Y') as month, COUNT(*) as count")
                            ->whereBetween('created_at', [$startDate, $endDate])
                            ->where('boat_order.mfg_status', "!=", "Drafted")
                            ->groupBy('month')
                            ->pluck('count', 'month');

            $partOrders = DB::table('part_order')
                            ->selectRaw("DATE_FORMAT(created_at, '%b %Y') as month, COUNT(*) as count")
                            ->whereBetween('created_at', [$startDate, $endDate])
                            ->where('part_order.mfg_status', "!=", "Drafted")
                            ->groupBy('month')
                            ->pluck('count', 'month');

            $warranties = DB::table('warranty')
                            ->selectRaw("DATE_FORMAT(created_at, '%b %Y') as month, COUNT(*) as count")
                            ->whereBetween('created_at', [$startDate, $endDate])
                            ->where('warranty.status', "!=", "New (HOLD)")
                            ->groupBy('month')
                            ->pluck('count', 'month');

            // Only for dropdown
            $years = DB::table('boat_order')
                       ->selectRaw("YEAR(created_at - INTERVAL 6 MONTH) as financial_year")
                       ->union(
                           DB::table('part_order')->selectRaw("YEAR(created_at - INTERVAL 6 MONTH) as financial_year")
                       )
                       ->union(
                           DB::table('warranty')->selectRaw("YEAR(created_at - INTERVAL 6 MONTH) as financial_year")
                       )
                       ->distinct()
                       ->orderByDesc('financial_year')
                       ->pluck('financial_year')->filter()->values(); // remove nulls and reset index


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


            $boatOrders = DB::table('boat_order')
                            ->selectRaw("DATE_FORMAT(created_at, '%b %Y') as month, COUNT(*) as count")
                            ->whereIn('boat_order.user_id', $userids)
                            ->whereBetween('created_at', [$startDate, $endDate])
                ->where('boat_order.mfg_status', "!=", "Drafted")
                            ->groupBy('month')
                            ->pluck('count', 'month');

            $partOrders = DB::table('part_order')
                            ->selectRaw("DATE_FORMAT(created_at, '%b %Y') as month, COUNT(*) as count")
                            ->whereIn('part_order.user_id', $userids)
                            ->whereBetween('created_at', [$startDate, $endDate])
                ->where('part_order.mfg_status', "!=", "Drafted")
                            ->groupBy('month')
                            ->pluck('count', 'month');

            $warranties = DB::table('warranty')
                            ->selectRaw("DATE_FORMAT(created_at, '%b %Y') as month, COUNT(*) as count")
                            ->whereIn('warranty.user_id', $userids)
                            ->whereBetween('created_at', [$startDate, $endDate])
                ->where('warranty.status', "!=", "New (HOLD)")
                            ->groupBy('month')
                            ->pluck('count', 'month');

            // Only for dropdown
            $years = DB::table('boat_order')
                       ->selectRaw("YEAR(created_at - INTERVAL 6 MONTH) as financial_year")
                       ->union(
                           DB::table('part_order')->selectRaw("YEAR(created_at - INTERVAL 6 MONTH) as financial_year")
                       )
                       ->union(
                           DB::table('warranty')->selectRaw("YEAR(created_at - INTERVAL 6 MONTH) as financial_year")
                       )
                       ->distinct()
                       ->orderByDesc('financial_year')
                       ->pluck('financial_year')->filter()->values(); // remove nulls and reset index


        }

        return response()->json([
            'product_orders' => $boatOrders,
            'part_orders'    => $partOrders,
            'warranties'     => $warranties,
            'years'          => $years
        ]);
    }
}
