<?php

namespace App\Http\Controllers;

use DOMDocumentType;
use Illuminate\Http\Request;
use App\Http\Controllers\HeaderController;
use App\Http\Controllers\FooterController;
use Illuminate\Support\Facades\Session;
use App\Models\CableType;
use App\Models\Series;
use App\Models\Connector;
use App\Models\ConfigurationSummary;
use App\Models\Distributor;
use App\Models\OrderDetail;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use DateTime;
use Illuminate\Support\Facades\DB;
use App\Models\ExtOhCostMulitplier;
use Illuminate\Support\Facades\Cache;

class HomeController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $cable_types = CableType::all();
        if (!Cache::get('header_content')) {
            $headerController = new HeaderController();
            $headerController->getHeaderData();
        }
          if (!Cache::get('prefooterContent')) {
            $footerController = new FooterController();
            $footerController->fetchFooter();
        }
        return view('home')->with(['cable_types'=>$cable_types]); 
    }
    private function convertToFeet($length,$unit){
        $result = "";
        if($unit == 'IN'){
            $result = $length / 12;
        }
        elseif($unit == 'M'){
            $result = $length * 3.28084;
        }
        else{
            $result = $length;
        }
        return $result;
    }
    private function packagingUPH($cableType,$cable_length){
       $twoFifty_uph = $cableType['250_uph'];
       $oneFourty_uph = $cableType['140_uph'];
       $fifty_uph = $cableType['50_uph'];

       $twoFiftyParts = explode('-', $twoFifty_uph);
       $oneFourtyParts = explode('-', $oneFourty_uph);
       $FiftyParts = explode('-', $fifty_uph);

       if(count($twoFiftyParts)>1 && $twoFiftyParts[0]<$cable_length && $twoFiftyParts[1]>=$cable_length){
        return 250;
       }
       elseif(count($oneFourtyParts)>1 && $oneFourtyParts[0]<$cable_length && $oneFourtyParts[1]>=$cable_length){
        return 140;
       }
       elseif(count($FiftyParts)>1 && $FiftyParts[0]<$cable_length && $FiftyParts[1]>=$cable_length){
        return 50;
       }
       else{
        return 10;
       }
    }
    public function cableConnectorSeries(Request $request){
        $connector_series = Series::select('series.*')
                            ->join('connectors', 'connectors.series_id' ,'=','series.id')
                            ->join('connector_cableType', 'connector_cableType.connector_id', '=', 'connectors.id')
                            ->join('cable_types', 'cable_types.id', '=', 'connector_cableType.cable_type_id')
                            ->where('cable_types.id', $request->cable_type_id)
                            ->distinct()
                            ->get();
        return response()->json([
            'connector_series' => $connector_series
        ],200);
    }
    public function seriesCableConnectors(Request $request){
        $series_id = $request->series_id;
        $cable_type_id = $request->cable_type_id;
        $connectors = Connector::select('connectors.*','connector_cableType.*')
                      ->join('connector_cableType','connector_cableType.connector_id','=','connectors.id')
                      ->join('cable_types', 'cable_types.id', '=', 'connector_cableType.cable_type_id')
                      ->where('connectors.series_id',$series_id)
                      ->where('cable_types.id',$cable_type_id)
                      ->get();
        return response()->json(['connectors' => $connectors],200);
    }
    public function userConfigurationSummary(Request $request){
        $cable_type_id = $request->cable_type;
        $cable_length = $this->convertToFeet($request->cable_length,$request->cable_unit);

        //This Feet cable length should be Round to one decimal place (ex: 0.7 inches)
        $part_num_cable_len = $request->cable_length.$request->cable_unit;
        $cable_raw_length = strtolower($request->cable_length . ' ' . $request->cable_unit);
        
        $series_left = $request->series_left;
        $connector_left_id = $request->connector_left;

        $cableType = CableType::find($cable_type_id);
        $connector_left = Connector::find($connector_left_id);

        $part_number = 'CBL-'.$cableType->code.'-'.$part_num_cable_len.'-'.$connector_left->code;
        $ext_oh_cost_multiplier = ExtOhCostMulitplier::where('key','cost_multiplier')->first();

        $series_right = null;
        $connector_right_id = null;
        $connector_right = null;
        if(!$request->right_blunt){
            $series_right = $request->series_right;
            $connector_right_id = $request->connector_right;
            $connector_right = Connector::find($connector_right_id);
            $part_number = $part_number."-".$connector_right->code;
        }else{
            $part_number = $part_number."-".'XX';
        }

        $product_qty = $request->product_qty;

        //calculate price
        
        $labor_price_value = ExtOhCostMulitplier::where('key','labor_rate')->first();
        $labor_rate = $labor_price_value->value;

        $overhead_rate_value = ExtOhCostMulitplier::where('key','labor_overhead_rate')->first();
        
        // $overhead_rate = $labor_rate*1.734*0.5;  //raw formula
        $overhead_rate = $labor_rate*$overhead_rate_value->value*$overhead_rate_value->multiplier;

        $stripping = 'single_sided';
        $cable_mat_cost = $cableType->price;
        $cable_ext_mat_cost = $cable_mat_cost * $cable_length;
        $cable_ext_oh_cost = $cable_ext_mat_cost * $ext_oh_cost_multiplier->value;

        $connector_cable_left = $connector_left->cableTypes->where('id',$cableType->id)->first();
        $left_conn_mat_cost = $connector_cable_left->pivot->price;
        $left_conn_ext_mat_cost = $left_conn_mat_cost;
        $left_conn_ext_oh_cost = $left_conn_ext_mat_cost * $ext_oh_cost_multiplier->value;
        $connector_cable_right = $connector_right ? $connector_right->cableTypes->where('id',$cableType->id)->first() : null;
        
        $right_conn_mat_cost=0;
        $right_conn_ext_mat_cost = 0;
        $right_conn_ext_oh_cost = 0;
        if(!$request->right_blunt){
            $right_conn_mat_cost = $connector_cable_right->pivot->price;
            $right_conn_ext_mat_cost = $right_conn_mat_cost;
            $right_conn_ext_oh_cost = $right_conn_ext_mat_cost * $ext_oh_cost_multiplier->value;
            $stripping = 'double_sided';
        }

        $heat_shrink_qty = $stripping == 'single_sided' ? 1 : 2;
        $heat_shrink_mat_cost = $cableType->heatshrink->cost;
        $heat_shrink_ext_mat_cost = $heat_shrink_mat_cost * $heat_shrink_qty;
        $heat_shrink_ext_OH_cost = $heat_shrink_ext_mat_cost * $ext_oh_cost_multiplier->value;
        $total_ext_MAT_cost = $cable_ext_mat_cost+$left_conn_ext_mat_cost+$right_conn_ext_mat_cost+$heat_shrink_ext_mat_cost;
        $total_ext_OH_cost = $cable_ext_oh_cost+$left_conn_ext_oh_cost+$right_conn_ext_oh_cost+$heat_shrink_ext_OH_cost;
        
        //calculate labor time
        $cutting = DB::table('cuttings')->where('bottom', '>=', $cable_length)->where('top', '<', $cable_length)->first();
        $stripping = DB::table('strippings')->where('name',$stripping)->first();
        
        $connector_left_time = $connector_cable_left->pivot->uph;
        $connector_left_uph = (60/$connector_left_time)*60;
        $connector_right_uph =0;
        if(!$request->right_blunt){
         $connector_right_time = $connector_cable_right->pivot->uph;
         $connector_right_uph = (60/$connector_right_time)*60;
        }


        //calculate packaging time
        $cable_packaging_uph=0;
        $cable_packaging_uph = $this->packagingUPH($cableType,$cable_length);
        $packaging_time = (60/$cable_packaging_uph)*60;
        $total_time_sec = $cutting->time_per_run + $stripping->value + $connector_left_uph + $connector_right_uph + $packaging_time;
        $total_time_min = $total_time_sec/60;

        $labor_price = ($total_time_min * $labor_rate)/60;
        $overhead_price = ($total_time_min * $overhead_rate)/60;

        //calculate total price $total_ext_OH_cost
        $total_cost = $total_ext_MAT_cost+$total_ext_OH_cost+$labor_price+$overhead_price;
        // $total_cost = $total_cost * $product_qty;

        $margin_percent_value = ExtOhCostMulitplier::where('key','margin')->first();
        
        // $margin_percent = 40;
        $margin_percent = $margin_percent_value->value;

        // $total_price = round($total_cost / (1 - ($margin_percent / 100)),2);
        $total_price = $total_cost / (1 - ($margin_percent / 100));

        // dd($total_price, $total_price*$product_qty);
        $total_price = (number_format($total_price * $product_qty, 2, '.', ''));
        $pricing = ConfigurationSummary::pricingBreakdown($total_price);

        $config_summary = ConfigurationSummary::create([
            'unique_id' => uniqid(),
            'part_number' => $part_number,
            'series_left_id' => $series_left,
            'connector_left_id' => $connector_left_id,
            'cable_type_id' => $cable_type_id,
            'series_right_id' => $series_right,
            'connector_right_id' => $connector_right_id,
            'cable_length' => $cable_length,
            'measurement_unit' => 'ft',
            'product_qty' => $product_qty,
            'price' => $pricing['distributor_price'],
            'distributor_margin' => $pricing['distributor_margin'],
            'cable_price' => $pricing['cable_price'],
            'cable_raw_length' => $cable_raw_length,
        ]);

        // $cable_type_id = $request->cable_type;
        // $cable_length = $this->convertToFeet($request->cable_length,$request->cable_unit);

        // //This Feet cable length should be Round to one decimal place (ex: 0.7 inches)
        // $part_num_cable_len = $request->cable_length.$request->cable_unit;
        // $cable_raw_length = strtolower($request->cable_length . ' ' . $request->cable_unit);
        
        // $series_left = $request->series_left;
        // $connector_left_id = $request->connector_left;

        // $cableType = CableType::find($cable_type_id);
        // $connector_left = Connector::find($connector_left_id);

        // $part_number = 'CBL-'.$cableType->code.'-'.$part_num_cable_len.'-'.$connector_left->code;
        // $ext_oh_cost_multiplier = ExtOhCostMulitplier::where('key','cost_multiplier')->first();

        // $series_right = null;
        // $connector_right_id = null;
        // $connector_right = null;
        // if(!$request->right_blunt){
        //     $series_right = $request->series_right;
        //     $connector_right_id = $request->connector_right;
        //     $connector_right = Connector::find($connector_right_id);
        //     $part_number = $part_number."-".$connector_right->code;
        // }else{
        //     $part_number = $part_number."-".'XX';
        // }

        // $product_qty = $request->product_qty;

        // //calculate price
        
        // $labor_price_value = ExtOhCostMulitplier::where('key','labor_rate')->first();
        // $labor_rate = $labor_price_value->value;

        // $overhead_rate_value = ExtOhCostMulitplier::where('key','labor_overhead_rate')->first();
        
        // // $overhead_rate = $labor_rate*1.734*0.5;  //raw formula
        // $overhead_rate = $labor_rate*$overhead_rate_value->value*$overhead_rate_value->multiplier;

        // $stripping = 'single_sided';
        // $cable_mat_cost = $cableType->price;
        // $cable_ext_mat_cost = $cable_mat_cost * $cable_length;
        // $cable_ext_oh_cost = $cable_ext_mat_cost * $ext_oh_cost_multiplier->value;

        // $connector_cable_left = $connector_left->cableTypes->where('id',$cableType->id)->first();
        // $left_conn_mat_cost = $connector_cable_left->pivot->price;
        // $left_conn_ext_mat_cost = $left_conn_mat_cost * $product_qty;
        // $left_conn_ext_oh_cost = $left_conn_ext_mat_cost * $ext_oh_cost_multiplier->value;
        // $connector_cable_right = $connector_right ? $connector_right->cableTypes->where('id',$cableType->id)->first() : null;
        
        // $right_conn_mat_cost=0;
        // $right_conn_ext_mat_cost = 0;
        // $right_conn_ext_oh_cost = 0;
        // if(!$request->right_blunt){
        //     $right_conn_mat_cost = $connector_cable_right->pivot->price;
        //     $right_conn_ext_mat_cost = $right_conn_mat_cost * $product_qty;
        //     $right_conn_ext_oh_cost = $right_conn_ext_mat_cost * $ext_oh_cost_multiplier->value;
        //     $stripping = 'double_sided';
        // }

        // $heat_shrink_qty = $stripping == 'single_sided' ? 1 : 2;
        // $heat_shrink_mat_cost = $cableType->heatshrink->cost;
        // $heat_shrink_ext_mat_cost = $heat_shrink_mat_cost * $heat_shrink_qty;
        // $heat_shrink_ext_OH_cost = $heat_shrink_ext_mat_cost * $ext_oh_cost_multiplier->value;
        // $total_ext_MAT_cost = $cable_ext_mat_cost+$left_conn_ext_mat_cost+$right_conn_ext_mat_cost+$heat_shrink_ext_mat_cost;
        // $total_ext_OH_cost = $cable_ext_oh_cost+$left_conn_ext_oh_cost+$right_conn_ext_oh_cost+$heat_shrink_ext_OH_cost;
        
        // //calculate labor time
        // $cutting = DB::table('cuttings')->where('bottom', '>=', $cable_length)->where('top', '<', $cable_length)->first();
        // $stripping = DB::table('strippings')->where('name',$stripping)->first();
        
        // $connector_left_time = $connector_cable_left->pivot->uph;
        // $connector_left_uph = (60/$connector_left_time)*60;
        // $connector_right_uph =0;
        // if(!$request->right_blunt){
        //  $connector_right_time = $connector_cable_right->pivot->uph;
        //  $connector_right_uph = (60/$connector_right_time)*60;
        // }


        // //calculate packaging time
        // $cable_packaging_uph=0;
        // $cable_packaging_uph = $this->packagingUPH($cableType,$cable_length);
        // $packaging_time = (60/$cable_packaging_uph)*60;
        // $total_time_sec = $cutting->time_per_run + $stripping->value + $connector_left_uph + $connector_right_uph + $packaging_time;
        // $total_time_min = $total_time_sec/60;

        // $labor_price = ($total_time_min * $labor_rate)/60;
        // $overhead_price = ($total_time_min * $overhead_rate)/60;

        // //calculate total price $total_ext_OH_cost
        // $total_cost = $total_ext_MAT_cost+$total_ext_OH_cost+$labor_price+$overhead_price;
        // $total_cost = $total_cost * $product_qty;

        // $margin_percent_value = ExtOhCostMulitplier::where('key','margin')->first();
        
        // // $margin_percent = 40;
        // $margin_percent = $margin_percent_value->value;

        // // $total_price = round($total_cost / (1 - ($margin_percent / 100)),2);
        // $total_price = number_format($total_cost / (1 - ($margin_percent / 100)), 2, '.', '');
        
        // $config_summary = ConfigurationSummary::create([
        //     'unique_id' => uniqid(),
        //     'part_number' => $part_number,
        //     'series_left_id' => $series_left,
        //     'connector_left_id' => $connector_left_id,
        //     'cable_type_id' => $cable_type_id,
        //     'series_right_id' => $series_right,
        //     'connector_right_id' => $connector_right_id,
        //     'cable_length' => $cable_length,
        //     'measurement_unit' => 'ft',
        //     'product_qty' => $product_qty,
        //     'price' => $total_price,
        //     'cable_raw_length' => $cable_raw_length,
        // ]);

        return redirect()->route('config.summary',['id' => $config_summary->unique_id]);
    }
    public function configSummary(Request $request, $id)
    {
        $config_summary = ConfigurationSummary::where('unique_id', $id)->firstOrFail();
        $distributors = Distributor::where('is_enabled', true)->orderBy('name')->get();

        return view('config-summary', compact('config_summary', 'distributors'));
    }

    public function userSubmitOrder(Request $request)
    {
        $config_summary = ConfigurationSummary::where('unique_id', $request->config_summary_id)->firstOrFail();

        $hasEnabledDistributors = Distributor::where('is_enabled', true)->exists();
        $distributor = null;

        if ($request->filled('distributor_id')) {
            $distributor = Distributor::where('is_enabled', true)->find($request->distributor_id);
            if (! $distributor) {
                return redirect()->back()
                    ->withInput()
                    ->withErrors(['distributor_id' => 'Please select a valid distributor.']);
            }
        } elseif ($hasEnabledDistributors) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['distributor_id' => 'Please select a distributor before submitting an order.']);
        }

        try {
            $MAIL_FROM_ADDRESS = env('MAIL_FROM_ADDRESS') ?? 'no.reply@pctel.com';
            $MAIL_FROM_NAME = env('MAIL_FROM_NAME') ?? 'pctel.com';
            $MAIL_TO_ADDRESS = $distributor
                ? $distributor->email
                : (env('MAIL_TO_ADDRESS') ?? 'aditya.shah@pctel.com');
            $APP_ENV = env('APP_ENV') ?? 'dev';

            //store the order detail into the database
            $orderDetail = OrderDetail::create([
                'first_name' => $request->first_name,
                'last_name' => $request->last_name,
                'company_name' => $request->company_name,
                'user_email' => $request->user_email,
                'phone_number' => $request->phone_number,
                'configuration_summary_id' => $config_summary->id,
                'distributor_id' => $distributor?->id,
                'distributor_price' => $config_summary->distributor_price,
                'distributor_margin' => $config_summary->distributor_margin,
                'cable_price' => $config_summary->cable_price,
            ]);

            $orderDetail->load(
                'distributor',
                'configuration_summary.cableType',
                'configuration_summary.left_connector.cableTypes',
                'configuration_summary.right_connector.cableTypes'
            );

            $input = $orderDetail->created_at;
            $date = new DateTime($input);
            $formatted_date = $date->format('M j, Y, g:i A');
            //send mail with full configuration
            Mail::send('email.order-detail', ['orderDetail' => $orderDetail, 'formatted_date' => $formatted_date], function ($message) use ($orderDetail, $MAIL_FROM_ADDRESS, $MAIL_FROM_NAME, $MAIL_TO_ADDRESS) {
                $message->from($MAIL_FROM_ADDRESS, $MAIL_FROM_NAME)
                    ->replyTo($orderDetail['user_email'], $orderDetail['first_name'])
                    ->to($MAIL_TO_ADDRESS)
                    ->subject('PCTEL Cable Configurator Order # ' . $orderDetail->formatted_order_number);
            });

            return redirect()->route('user.thank_you');
        } catch (\Throwable $err) {
            Log::error('Order submission email failed: ' . $err->getMessage());

            return redirect()->route('user.thank_you');
        }
    }
    public function thankyou(){
        return view('thankyou');
    }
    public function unknownURL(){
        return redirect()->route('user.home');
    }
}
