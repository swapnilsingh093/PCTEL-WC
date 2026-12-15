<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\HeaderController;
use Illuminate\Support\Facades\Session;
use App\Models\CableType;
use App\Models\OrderDetail;

class LogsController extends Controller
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
        $order_details = OrderDetail::with(['configuration_summary', 'distributor'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('orders.index')->with(['order_details'=>$order_details]); 
    }
     public function detail(Request $request)
    {
        $order_detail = OrderDetail::with(['configuration_summary', 'distributor'])->find($request->id);

        return view('orders.detail')->with(['order_detail'=>$order_detail]); 
    }
}
