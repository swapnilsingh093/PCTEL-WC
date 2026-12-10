<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Connector;
use App\Models\CableType;
use App\Models\Series;
use Illuminate\Support\Facades\DB;

class ConnectorController extends Controller
{
    public function index(){
        $connectors = Connector::paginate(10);
        return view('connector.index')->with(['connectors'=>$connectors]);
    }
    public function create(){
        $connector = []; //its not useful
        $cables = CableType::all();
        $series = Series::all();
        return view('connector.create',compact('series','cables','connector'));
    }
    public function store(Request $request){
        try{ 
            $check_connector = Connector::where('name',$request->name)->get()->toArray();
            if(count($check_connector)>0){
                \Session::flash('message','Connector already exists');
                return redirect()->back()->with('message_type','danger');
            }
        
            //create connector
            $connector = Connector::create([
                'name' => $request->name,
                // 'image' => $filename,
                'code' => $request->code,
                'series_id' => $request->series_id
            ]);

            \Session::flash('message','A connector is created successfully');
            return redirect()->route('connector.index')->with('message_type','success');
        }catch(\Exception $err){
            \Session::flash('message','Failed to add connector detail');
            return redirect()->back()->with('message_type','danger');
        }
    }

    public function destroy($id){
        Connector::find($id)->delete();
        \Session::flash('message','A record is deleted successfully');
        return redirect()->route('connector.index')->with('message_type','success');
    }
    public function show($id){
        $connector = Connector::find($id);
        return view('connector.show',compact('connector'));
    }
    public function edit($id,Request $request){
        $cables = CableType::all();
        $series = Series::all();
        $connector = Connector::find($id);
        return view('connector.create',compact('connector'))->with(['cables' => $cables , 'series' => $series ]);
    }
    public function update(Request $request){
        $data = [];
        // if($request->file('image')){
        //     $file = $request->file('image');
        //     $filename = time() . '_' . $file->getClientOriginalName(); // filename
        //     $destinationPath = public_path('images/connectors');
        //     $file->move($destinationPath, $filename);
        //     $data['image'] = $filename;
        // }

        $connector = Connector::find($request->id);
        $data['name'] = $request->name;
        $data['code'] = $request->code;
        $data['series_id'] = $request->series_id;
        $connector->update($data); // update the connector detail

        \Session::flash('message','A connector cable is updated successfully');
        return redirect()->route('connector.index')->with('message_type','success');
    }

    public function connector_cable_index(Request $request,$id){
        $connector = Connector::find($id);
        return view('connector.connector_cable')->with(['connector'=>$connector]);
    }
    public function connector_cable_create(Request $request,$id){
        $connector = Connector::find($id);
        $cable_types = CableType::all();
        $connector_cables = $connector->cableTypes->pluck('id')->toArray();
        return view('connector.connector_cable_create')->with(['cable_types'=>$cable_types,'connector'=>$connector,'connector_cables'=>$connector_cables]);
    }
    public function connector_cable_store(Request $request){

        $connector = Connector::Find($request->connector_id);

        //check if record already exist
        $connector_cable = DB::table('connector_cableType')->where('connector_id',$request->connector_id)->where('cable_type_id',$request->cable_id)->get()->toArray();
        if(count($connector_cable)>0){
            \Session::flash('message','Cable is already linked with this connector');
            return redirect()->route('connector_cable.create',['id'=>$connector->id])->with('message_type','danger');
        }

        //upload connector image
        $file = $request->file('connector_part_image');
        $filename = time() . '_' . $file->getClientOriginalName(); // filename
        $destinationPath = public_path('images/connectors');
        $file->move($destinationPath, $filename);

        $connector->cableTypes()->attach($request->cable_id,[
            'part' => $request->part,
            'on_hand' => $request->on_hand,
            'cable_size' => $request->cable_size,
            'price' => $request->price,
            'uph' => $request->uph,
            'connector_part_image' => $filename
        ]);
        \Session::flash('message','A cable is successfully linked with connector');
        return redirect()->route('connector_cable.index',['id'=>$connector->id])->with('message_type','success');
    }
    public function connector_cable_destroy(Request $request,$connector_id,$cable_id){
        $connector = Connector::find($connector_id);
        $drop_connector_cable = $connector->cableTypes()->detach($cable_id);
        \Session::flash('message','A cable is successfully detach from connector');
        return redirect()->back()->with('message_type','success');
    }
    public function connector_cable_edit(Request $request,$id,$cable_id){
        $connector = Connector::find($id);
        $cable_type = $connector->cableTypes->where('id',$cable_id)->first();
        $cable_types = CableType::all();

        $connector_cables = $connector->cableTypes->pluck('id')->toArray();
        $valueToRemove = $cable_id;
        $key = array_search($valueToRemove, $connector_cables);
        if ($key !== false) {
            unset($connector_cables[$key]);
        }
        // Optional: reindex array if needed
        $connector_cables = array_values($connector_cables);
        
        return view('connector.connector_cable_create')->with(['cable_types'=>$cable_types,'connector'=>$connector,'cable_type'=>$cable_type,'connector_cables'=>$connector_cables]);
    }
    public function connector_cable_update(Request $request){
        $connector_cable_id = $request->connector_cable_id;  //refrence table primary key

        $connector_cable = DB::table('connector_cableType')->where('connector_id',$request->connector_id)->where('cable_type_id',$request->cable_id)->first();
        $message_type ='';
        $data = [
                'part' => $request->part,
                'on_hand' => $request->on_hand,
                'cable_size' => $request->cable_size,
                'price' => $request->price,
                'uph' => $request->uph,
                'cable_type_id' => $request->cable_id
                ];

        if($request->file('connector_part_image')){
            $file = $request->file('connector_part_image');
            $filename = time() . '_' . $file->getClientOriginalName(); // filename
            $destinationPath = public_path('images/connectors');
            $file->move($destinationPath, $filename);
            $data['connector_part_image'] = $filename;
        }
        
        if(!isset($connector_cable) || $connector_cable->id == $connector_cable_id){
            $update = DB::table('connector_cableType')->where('id',$connector_cable_id)->update($data);
            $message_type ='success';
            \Session::flash('message','A Connector Cable is updated successfully');
            return redirect()->route('connector_cable.index',['id' => $request->connector_id])->with('message_type',$message_type);
        }
        else{
            \Session::flash('message','Cable is already linked with this Connector');
            $message_type ='danger';
            return redirect()->back()->with('message_type',$message_type);
        }
    }
}