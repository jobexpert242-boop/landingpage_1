<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Slider;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    public function home()
    {
        $product = Product::first();
        return Inertia::render('Home', [
            'product' => $product,
            'sliders' => Slider::latest()->get()
        ]);
    }
}
