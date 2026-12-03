<?php

namespace App\Http\Controllers\Home;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        return view('home.index');
    }

    public function terms(): View
    {
        return view('home.terms');
    }

    public function refundPolicy(): View
    {
        return view('home.refund-policy');
    }
}
