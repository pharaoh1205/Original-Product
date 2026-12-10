<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class AccountController extends Controller
{
    public function showaccount(): View
    {
        return view('account');
    }
}