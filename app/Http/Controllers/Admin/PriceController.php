<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\PriceCategoryRequest;
use App\Http\Requests\PriceRequest;
use App\Models\PricePlan;
use App\Models\PricePlanCategory;
use Illuminate\Http\Request;

class PriceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        $all_price_plan = PricePlan::with('category')->get();
        $all_price_plan_category = PricePlanCategory::pluck('name','id')->all();
        return view('admin.price.index')->with(['all_price_plan' => $all_price_plan,'all_price_plan_category' => $all_price_plan_category]);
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
    public function store(PriceRequest $request)
    {
        $data=$request->all();
        PricePlan::create($data);
        return redirect()->route('admin.price.index');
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
    public function update(PriceRequest $request, $id)
    {
        $data=$request->all();

        if (!isset($data['status'])) {
            $data['status']='off';
        }
        if (!isset($data['feature'])) {
            $data['feature']='off';
        }

        PricePlan::find($data['id'])->update($data);
        return redirect()->route('admin.price.index');
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        PricePlan::find($id)->delete();
        return redirect()->route('admin.price.index');
    }

    public function category()
    {
        $all_price_plan_category = PricePlanCategory::all();
        /*dd($all_price_plan_category);*/
        return view('admin.price.category')->with(['all_price_plan_category' => $all_price_plan_category]);
    }

    public function category_store(PriceCategoryRequest $request)
    {
        $data=$request->all();
        if (!isset($data['status'])) {
            $data['status']='off';
        }
        if (PricePlanCategory::create($data)) {
            return redirect()->route('admin.price.category');
        }
    }
    public function category_update(Request $request)
    {

        $data=$request->all();
        /*dd($data);*/
        if (!isset($data['status'])) {
            $data['status']='off';
        }
        if (PricePlanCategory::find($data['id'])->update($data)) {
            return redirect()->route('admin.price.category');
        }
    }
    //category_delete

    public function category_delete($id)
    {
        if (PricePlan::where('categories_id',$id)->exists()) {
            return redirect()->back();
        }
        PricePlanCategory::find($id)->delete();
        return redirect()->route('admin.price.category');
    }

}
