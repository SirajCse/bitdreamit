<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KeyFeatures;
use Illuminate\Http\Request;

class KeyFeaturesController extends Controller
{

    public function index(){
        $all_key_features = KeyFeatures::all();
        return view('admin.pages.key-features')->with(['all_key_features' => $all_key_features]);
    }

    public function store(Request $request){

        dd($request);
        $this->validate($request,[
            'title' => 'required|string|max:191',
            'icon' => 'required|string|max:191',
            'description' => 'required|string|max:256',
        ]);

        KeyFeatures::create($request->all());

        return redirect()->back()->with(['msg' => __('New Key Feature Added...'),'type' => 'success']);
    }

    public function update(Request $request){
        $data=$this->validate($request,[
            'title' => 'required|string|max:191',
            'icon' => 'required|string|max:191',
            'description' => 'required|string|max:256',
        ]);
        if($request->id){
            KeyFeatures::find($request->id)->update($data);
        } else {
            KeyFeatures::create($data);
        }



        return redirect()->back()->with(['msg' => __('Key Feature Updated...'),'type' => 'success']);
    }

    public function delete($id){
        KeyFeatures::find($id)->delete();
        return redirect()->back()->with(['msg' => __('Delete Success...'),'type' => 'danger']);
    }

    public function update_section_settings(Request $request){


            $this->validate($request,[
                'home_key_feature_section_title' => 'nullable|string',
                'home_key_feature_section_description' => 'nullable|string',
            ]);

            $filed_one = 'home_key_feature_section_title';
            $filed_two = 'home_key_feature_section_description';
            update_static_option('home_key_feature_section_title',$request->$filed_one);
            update_static_option('home_key_feature_section_description', $request->$filed_two);

        return redirect()->back()->with(['msg' => __('Settings Updated...'),'type' => 'success']);
    }

    public function bulk_action(Request $request){
        $all = KeyFeatures::find($request->ids);
        foreach($all as $item){
            $item->delete();
        }
        return response()->json(['status' => 'ok']);
    }
}
