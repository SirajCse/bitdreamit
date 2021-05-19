<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\Request;

class TeamController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.team.index')
            ->with(['all_team' => Team::all()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.team.create');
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
        if (!is_null($data['social'])) {
            foreach ($data['social'] as $social)
                $social_data[$social['key']]=$social['value'];
        }
        unset($data['social']);
        unset($data['submit']);
        $data['social_media']=json_encode($social_data);
        $data['slug'] = \Str::slug($data['name']);
        if (Team::create($data)) {
            return redirect()->route('admin.team.index');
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
        return view('admin.team.edit')
            ->with([
                'team' => Team::findOrFail($id)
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

        //dd($request);
        $data=$request->all();
        $social_data=array();

        if (!is_null($data['social'])) {
            foreach ($data['social'] as $social)
                $social_data[$social['key']]=$social['value'];
        }
        unset($data['social']);
        unset($data['submit']);
        $data['social_media']=json_encode($social_data);

        if(isset($data['image1'])){
            $data['image']=$data['image'].','.$data['image1'];
        }
        unset($data['image1']);

        if (!isset($data['feature'])){
            $data['feature']='off';
        }

        if (Team::find($id)->update($data)) {
            return redirect()->route('admin.team.index');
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
        Team::find($id)->delete();
        return redirect()->route('admin.team.index');
    }
}
