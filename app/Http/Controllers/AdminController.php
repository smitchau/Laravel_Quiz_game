<?php

namespace App\Http\Controllers;

use App\Models\Admin;
use App\Models\category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class AdminController extends Controller
{
    function login(Request $request){

        $validations = $request->validate([
            'email' => 'required',
            'password' => 'required',
        ]);

        $admin = Admin::where([
            ['email', $request->email],
            ['password' ,$request->password]
            ])->first();

        if (!$admin) {
            $validations = $request->validate([
            'user' => 'required',
            ],['user.required'=>"User does not exist"]);
        }

        Session::put('admin',$admin);

        return redirect('dashboard');
    }

    function dashboard(){

        $admin = Session::get('admin');
        if ($admin) {
            return view('admin',['name'=>$admin->name]);
        }
        else{
            return redirect('admin-login');
        }
    }

    function categories(){
        $admin = Session::get('admin');
        if ($admin) {
            return view('cotegories',['name'=>$admin->name]);
        }
        else{
            return redirect('admin-login');
        }
    }

    function addcategoriey(Request $request){
        $admin = Session::get('admin');
        $category = category::create([
            'name' => $request-> category,
            'creator' => $admin->name,
            'created_at' => now(),
            'updated_at' => now()
        ]);
        // $categoriey = $request->input();

        return redirect('dashboard');
    }

    function logout(){
        Session::forget('admin');
        return redirect('admin-login');
    }

}
