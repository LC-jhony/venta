<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

abstract class Controller
{
    public function index()
    {
        return view('columns.progress-bar-column');
    }
}
