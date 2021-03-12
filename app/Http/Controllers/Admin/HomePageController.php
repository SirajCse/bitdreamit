<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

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
        return view('admin.pages.home.about_history');
    }

    public function about_history_update(Request $request)
    {

        $data=$this->validate($request, [
            'homepage_about_title'=>'nullable|string',
            'homepage_about_sub_title'=>'nullable|string',
            'homepage_about_link'=>'nullable|string',
            'homepage_about_video_url'=>'nullable|string',
            'homepage_about_description'=>'nullable|string',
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


        $data['about_page_advantage_list']=json_encode ($data['advantage_list']);
        unset($data['advantage_list']);

        $data['about_page_amenities_list']=json_encode ($data['amenities_list']);
        unset($data['amenities_list']);


       /* if(isset($data['about_page_office_section_image1'])){
            $data['about_page_office_section_image']=$data['about_page_office_section_image'].','.$data['about_page_office_section_image1'];
            unset($data['about_page_office_section_image1']);
        }*/


        if(isset($data['about_page_main_section_image1'])){
            $data['about_page_main_section_image']=$data['about_page_main_section_image'].','.$data['about_page_main_section_image1'];
            unset($data['about_page_main_section_image1']);
        }


        if (get_static_option('about_page_main_section')=='on'&& !isset($data['about_page_main_section'])){
            $data['about_page_main_section']=null;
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
        return view('admin.pages.home.homepage_setting');
    }


    public function home_setting_update(Request $request)
    {

        $data=$this->validate($request, [
            'home_key_features_section'=>'nullable|string',
            'home_welcome_section'=>'nullable|string',
            'home_departments_section'=>'nullable|string',
            'home_mission_vision_section'=>'nullable|string',
            'home_single_services_section'=>'nullable|string',
            'home_services_section'=>'nullable|string',
            'home_faq_section'=>'nullable|string',
            'home_blog_section'=>'nullable|string',
            'home_appointments_section'=>'nullable|string',
            'home_exceptional_service_section'=>'nullable|string',
            'home_testimonials_section'=>'nullable|string',
            'home_call_us_section'=>'nullable|string',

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
        ]);


        if (get_static_option('home_faq_section')=='on'&& !isset($data['home_faq_section'])){
            $data['home_faq_section']=null;
        }

        if (get_static_option('home_welcome_section')=='on'&& !isset($data['home_welcome_section'])){
            $data['home_welcome_section']=null;
        }
        if (get_static_option('home_departments_section')=='on'&& !isset($data['home_departments_section'])){
            $data['home_departments_section']=null;
        }

        if (get_static_option('home_mission_vision_section')=='on'&& !isset($data['home_mission_vision_section'])){
            $data['home_mission_vision_section']=null;
        }

        if (get_static_option('home_single_services_section')=='on'&& !isset($data['home_single_services_section'])){
            $data['home_single_services_section']=null;
        }
        if (get_static_option('home_services_section')=='on'&& !isset($data['home_services_section'])){
            $data['home_services_section']=null;
        }

        if (get_static_option('home_faq_section')=='on'&& !isset($data['home_faq_section'])){
            $data['home_faq_section']=null;
        }

        if (get_static_option('home_blog_section')=='on'&& !isset($data['home_blog_section'])){
            $data['home_blog_section']=null;
        }

        if (get_static_option('home_appointments_section')=='on'&& !isset($data['home_appointments_section'])){
            $data['home_appointments_section']=null;
        }

        if (get_static_option('home_exceptional_service_section')=='on'&& !isset($data['home_exceptional_service_section'])){
            $data['home_exceptional_service_section']=null;
        }
        if (get_static_option('home_testimonials_section')=='on'&& !isset($data['home_testimonials_section'])){
            $data['home_testimonials_section']=null;
        }


        if (get_static_option('home_call_us_section')=='on'&& !isset($data['home_call_us_section'])){
            $data['home_call_us_section']=null;
        }


        foreach ($data as $key => $value) {
            update_static_option($key, $value);
        }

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
