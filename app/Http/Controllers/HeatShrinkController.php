<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\HeatShrink;

class HeatShrinkController extends Controller
{
    public function index(){
        $heat_shrinks = HeatShrink::paginate(10);
        return view('heatShrink.index')->with(['heat_shrinks'=>$heat_shrinks]);
    }
    public function create(){
        return view('heatShrink.create');
    }
    public function store(Request $request){
        $check_heatShrink = HeatShrink::where('part',$request->part)->first();
        if($check_heatShrink){
            \Session::flash('message','Record already exists');
            return redirect()->back()->with('message_type','danger');
        }   
        $data = [
            'part' => $request->part,
            'cost' => $request->cost,
        ];

        HeatShrink::create($data);
        \Session::flash('message','Record added successfully');
        return redirect()->route('heat_shrink.index')->with('message_type','success');
    }
    public function edit(Request $request){
        $id = $request->id;
        $heatShrink = HeatShrink::find($id);

        return view('heatShrink.create')->with(['heatShrink' => $heatShrink]);
    }   
    public function update(Request $request){
        //check existence
        $check_heatShrink = HeatShrink::where('part',$request->part)->where('id','!=',$request->id)->first();
        if($check_heatShrink){
            \Session::flash('message','Part already exist in record.');
            return redirect()->back()->with('message_type','danger');
        }
       $id = $request->id;
       HeatShrink::find($id)->update([
        'part' => $request->part,
        'cost' => $request->cost,
       ]);
       \Session::flash('message','A record updated successfully');
       return redirect()->route('heat_shrink.index')->with('message_type','success');
    }   
    public function destroy(Request $request){
        $deleteRecord = HeatShrink::find($request->id)->delete();
        \Session::flash('message','A record deleted successfully');
        return redirect()->route('heat_shrink.index')->with('message_type','success');
    }
}
