<?php

namespace App\Http\Controllers\Admin;;

use App\Http\Controllers\Controller;
use App\Models\Degree;
use Illuminate\Http\Request;

class DegreeController extends Controller
{

    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $all_degree = Degree::all();
        return view('admin.home.degress.index')->with(['all_degree' => $all_degree]);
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

        $data['slug'] = !empty($data['slug']) ? \Str::slug($data['slug']) : \Str::slug($data['name']);
        if (Degree::create($data)) {
            return redirect()->route('admin.doctor_degree.index');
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
        $data['slug'] = !empty($data['slug']) ? \Str::slug($data['slug']) : \Str::slug($data['name']);
        if (Degree::find($id)->update($data)) {
            return redirect()->route('admin.doctor_degree.index');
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
        if (Ddoctor::where('categories_id',$id)->exists()) {
            return redirect()->back();
        }
        Department::find($id)->delete();

        return redirect()->route('admin.department.index');
    }
}
