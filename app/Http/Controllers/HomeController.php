<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $previewProducts = Product::where('status', 'active')
            ->latest()
            ->take(4)
            ->get();

        return view('welcome', compact('previewProducts'));
    }
}
