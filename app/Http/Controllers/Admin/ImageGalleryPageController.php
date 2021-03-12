<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ImageGalleryCategoryRequest;
use App\Http\Requests\ImageGalleryRequest;
use App\Http\Requests\PriceCategoryRequest;
use App\Models\ImageGallery;
use App\Models\ImageGalleryCategory;
use Illuminate\Http\Request;
use Image;

class ImageGalleryPageController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $all_gallery_images = ImageGallery::with('category')->where(['status' => 'on'])->get();
        $all_categories = ImageGalleryCategory::where(['status' => 'on'])->pluck('title','id')->all();
        return view('admin.image.index')->with(['all_gallery_images' => $all_gallery_images,'all_categories' => $all_categories]);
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
    public function store(ImageGalleryRequest $request)
    {
        $data=$request->all();
        $data['image'];
        $images=explode(',', $data['image']);
        foreach ($images as $image){
            $data['image']=$image;
            ImageGallery::create($data);
        }
        return redirect()->route('admin.image.index');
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
    public function update(ImageGalleryRequest $request, $id)
    {
        $data=$request->all();

        if (!isset($data['status'])) {
            $data['status']='off';
        }
        ImageGallery::find($data['id'])->update($data);
        return redirect()->route('admin.image.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        ImageGallery::find($id)->delete();
        return redirect()->route('admin.image.index');
    }

    public function category()
    {
        $all_image_gallery_category = ImageGalleryCategory::all();
        /*dd($all_price_plan_category);*/
        return view('admin.image.category')->with(['all_image_gallery_category' => $all_image_gallery_category]);
    }

    public function category_store(ImageGalleryCategoryRequest $request)
    {
        $data=$request->all();
        if (!isset($data['status'])) {
            $data['status']='off';
        }
        if (ImageGalleryCategory::create($data)) {
            return redirect()->route('admin.image.gallery.category');
        }
    }
    public function category_update(ImageGalleryCategoryRequest $request)
    {
        $data=$request->all();

        if (!isset($data['status'])) {
            $data['status']='off';
        }
        if (ImageGalleryCategory::find($data['id'])->update($data)) {
            return redirect()->route('admin.image.gallery.category');
        }
    }
    //category_delete

    public function category_delete($id)
    {
        if (ImageGallery::where('cat_id',$id)->exists()) {
            return redirect()->back();
        }

        ImageGalleryCategory::find($id)->delete();
        return redirect()->route('admin.image.gallery.category');
    }

}
