<?php

namespace App\Http\Controllers;
use App\Models\Cable;
use App\Models\CableType;
use App\Models\HeatShrink;

use Illuminate\Http\Request;

class CableController extends Controller
{
    public function type_index(Request $request){
        $cable_types =  CableType::paginate(10);
        return view('cables.types.index')->with(['cable_types'=>$cable_types]);
    }
    public function type_create(Request $request){
        $cable_lengths = [
            '0-25' => '0 to 25 ft',
            '25-50' => '25 ft + to 50 ft',
            '50-500' => '50 ft +',
            '0-500' => '0 ft +',
            '25-500' => '25 ft +'
        ];

        $heatShrink =  HeatShrink::all();
        return view('cables.types.create')->with(['heatShrink'=>$heatShrink,'cable_lengths' => $cable_lengths]);
    }
    public function type_store(Request $request){
        $check_cable_type = CableType::where('name',$request->name)->first();
        if($check_cable_type){
            \Session::flash('message','Cable type already exists');
            return redirect()->back()->with('message_type','danger');
        }       

        $name = $request->name;
        $part = $request->part;
        $description = $request->description;

        $file = $request->file('image');
        $filename = time() . '_' . $file->getClientOriginalName(); // filename
        $destinationPath = public_path('images/cables'); // public/images
        $file->move($destinationPath, $filename);
        $cable = CableType::create([
            'name' => $name,
            'part' => $part,
            'code' => $request->code,
            'description' => $description,
            'price' => $request->price,
            'heat_shrink_id' => $request->heat_shrink_id,
            'image' => $filename,
            '250_uph' => $request['250_uph']??'',
            '140_uph' => $request['140_uph']??'',
            '50_uph' => $request['50_uph']??'',
        ]);

        \Session::flash('message','Cable type added successfully');
        return redirect()->route('cable_types.index')->with('message_type','success');
    }
    public function type_edit(Request $request){
        $cable_lengths = [
            '0-25' => '0 to 25 ft',
            '25-50' => '25 ft + to 50 ft',
            '50-500' => '50 ft +',
            '0-500' => '0 ft +',
            '25-500' => '25 ft +'
        ];

        $heatShrink =  HeatShrink::all();
        $id = $request->id;
        $cable = CableType::find($id);

        return view('cables.types.create')->with(['cable' => $cable,'heatShrink' => $heatShrink,'cable_lengths' => $cable_lengths]);
    }   
    public function type_update(Request $request){
        //upload image if uploaded
        $updatedData = ['name' => $request->name,'code'=>$request->code,'description' => $request->description,
                    'price' => $request->price,'heat_shrink_id' => $request->heat_shrink_id,
                    '250_uph' => $request['250_uph']??'','140_uph' => $request['140_uph']??'','50_uph' => $request['50_uph']??''
                    ];
                    
        if($request->image){
            $file = $request->file('image');
            $filename = time() . '_' . $file->getClientOriginalName(); // filename
            $destinationPath = public_path('images/cables'); // public/images
            $file->move($destinationPath, $filename);
            $updatedData['image'] =  $filename; 
        }
        $cable = CableType::find($request->id)->update($updatedData);

        \Session::flash('message','Cable type updated successfully');
        return redirect()->route('cable_types.index')->with('message_type','success');
    }   
    public function type_destroy(Request $request){
        $id = $request->id;
        $deleteRecord = CableType::find($id)->delete();
        \Session::flash('message','Cable type deleted successfully');
        return redirect()->route('cable_types.index')->with('message_type','success');
    }
}
