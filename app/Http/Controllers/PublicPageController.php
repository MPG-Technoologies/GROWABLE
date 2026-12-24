<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PublicPageController extends Controller
{
    public function about(): View
    {
        return view('about');
    }

    public function services(): View
    {
        return view('services');
    }
}
