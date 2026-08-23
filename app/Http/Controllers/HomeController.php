<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Medicine;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::orderBy('category_id')->get();
        $featured = Medicine::where('is_featured', 1)->orderBy('name')->limit(8)->get();

        return view('home', compact('categories', 'featured'));
    }
}
