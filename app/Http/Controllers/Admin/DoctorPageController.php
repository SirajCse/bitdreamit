<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ddoctor;
use App\Models\Degree;
use App\Models\Department;
use App\Models\ExpertiseArea;
use Illuminate\Http\Request;

class DoctorPageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $all_doctor = Ddoctor::with('department')->get();
        return view('admin.home.doctor.index')->with(['all_doctor' => $all_doctor]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $department = Department::where('status','on')->pluck('name','id')->all();
        $degrees = Degree::pluck('name')->all();
        $expertise = ExpertiseArea::pluck('name','id')->all();

        return view('admin.home.doctor.create')->with(['department' => $department,'degrees' => $degrees,'expertise' => $expertise]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        $data=$request->all();
        $social_data=array();
        $schedule_data=array();
        if (!is_null($data['social'])) {
            foreach ($data['social'] as $social)
                $social_data[$social['key']]=$social['value'];
        }
        if (!is_null($data['schedule'])) {
            foreach ($data['schedule'] as $schedule)
                $schedule_data[$schedule['key']]=$schedule['value'];
        }

        unset($data['social']);
        unset($data['schedule']);
        unset($data['submit']);
        /*unset($data['degree']);*/
        $data['degree']=json_encode($data['degree']);
        $data['social_media']=json_encode($social_data);
        $data['schedule']=json_encode($schedule_data);

        //$data['area_of_expertise'];


        /*
         * update
         * if(isset($data['image'])){
            $data['image']=$data['about_page_main_section_image'].','.$data['about_page_main_section_image1'];
            unset($data['about_page_main_section_image1']);
        }*/
        $data['slug'] = !empty($data['slug']) ? \Str::slug($data['slug']) : \Str::slug($data['name']);
        if (Ddoctor::create($data)) {
            return redirect()->route('admin.doctor_list.index');
        }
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

        $doctor = Ddoctor::findOrFail($id);
        $department = Department::where('status','on')->pluck('name','id')->all();
        $degrees = Degree::pluck('name')->all();
        $expertise = ExpertiseArea::pluck('name','id')->all();

        return view('admin.home.doctor.edit')->with(['doctor' => $doctor,'department' => $department,'degrees' => $degrees,'expertise' => $expertise]);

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

        //dd($request);
        $data=$request->all();
        $social_data=array();
        $schedule_data=array();
        if (!is_null($data['social'])) {
            foreach ($data['social'] as $social)
                $social_data[$social['key']]=$social['value'];
        }
        if (!is_null($data['schedule'])) {
            foreach ($data['schedule'] as $schedule)
                $schedule_data[$schedule['key']]=$schedule['value'];
        }

        unset($data['social']);
        unset($data['schedule']);
        unset($data['submit']);
        /*unset($data['degree']);*/
        $data['degree']=json_encode($data['degree']);
        $data['social_media']=json_encode($social_data);
        $data['schedule']=json_encode($schedule_data);

        if(isset($data['image1'])){
            $data['image']=$data['image'].','.$data['image1'];
        }
        unset($data['image1']);

        if (!isset($data['feature'])){
            $data['feature']='off';
        }

        //dd($data);

        /*
         * update
         * if(isset($data['image'])){
            $data['image']=$data['about_page_main_section_image'].','.$data['about_page_main_section_image1'];
            unset($data['about_page_main_section_image1']);
        }*/

       // dd($data);

        if (Ddoctor::find($id)->update($data)) {
            return redirect()->route('admin.doctor_list.index');
        }
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        Ddoctor::find($id)->delete();
        return redirect()->route('admin.doctor_list.index');
    }
}
