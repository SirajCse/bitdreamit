<?php

namespace App\Http\Controllers;

use App\Models\AppLicence;
use App\Models\Team;
use Illuminate\Http\Request;

class AppLicenceController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        return view('admin.app-licence.index')
            ->with(['all_licence' => AppLicence::all()]);
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        return view('admin.app-licence.create');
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
        if (AppLicence::create($data)) {
            return redirect()->route('admin.app.licence.index');
        }
    }
    /**
     * Clone the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        return view('admin.app-licence.clone')
            ->with(['team' => AppLicence::findOrFail($id)
            ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        return view('admin.app-licence.edit')
            ->with([
                'team' => AppLicence::findOrFail($id)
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

        $data=$request->all();
		
		if ($id==1) {
            cache()->flush('AppLicence-default');
        }else{
            cache()->flush('AppLicence-'.$data['licence']);
        }
        if (AppLicence::find($id)->update($data)) {
            return redirect()->route('admin.app.licence.index');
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
        AppLicence::find($id)->delete();
        return redirect()->route('admin.app.licence.index');
    }
}
