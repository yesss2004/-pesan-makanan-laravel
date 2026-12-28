<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MenuController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $menus = Menu::with('category')
            ->where('is_available', true)
            ->when($request->category, fn($q, $slug) =>
                $q->whereHas('category', fn($c) => $c->where('slug', $slug))
            )
            ->when($request->search, fn($q, $term) =>
                $q->where('name', 'like', "%{$term}%")
            )
            ->latest()
            ->get();

        return Inertia::render('Customer/Home', [
            'categories' => $categories,
            'menus' => $menus,
        ]);
    }

    public function menu(Request $request)
    {
        $categories = Category::orderBy('name')->get();
        $menus = Menu::with('category')
            ->when($request->category, fn($q, $slug) =>
                $q->whereHas('category', fn($c) => $c->where('slug', $slug))
            )
            ->when($request->search, fn($q, $term) =>
                $q->where('name', 'like', "%{$term}%")
            )
            ->latest()
            ->get();

        return Inertia::render('Customer/Menu', [
            'categories' => $categories,
            'menus' => $menus,
            'filters' => [
                'category' => $request->category,
                'search' => $request->search,
            ],
        ]);
    }

    public function show(Menu $menu)
    {
        return Inertia::render('Customer/ProductDetail', [
            'menu' => $menu->load('category'),
        ]);
    }
}
