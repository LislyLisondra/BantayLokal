<?php

namespace App\Http\Controllers;

use App\Models\Responder;

class ResponderController extends Controller
{
    public function index()
    {
        return view('responders.index', ['responders' => Responder::orderBy('id')->get()]);
    }
}