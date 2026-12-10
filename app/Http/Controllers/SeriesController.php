<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Series;

class SeriesController extends Controller
{
    public function index(){
        $series = Series::paginate(10);
        return view('series.index',compact('series'));
    }
    public function create(){
        return view('series.create');
    }
    public function store(Request $request){
        $series_existance = Series::where('name',$request->name)->first();
        if($series_existance){
            \Session::flash('message','Series name already exist in our record.');
            return redirect()->back()->with('message_type','danger');
        }
        Series::create(['name'=>$request->name , $request->description]);

        \Session::flash('message','Series added successfully.');
        return redirect()->route('series.index')->with('message_type','success');
    }
    public function destroy($id){
        Series::find($id)->delete();

        \Session::flash('message','Record deleted successfully.');
        return redirect()->route('series.index')->with('message_type','success');
    }
    public function edit($id){
        $series = Series::find($id);

        return view('series.create',compact('series'));
    }
    public function update(Request $request){
        
        //check existence
        $series_existence = Series::where('name',$request->name)->where('id','!=',$request->id)->first();
        if($series_existence){
            \Session::flash('message','Series name already exist in our record.');
            return redirect()->back()->with('message_type','danger');
        }

        Series::find($request->id)->update([
            'name' => $request->name,
            'description' => $request->description,
        ]);

        \Session::flash('message','Record updated successfully.');

        return redirect()->route('series.index')->with('message_type','success');
    }
}
