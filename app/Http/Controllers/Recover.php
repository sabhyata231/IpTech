<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class Recover extends Controller
{
    //
    public function index(Request $req){
        return view('RecoverIndex');
    }
}
