<?php

namespace App\Http\Controllers;
use App\Models\Auth;
use Illuminate\Http\Request;

class Signup extends Controller
{
    //
    public function index(Request $req){
        return view('SignupIndex');
    }

    public function signuppost(Request $req){
       $user = new Auth();
       $user->name=$req->name;
       $user->email=$req->email;
       $user->password=$req->password;

       $user->save();
       return redirect()->back()->with(["message"=>"Data successfully inserted..!"]);
    }
}
