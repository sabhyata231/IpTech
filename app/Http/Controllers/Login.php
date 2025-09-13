<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Auth;          
use Illuminate\Support\Facades\Session;

class Login extends Controller
{
    public function index(Request $req){
        return view('LoginIndex');
    }

    public function loginpost(Request $req){
        $user = Auth::where('email',$req->email)->where('password',$req->password)->first();
        if(!empty($user)){
            $users = Auth::all();
           
            return redirect()->route('maindashboard');
        }else{
           //after login failed task
            return redirect()->back()->with(["message"=>"No user data found..!"]);
        }
    }

}
