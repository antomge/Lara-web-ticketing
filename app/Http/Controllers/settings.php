<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class settings extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('settings', compact('user'));
    }
}
