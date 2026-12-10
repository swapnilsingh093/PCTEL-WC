<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ExtOhCostMulitplier;

class CostMultiplier extends Controller
{
    public function index(){
        $cost_multiplier = ExtOhCostMulitplier::all();
        return view('cost_multiplier.index')->with(['cost_multiplier' => $cost_multiplier]);
    }
    public function edit($id){
        $cost_multiplier = ExtOhCostMulitplier::find($id);
        return view('cost_multiplier.edit')->with(['cost_multiplier' => $cost_multiplier]);
    }
    public function update(Request $request){
        $data = $request->all();
        $multiplier = $request->multiplier ?? null;
        
        ExtOhCostMulitplier::find($request->id)->update([
            'value' => $request->value,
            'multiplier' => $multiplier
        ]);  

        return redirect()->route('cost_multiplier.index');
    }
    public function stripping_index(Request $request){ 
        $strippings = \DB::table('strippings')->get();
        return view('cost_multiplier.stripping.index')->with(['strippings' => $strippings]);
    }  
    public function stripping_edit($id){
        $stripping = \DB::table('strippings')->where('id',$id)->first();
        return view('cost_multiplier.stripping.edit')->with(['stripping' => $stripping]);
    }
      public function stripping_update(Request $request){
        $data = $request->all();
        
        \DB::table('strippings')->where('id',$request->id)->update([
            'value' => $request->value,
        ]);  

        return redirect()->route('cost_multiplier.stripping-index');
    }
    public function cutting_index(Request $request){
         $cuttings = \DB::table('cuttings')->orderBy('top', 'asc')->get();
        return view('cost_multiplier.cutting.index')->with(['cuttings' => $cuttings]);
	}
	public function cutting_create(Request $request){
        return view('cost_multiplier.cutting.create');
	}
	public function cutting_store(Request $request){
        $data = $request->all();
        \DB::table('cuttings')->insert([
            'top' => $request->top,
            'bottom' => $request->bottom,
            'time_per_run' => $request->time_per_run
        ]);  
		\Session::flash('success','Added Successfully');
		 
        return redirect()->route('cost_multiplier.cutting-index');
    }
	public function cutting_edit($id){
        $cutting = \DB::table('cuttings')->where('id',$id)->first();
        return view('cost_multiplier.cutting.edit')->with(['cutting' => $cutting]);
    }
    public function cutting_delete($id){
        $cutting = \DB::table('cuttings')->where('id',$id)->delete();
        
        return redirect()->route('cost_multiplier.cutting-index');
    }
    public function cutting_update(Request $request){
        $data = $request->all();
        \DB::table('cuttings')->where('id',$request->id)->update([
            'top' => $request->top,
            'bottom' => $request->bottom,
            'time_per_run' => $request->time_per_run
        ]);  

        return redirect()->route('cost_multiplier.cutting-index');
    }
}
