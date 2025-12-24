<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::whereNull('parent_id')->with('children')->get();
        $featuredProducts = Product::where('status', 'active')->latest()->take(8)->get();
        
        return view('home', compact('categories', 'featuredProducts'));
    }
}
