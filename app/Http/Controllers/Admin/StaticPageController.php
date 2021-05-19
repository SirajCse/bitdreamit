<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

class StaticPageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.pages.staticpage.common')->with([
            'data_history'=>json_decode(get_static_option('history_page_setting_data')),
            'data_faqs'=>json_decode(get_static_option('faqs_page_setting_data'))
        ]);
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function history_update(Request $request)
    {

        update_static_option('history_page_setting_data',json_encode([
            'title'=>$request['title'],
            'description'=>$request['description'],
            'histories'=> $request['history']
        ]));

        return redirect()->route('admin.static.page');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function timeline_update(Request $request)
    {
        update_static_option('timeline_page_setting_data',json_encode([
            'title'=>$request['title'],
            'description'=>$request['description'],
            'timeline'=> $request['timeline']
        ]));
        return redirect()->route('admin.static.page');
    }

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function faqs_update(Request $request)
    {
        update_static_option('faqs_page_setting_data',json_encode([
            'title'=>$request['title'],
            'description'=>$request['description'],
            'faqs'=> $request['faqs']
        ]));

        return redirect()->route('admin.static.page');
    }

    public function price_plan_update(Request $request)
    {
        update_static_option('faqs_page_setting_data',json_encode([
            'title'=>$request['title'],
            'description'=>$request['description'],
            'faqs'=> $request['faqs']
        ]));

        return redirect()->route('admin.static.page');
    }

}
