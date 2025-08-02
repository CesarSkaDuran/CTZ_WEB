<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class IndependienteController extends Controller
{
    public function Index(){
        return view('independiente-form');
    }
}
