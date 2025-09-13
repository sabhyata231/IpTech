<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Maindashboard extends Controller
{
    //
    public function index(Request $req){
        $user="Hello IP Tech  ";
        return view('MaindashboardIndex',compact('user'));
    }
}
