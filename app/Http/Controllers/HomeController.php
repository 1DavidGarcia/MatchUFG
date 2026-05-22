<?php

namespace App\Http\Controllers;

use App\Models\Banner;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $banners = Banner::where('is_active', true)
            ->orderBy('position')
            ->take(3)
            ->get();

        return view('home', compact('banners'));
    }
}
