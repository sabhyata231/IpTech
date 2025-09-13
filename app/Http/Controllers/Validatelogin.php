<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Validatelogin extends Controller
{
    //
    public function index(Request $req){
        return view('ValidateloginIndex');
    }
}
