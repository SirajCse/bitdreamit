<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use App\Models\Services;
use Illuminate\Http\Request;

class ServiceCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $all_category = ServiceCategory::all();
        return view('admin.services.category.index')->with(['all_category' => $all_category]);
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
        //dd($request);
        $data=$this->validate($request, [
            'name' => 'required|string|max:191',
            'image' => 'required|string|max:191',
            'status' => 'nullable|string|max:191',
            'feature' => 'nullable|string|max:191',
            'order' => 'nullable|numeric',
            'description' => 'nullable|string',
        ]);
        if (!isset($data['status'])) {
            $data['status']='off';
        }
        if (!isset($data['feature'])) {
            $data['feature']='off';
        }

        if (ServiceCategory::create($data)) {
            return redirect()->route('admin.service.category.index');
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
        $data=$this->validate($request, [
            'id' => 'required|numeric|max:191',
            'name' => 'required|string|max:191',
            'image' => 'required|string|max:191',
            'status' => 'nullable|string|max:191',
            'feature' => 'nullable|string|max:191',
            'order' => 'nullable|numeric',
            'description' => 'nullable|string',
        ]);

        if (!isset($data['status'])) {
            $data['status']='off';
        }
        if (!isset($data['feature'])) {
            $data['feature']='off';
        }

        ServiceCategory::find($data['id'])->update($data);
        return redirect()->route('admin.service.category.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

        if (Services::where('categories_id',$id)->exists()) {
            return redirect()->back();
        }
        ServiceCategory::find($id)->delete();

        return redirect()->route('admin.service.category.index');
    }
}
