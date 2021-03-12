<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\BlogCategory;
use Illuminate\Http\Request;

class BlogCategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $all_category = BlogCategory::all();
        return view('admin.blog.category.index')->with(['all_category' => $all_category]);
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
        $data=$this->validate($request, [
            'name' => 'required|string|max:191',
            'status' => 'nullable|string|max:191',
            'image' => 'nullable|string',
        ]);
        $data['slug']= \Str::slug($data['name']);
        if (!isset($data['status'])) {
            $data['status']='off';
        }

        if (BlogCategory::create($data)) {
            return redirect()->route('admin.blog.category.index');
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
            'status' => 'nullable|string|max:191',
            'image' => 'nullable|string',
        ]);
        $data['slug']= \Str::slug($data['name']);
        if (!isset($data['status'])) {
            $data['status']='off';
        }
        BlogCategory::find($data['id'])->update($data);
        return redirect()->route('admin.blog.category.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //$BlogCategory->delete();
        if (Blog::where('blog_categories_id',$id)->exists()) {
            return redirect()->back();
        }
        BlogCategory::find($id)->delete();
        return redirect()->route('admin.blog.category.index');
    }
}
