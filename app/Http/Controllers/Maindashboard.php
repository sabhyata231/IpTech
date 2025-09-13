<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Maindashboard extends Controller
{
    //
    public function index(Request $req){
        $user="hello users ";
        return view('MaindashboardIndex',compact('user'));
    }
}
