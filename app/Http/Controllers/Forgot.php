<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Forgot extends Controller
{
    //
    public function index(Request $req){
        return view('ForgotIndex');
    }
}
