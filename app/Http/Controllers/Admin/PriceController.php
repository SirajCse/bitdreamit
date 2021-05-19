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
        return view('admin.price.index')->with(['all_price_plan' => PricePlan::all()]);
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

        $result=array();
        $result['status']='off';
        $result['feature']='off';
        $data=$request->all();

        $result['service_title']=$data['service_title'];
        $result['status']=$data['status'];
        $result['feature']=$data['feature'];

        $result['price']=json_encode( ['basic_monthly'=>$data['basic_monthly'],'basic_yearly'=>$data['basic_yearly'],
                                     'premium_monthly'=>$data['premium_monthly'],'premium_yearly'=>$data['premium_yearly'],
                                    'business_monthly'=>$data['business_monthly'],'business_yearly'=>$data['business_yearly']]

        );
        $result['note']=json_encode( ['basic_note'=>$data['basic_note'],'premium_note'=>$data['premium_note'],'business_note'=>$data['business_note']]);
        $result['title']=json_encode( ['basic_title'=>$data['basic_title'],'premium_title'=>$data['premium_title'],'business_title'=>$data['business_title']]);
        $result['info']=json_encode($data['information']);

        PricePlan::create($result);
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
        $price_plan = PricePlan::findOrFail($id);
        return view('admin.price.edit')->with(['price_plan' => $price_plan,
            'title' => json_decode($price_plan->title),
            'price' => json_decode($price_plan->price),
            'note' => json_decode($price_plan->note),
            'info' => json_decode($price_plan->info)
        ]);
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
        $result=array();
        $result['status']='off';
        $result['feature']='off';
        $data=$request->all();

        $result['service_title']=$data['service_title'];
        $result['status']=$data['status'];
        $result['feature']=$data['feature'];

        $result['price']=json_encode( ['basic_monthly'=>$data['basic_monthly'],'basic_yearly'=>$data['basic_yearly'],
                'premium_monthly'=>$data['premium_monthly'],'premium_yearly'=>$data['premium_yearly'],
                'business_monthly'=>$data['business_monthly'],'business_yearly'=>$data['business_yearly']]

        );
        $result['note']=json_encode( ['basic_note'=>$data['basic_note'],'premium_note'=>$data['premium_note'],'business_note'=>$data['business_note']]);
        $result['title']=json_encode( ['basic_title'=>$data['basic_title'],'premium_title'=>$data['premium_title'],'business_title'=>$data['business_title']]);
        $result['info']=json_encode($data['information']);

        PricePlan::findOrfail($id)->update($result);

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
