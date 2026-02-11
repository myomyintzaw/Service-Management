<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class DatabaseController extends Controller
{
    public function status(): View
    {
        return view('database.status');
    }
}
