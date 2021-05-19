<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;
use function PHPUnit\Framework\isEmpty;

class HomePageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }


    public function mission_vision()
    {
        return view('admin.pages.home.mission_vision');
    }

    public function mission_vision_update(Request $request)
    {
        $data=$this->validate($request, [
            'mvs_header_title'=>'nullable|string',
            'mvs_header_short_description'=>'nullable|string',
            'mission_title'=>'nullable|string',
            'mission_icon'=>'nullable|string',
            'mission_short_description'=>'nullable|string',
            'mission_description'=>'nullable|string',
            'vision_title'=>'nullable|string',
            'vision_icon'=>'nullable|string',
            'vision_short_description'=>'nullable|string',
            'vision_description'=>'nullable|string',
            'principle_title'=>'nullable|string',
            'principle_icon'=>'nullable|string',
            'principle_short_description'=>'nullable|string',
            'principle_description'=>'nullable|string',
        ]);

        foreach ($data as $key => $value) {
            update_static_option($key, $value);
        }

        return redirect()->route('admin.homepage.mission');
    }

    public function about_history()
    {
        return view('admin.pages.home.about_history')->with([
            'header'=>json_decode(get_static_option('about_page_header_info')),
            'footer'=>json_decode(get_static_option('about_page_footer_info'))
        ]);
    }

    public function about_history_update(Request $request)
    {
        $data=$this->validate($request, [
            'about_page_header_section'=>'nullable|string',
            'about_page_footer_section'=>'nullable|string',
            'about_page_client_section'=>'nullable|string',
            'about_page_team_section'=>'nullable|string',
            'about_page_ads_section'=>'nullable|string',

            'about_page_main_section'=>'nullable|string',
            'about_page_advantages_section'=>'nullable|string',
            'about_page_key_feature_section'=>'nullable|string',
            'about_page_banner_section'=>'nullable|string',
            'about_page_office_section'=>'nullable|string',
            'about_page_main_section_title'=>'nullable|string',
            'about_page_main_section_subtitle'=>'nullable|string',
            'about_page_main_section_image'=>'nullable|string',
            'about_page_main_section_image1'=>'nullable|string',
            'about_page_main_description'=>'nullable|string',
            'about_page_advantages_title'=>'nullable|string',
            'advantage_list'=>'nullable',
            'about_page_office_title'=>'nullable|string',
            'about_page_office_short_description'=>'nullable|string',
            'about_page_office_section_image'=>'nullable|string',
            'about_page_office_section_image1'=>'nullable|string',
            'amenities_list'=>'nullable',
        ]);

        update_static_option('about_page_header_info', json_encode ([
            'title'=>$request['aboutpage_header_title'],
            'subtitle'=>$request['aboutpage_header_subtitle'],
            'image'=>$request['aboutpage_header_image'],
            'description'=>$request['aboutpage_header_description'],
        ]));

        update_static_option('about_page_footer_info', json_encode ([
            'image'=>$request['aboutpage_footer_image'],
            'description'=>$request['aboutpage_footer_description'],
        ]));

/*
        $data['about_page_advantage_list']=json_encode ($data['advantage_list']);
        unset($data['advantage_list']);

        $data['about_page_amenities_list']=json_encode ($data['amenities_list']);
        unset($data['amenities_list']);*/


       /* if(isset($data['about_page_office_section_image1'])){
            $data['about_page_office_section_image']=$data['about_page_office_section_image'].','.$data['about_page_office_section_image1'];
            unset($data['about_page_office_section_image1']);
        }*/

/*
        if(isset($data['about_page_main_section_image1'])){
            $data['about_page_main_section_image']=$data['about_page_main_section_image'].','.$data['about_page_main_section_image1'];
            unset($data['about_page_main_section_image1']);
        }*/

        /*if (get_static_option('about_page_main_section')=='on'&& !isset($data['about_page_main_section'])){
            $data['about_page_main_section']=null;
        }*/

        if (get_static_option('about_page_header_section')=='on'&& !isset($data['about_page_header_section'])){
            $data['about_page_header_section']=null;
        }
        if (get_static_option('about_page_footer_section')=='on'&& !isset($data['about_page_footer_section'])){
            $data['about_page_footer_section']=null;
        }
        if (get_static_option('about_page_team_section')=='on'&& !isset($data['about_page_team_section'])){
            $data['about_page_team_section']=null;
        }
        if (get_static_option('about_page_client_section')=='on'&& !isset($data['about_page_client_section'])){
            $data['about_page_client_section']=null;
        }
        if (get_static_option('about_page_ads_section')=='on'&& !isset($data['about_page_ads_section'])){
            $data['about_page_ads_section']=null;
        }

        if (get_static_option('about_page_advantages_section')=='on'&& !isset($data['about_page_advantages_section'])){
            $data['about_page_advantages_section']=null;
        }
        if (get_static_option('about_page_key_feature_section')=='on'&& !isset($data['about_page_key_feature_section'])){
            $data['about_page_key_feature_section']=null;
        }

        if (get_static_option('about_page_banner_section')=='on'&& !isset($data['about_page_banner_section'])){
            $data['about_page_banner_section']=null;
        }
        if (get_static_option('about_page_office_section')=='on'&& !isset($data['about_page_office_section'])){
            $data['about_page_office_section']=null;
        }
        foreach ($data as $key => $value) {
            update_static_option($key, $value);
        }

        return redirect()->route('admin.homepage.about');
    }
    public function home_setting()
    {

        return view('admin.pages.home.homepage_setting')->with([
            'header_data'=>json_decode(get_static_option('homepage_header_setting_data')),
            'creative_data'=>json_decode(get_static_option('homepage_creative_setting_data')),
            'services_data'=>json_decode(get_static_option('homepage_services_setting_data')),
            'testimonial_data'=>json_decode(get_static_option('homepage_testimonial_setting_data')),
            'counter_data'=>json_decode(get_static_option('homepage_counter_setting_data')),
            'client_data'=>json_decode(get_static_option('homepage_client_setting_data')),
        ]);
    }


    public function home_setting_update(Request $request)
    {

        /*$data=$this->validate($request, [
            'home_creative_section'=>'nullable|string',
            'home_services_section'=>'nullable|string',
            'home_data_security_section'=>'nullable|string',
            'home_testimonial_section'=>'nullable|string',
            'home_counter_section'=>'nullable|string',
            'home_mission_vision_section'=>'nullable|string',

            'home_additional_services_title'=>'nullable|string',
            'home_additional_services_image'=>'nullable|string',
            'home_single_services_title'=>'nullable|string',
            'home_appointments_services_title'=>'nullable|string',
            'home_appointments_services_subtitle'=>'nullable|string',
            'home_appointments_services_image'=>'nullable|string',
            'home_faq_section_title'=>'nullable|string',
            'home_faq_section_subtitle'=>'nullable|string',
            'home_faq_section_image'=>'nullable|string',
            'home_call_us_section_title'=>'nullable|string',
            'home_call_us_section_subtitle'=>'nullable|string',
            'home_call_us_section_short_note'=>'nullable|string',
            'home_call_us_section_image'=>'nullable|string',
        ]);*/

        /*Header section*/
        if(isset($request['image1']) && $request['image1']!=''){
            $request['image']=$request['image'].','.$request['image1'];
        }
        $header_image=$request['image'];

        $homepage_header_setting_data=array(
            'title'=>$request['home_header_title'],
            'subtitle'=>$request['subtitle'],
            'image'=>$header_image,
            'description'=>$request['header_short_description']);
        update_static_option('homepage_header_setting_data',json_encode($homepage_header_setting_data));

       /* creative section*/
        if (get_static_option('home_creative_section')=='on'&& !isset($data['home_creative_section'])){
            $data['home_creative_section']=null;
        }
        if(isset($request['creative_image1'])&&$request['creative_image1']!=''){
            $request['creative_image']=$request['creative_image'].','.$request['creative_image1'];
        }
        $homepage_creative_setting_data=array(
            'title'=>$request['home_creative_title'],
            'main_image'=>$request['creative_main_image'],
            'sub_image'=>$request['creative_image'],
            'description'=>$request['creative_short_description'],
            'btn'=>$request['home_creative_btn_title'],
            'link'=>$request['home_creative_btn_link']
        );
        update_static_option('homepage_creative_setting_data',json_encode($homepage_creative_setting_data));

        /* Services section*/
        /*if (get_static_option('home_services_section')=='on'&& !isset($data['home_services_section'])){
            $data['home_services_section']=null;
        }
        $data['home_services_section']=$request['home_services_show_number'];
        */
        $homepage_services_setting_data=array(
            'title'=>$request['home_services_title'],
            'subtitle'=>$request['home_services_subtitle'],
            'description'=>$request['services_short_description'],
            'btn'=>$request['home_services_btn_title'],
            'link'=>$request['home_services_btn_link']
        );
        update_static_option('homepage_services_setting_data',json_encode($homepage_services_setting_data));

        /*Testimonial Section*/
        /*$data['home_services_section']=$request['home_services_show_number'];*/

        $homepage_testimonial_setting_data=array(
            'title'=>$request['home_testimonial_title'],
            'subtitle'=>$request['home_testimonial_subtitle'],
        );
        update_static_option('homepage_testimonial_setting_data',json_encode($homepage_testimonial_setting_data));

        /*Client Section */
        if (get_static_option('home_client_title')=='on'&& !isset($data['home_client_title'])){
            $data['home_client_title']=null;
        }
        if(isset($request['client_image1']) && $request['client_image1']!=''){
            $request['client_image']=$request['client_image'].','.$request['client_image1'];
        }
        $homepage_client_setting_data=array(
            'title'=>$request['home_client_title'],
            'image'=>$request['client_image'],
        );
        update_static_option('homepage_client_setting_data',json_encode($homepage_client_setting_data));

        /*Counter Section*/
        /*$data['home_services_section']=$request['home_services_show_number'];*/

        update_static_option('homepage_counter_setting_data',json_encode($request['counter']));

/*


        if (get_static_option('home_creative_section')=='on'&& !isset($data['home_creative_section'])){
            $data['home_creative_section']=null;
        }

        if (get_static_option('home_data_security_section')=='on'&& !isset($data['home_data_security_section'])){
            $data['home_data_security_section']=null;
        }
        if (get_static_option('home_testimonial_section')=='on'&& !isset($data['home_testimonial_section'])){
            $data['home_testimonial_section']=null;
        }

        if (get_static_option('home_counter_section')=='on'&& !isset($data['home_counter_section'])){
            $data['home_counter_section']=null;
        }

        if (get_static_option('home_mission_vision_section')=='on'&& !isset($data['home_mission_vision_section'])){
            $data['home_mission_vision_section']=null;
        }


        foreach ($data as $key => $value) {
            update_static_option($key, $value);
        }*/

        return redirect()->route('admin.homepage.setting');
    }



    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
