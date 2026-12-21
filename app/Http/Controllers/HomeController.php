<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\CreatorProfile;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('sort_order')->get();
        $selectedCategory = $request->query('category');

        $query = CreatorProfile::query();

        if (!empty($selectedCategory)) {
            $category = Category::where('slug', $selectedCategory)
                ->orWhere('id', $selectedCategory)
                ->first();

            if ($category) {
                $query->where('category_id', $category->id);
            } else {
                $query->whereRaw('1 = 0');
            }
        }

        $creators = $query->latest()->get();

        // return view('home', compact('categories', 'creators', 'selectedCategory'));
        $view = auth()->check() ? 'home-auth' : 'home';
        return view($view, compact('categories', 'creators', 'selectedCategory'));

    }
}