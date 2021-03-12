<?php

namespace App\Http\Controllers\Admin;;

use App\Http\Controllers\Controller;
use App\Models\Ddoctor;
use App\Models\ExpertiseArea;
use Illuminate\Http\Request;

class ExpertiseAreaController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $all_expertise_area = ExpertiseArea::all();
        return view('admin.home.area.index')->with(['all_expertise_area' => $all_expertise_area]);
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
        $data=$request->all();
        if (!isset($data['status'])) {
            $data['status']='off';
        }
        $data['slug'] = !empty($data['slug']) ? \Str::slug($data['slug']) : \Str::slug($data['name']);

        if (ExpertiseArea::create($data)) {
            return redirect()->route('admin.expertise_area.index');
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
        $data=$request->all();
        if (!isset($data['status'])) {
            $data['status']='off';
        }
        $data['slug'] = !empty($data['slug']) ? \Str::slug($data['slug']) : \Str::slug($data['name']);
        //dd($data);
        if (ExpertiseArea::find($id)->update($data)) {
            return redirect()->route('admin.expertise_area.index');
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
        /*if (Ddoctor::where('area_of_expertise',$id)->exists()) {
            return redirect()->back();
        }*/
        ExpertiseArea::find($id)->delete();
        return redirect()->route('admin.expertise_area.index');
    }
}
