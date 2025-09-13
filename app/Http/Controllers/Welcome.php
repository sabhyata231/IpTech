<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Welcome extends Controller
{
    //
    public function index(Request $req){
        return view('WelcomeIndex');
    }
}
