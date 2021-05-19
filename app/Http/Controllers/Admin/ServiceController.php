<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ServiceCategory;
use App\Models\Services;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $all_services = Services::all();
        /*$service_category = ServiceCategory::where(['status' => 'publish'])->get();*/
        return view('admin.services.index')
            ->with(['all_services' => $all_services/*, 'service_category' => $service_category*/]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //$service_category = ServiceCategory::where('status','on')->pluck('name','id')->all();
        return view('admin.services.create')/*->with(['service_category' => $service_category])*/;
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
            'title' => 'required|unique:services|string|max:191',
            'subtitle' => 'nullable|string|max:191',
            'slug' => 'nullable|string|max:191',
            'image' => 'nullable|string|max:191',
            'icon' => 'nullable|string|max:191',
            'benefits' => 'nullable|array',
            'faqs' => 'nullable|array',
            /*'order' => 'nullable|numeric',*/
            'status' => 'nullable|string|max:191',
            'feature' => 'nullable|string|max:191',
            'excerpt' => 'required|string',
            'description' => 'required|string',
            'meta_tags' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        $data['benefits']=json_encode($request['benefits']);
        $data['faqs']=json_encode($request['faqs']);

        $data['slug']=\Str::slug($data['title']);

        Services::create($data);
        return redirect()->route('admin.service.index');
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
    public function edit(Services $service)
    {
        return view('admin.services.edit')->with(['service' => $service]);
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, Services $service)
    {

        $data=$this->validate($request, [
            'title' => 'required|string|max:191|unique:services,title,'.$service->id,
            'subtitle' => 'nullable|string|max:191',
            'slug' => 'nullable|string|max:191',
            'image' => 'nullable|string|max:191',
            'icon' => 'nullable|string|max:191',
            'benefits' => 'nullable|array',
            'faqs' => 'nullable|array',
            /*'order' => 'nullable|numeric',*/
            'status' => 'nullable|string|max:191',
            'feature' => 'nullable|string|max:191',
            'excerpt' => 'required|string',
            'description' => 'required|string',
            'meta_tags' => 'nullable|string',
            'meta_description' => 'nullable|string',
        ]);

        $data['benefits']=json_encode($request['benefits']);
        $data['faqs']=json_encode($request['faqs']);
        $data['slug']=\Str::slug($data['title']);
        Services::where('id',$service->id)->update($data);
        return redirect()->route('admin.service.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy(Services $service)
    {
        $service->delete();
        return redirect()->route('admin.service.index');
    }
}
