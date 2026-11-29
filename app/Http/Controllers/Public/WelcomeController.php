<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;

class WelcomeController extends Controller
{
    public function __invoke()
    {
        return view('public.welcome');
    }
}
