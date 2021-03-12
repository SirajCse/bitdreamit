<?php

namespace App\Http\Controllers\Admin;

use App\Models\Blog;
use App\Models\Donation;
use App\Models\Events;
use App\Http\Controllers\Controller;
use App\Models\Jobs;
use App\Models\Knowledgebase;
use App\Models\Menu;
use App\Models\Page;
use App\Models\Products;
use App\Models\Services;
use App\Models\Works;
use Illuminate\Http\Request;

class MenuController extends Controller
{

    public function index(){
        $all_menu = Menu::all();
        //dd($all_menu->toArray());
        return view('admin.pages.menu.index')->with([
            'all_menu' => $all_menu
        ]);
    }

    public function store(Request $request){
        $data=$this->validate($request,[
            'content' => 'nullable',
            'title' => 'required'
        ]);

        if(Menu::create($data)){
            $notification = array(
                'header' => 'Create Menu',
                'message' => 'Create Menu successful!',
                'alert-type' => 'success');
        }

        return redirect()->route('menu.index')
            ->with($notification);
    }
    public function edit($id){
        $page_post = Menu::findOrFail($id);
        $all_page = Page::where(['status'=>'publish'])->get();
        $all_services = Services::where(['status'=>'publish'])->get();
        $all_events = Events::where(['status'=>'publish'])->get();
        $all_works = Works::where(['status'=>'publish'])->get();
        $all_blogs = Blog::where(['status'=>'publish'])->get();
        /*dd($all_blogs);*/
        $all_jobs = Jobs::where(['status'=>'publish'])->get();
        $all_knowledgebase = Knowledgebase::where(['status'=>'publish'])->get();
        $all_products = Products::where(['status'=>'publish'])->get();
        $all_donations = Donation::where(['status'=>'publish'])->get();
        //dd($all_page);
        return view('admin.pages.menu.edit')->with([
            'page_post' => $page_post,
            'all_page' => $all_page,
            'all_services' => $all_services,
            'all_events' => $all_events,
            'all_works' => $all_works,
            'all_blogs' => $all_blogs,
            'all_jobs' => $all_jobs,
            'all_knowledgebase' => $all_knowledgebase,
            'all_products' => $all_products,
            'all_donations' => $all_donations,
        ]);
    }
    public function update(Request $request,Menu $menu){

        $data=$this->validate($request,[
            'content' => 'nullable',
            'title' => 'required',
        ]);
        if($menu->update($data)){
            $notification = array(
                'header' => 'Menu Update',
                'message' => 'Menu Update successful!',
                'alert-type' => 'success'
            );
        }else{
            $notification = array(
                'header' => 'Menu Update',
                'message' => 'Menu update unsuccessful!',
                'alert-type' => 'warning'
            );
        }

        return redirect()->back()->with($notification);
    }
    public function destroy(Request $request,Menu $menu){
        //Menu::find($id)->delete();
        if($menu->delete()){
            $notification = array(
                'header' => 'Menu delete',
                'message' => 'Menu delete successful!',
                'alert-type' => 'success'
            );
        }else{
            $notification = array(
                'header' => 'Menu delete',
                'message' => 'Menu delete unsuccessful!',
                'alert-type' => 'warning'
            );
        }
        return redirect()->back()->with($notification);
    }

    public function set_default(Request $request,$id){
        $menu = Menu::find($id);
        Menu::where(['status' => 'default'])->update(['status' => '']);
        if(Menu::find($id)->update(['status' => 'default'])){
            $notification = array(
                'header' => 'Set Menu Default',
                'message' => 'Set Menu Default successful!',
                'alert-type' => 'success'
            );
        }else{
            $notification = array(
                'header' => 'Set Menu Default',
                'message' => 'Set Menu Default unsuccessful!',
                'alert-type' => 'warning'
            );
        }
        /*$menu->status = 'default';
        $menu->save();*/
        return redirect()->back()->with($notification);
    }
/*mega_menu_markup*/
    public function mega_menu_markup(Request $request){
        //dd(render_mega_menu_item_select_markup($request->type,$request->menu_id));
        return render_mega_menu_item_select_markup($request->type,$request->menu_id);
    }
}
