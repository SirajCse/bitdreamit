<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class UserRoleManageController extends Controller
{
    public function index(){

        return view('admin.users.all-user');
    }

    public function all_user(){
       $all_user = User::with('roles')->get();
        return view('admin.users.all-user')
            ->with(['all_user'=>$all_user]);
    }
    public function two_factor_auth(){
        return view('admin.users.two-factor-setting');
    }

    public function new_user(){
        $all_admin_role = Role::pluck('name')->all();
        return view('admin.users.add-new-user')
            ->with(['all_admin_role'=>$all_admin_role]);
    }
    public function new_user_add(Request $request){

        $data=$this->validate($request,[
            'username' => 'required|alpha_dash|string|max:191',
            'name' => 'required|string|max:191',
            'email' => 'required|email|max:191',
            'profile_image' => 'nullable|string|max:191',
            'phone' => 'required|digits:11',
            'role' => 'required',
            'status' => 'required'
        ]);

        $data['password']=bcrypt('password');

        //$user = User::create($data['name']]);

        if($user = User::create($data)){
            $user->syncRoles($data['role']);
        }
        return redirect()->route('admin.all.user');
    }

    public function edit_user($id){
        $user_details = User::with('roles')->where('id',$id)->first();
        $all_admin_role = Role::pluck('name')->all();
        return view('admin.users.edit-user')->with(['all_admin_role' => $all_admin_role,'user_details' => $user_details]);
    }


    public function user_update(Request $request){
        //dd($request);
        $data=$this->validate($request,[
            'username' => 'required|alpha_dash|string|max:191',
            'name' => 'required|string|max:191',
            'profile_image' => 'nullable|string|max:191',
            'email' => 'required|email|max:191',
            'phone' => 'required|digits:11',
            'role' => 'required',
            'status' => 'required'
        ]);


        if(User::find($request->id)->update($data)){
            $user=User::where('id',$request->id)->first();
            $user->syncRoles($data['role']);
        }

        return redirect()->route('admin.all.user');
    }

    public function user_profile($username){
        $user_details = User::with('roles')->where('username',$username)->firstOrFail();
        return view('admin.users.profile-user')->with(['user_details' => $user_details]);
    }


    public function user_profile_update(Request $request){
        //dd($request);
        $data=$this->validate($request,[
            'username' => 'required|alpha_dash|string|max:191',
            'name' => 'required|string|max:191',
            'profile_image' => 'nullable|string|max:191',
            'email' => 'required|email|max:191',
            'phone' => 'required|digits:11',
        ]);


        if(User::find($request->id)->update($data)){
            $user=User::where('id',$request->id)->first();
            $user->syncRoles($data['role']);
        }

        return redirect()->back();
    }

    public function new_user_delete(Request $request,$id){
        /*$blog_post = Blog::where('user_id',$id)->first();
        if (!empty($blog_post)){
            return redirect()->back()->with(['msg' => __('You can not delete this user, because this user already acclimate with a blog post'),'type' =>'danger' ]);
        }*/
        User::find($id)->delete();
        return redirect()->route('admin.all.user');
    }

    public function user_password_change(Request $request){
        $this->validate($request, [
            'password' => 'required|string|min:8|confirmed',
            'previous' => 'required|string|min:8'
        ]);
        if (Hash::check($request->previous, auth()->user()->password)) {
            $user = User::findOrFail($request->id);
            $user->password = Hash::make($request->password);
            $user->save();
            return redirect()->back();
        }

    }

    public function all_user_role(){
        $all_role = Role::with('permissions')->get();
        return view('admin.role.all-role')->with(['all_role' => $all_role]);
    }

    public function add_new_role(Request $request){
        $all_permission = Permission::select('id','name')->get();
        return view('admin.role.add-role-permission')
            ->with(['all_permission'=>$all_permission]);
    }

    public function add_new_role_permission(Request $request){

        $data=$this->validate($request,[
            'name' => 'required|string:max:191',
            'permissions' => 'required',
        ]);

        $permission=array();
        $i=0;

        foreach($data['permissions'] as $key=>$value){
            $permission[$i++]=$key;
        }
        $role = Role::create(['name' => strtoupper($data['name'])]);
        $role->syncPermissions($permission);

        return redirect()->route('admin.all.user.role');
    }

    public function edit_new_role(Request $request,$id){
        //dd($request);
        $all_permission = Permission::select('id','name')->get();
        $role=Role::where('id',$id)->first();
        return view('admin.role.edit-role-permission')
            ->with(['all_permission'=>$all_permission,'role'=>$role]);
    }

    public function udpate_user_role(Request $request){
        $data=$this->validate($request,[
            'id' => 'required|string:max:191',
            'name' => 'required|string:max:191',
            'permissions' => 'required',
        ]);

        $permission=array();
        $i=0;
        foreach($data['permissions'] as $key=>$value){
            $permission[$i++]=$key;
        }

        $data['name']=strtoupper($data['name']);
        $role=Role::where('id',$data['id'])->first();
        if(Role::find($request->id)->update($data)){
            $role->syncPermissions($permission);
        }
        $role->syncPermissions($permission);

        return redirect()->route('admin.all.user.role');
    }
    public function delete_user_role(Request $request,$id){
        Role::find($request->id)->delete();
        return redirect()->route('admin.all.user.role');
    }

    public function all_user_permission(){
        $all_permission = Permission::get();
        return view('admin.permission.all-permission')->with(['all_permission' => $all_permission]);
    }
    public function add_new_permission(Request $request){

        $data=$this->validate($request,[
            'name' => 'required|string:max:191',
        ]);

        $data['name']=strtoupper($data['name']);

        if($request->id) {
            Permission::find($request->id)->update($data);
            $notification = array(
                'header' => 'Update Permission',
                'message' => 'Update Permission successful!',
                'alert-type' => 'success'
            );
        }
        else{
            Permission::create($data);
            $notification = array(
                'header' => 'Create Permission',
                'message' => 'Create Permission successful!',
                'alert-type' => 'success'
            );
        }

        return redirect()->route('admin.all.user.permission')->with($notification);
    }
    public function delete_permission(Request $request,$id){
        if(Permission::find($request->id)->delete()){
            $notification = array(
                'header' => 'Delete Permission',
                'message' => 'Delete Permission successful!',
                'alert-type' => 'warning'
            );
        }
        else{
            $notification = array(
                'header' => 'Delete Permission',
                'message' => 'Delete Permission unsuccessful!',
                'alert-type' => 'error'
            );
        }

        return redirect()->route('admin.all.user.permission')->with($notification);
    }
}
