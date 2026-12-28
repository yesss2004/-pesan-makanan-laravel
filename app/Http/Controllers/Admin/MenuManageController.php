<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Menu;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MenuManageController extends Controller
{
    public function index()
    {
        $menus = Menu::with('category')->latest()->get();
        $categories = Category::orderBy('name')->get();
        $pendingCount = \App\Models\Order::where('status', 'pending')->count();
        return Inertia::render('Admin/Menus/Index', compact('menus', 'categories', 'pendingCount'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'name' => 'required|string|max:120',
            'description' => 'nullable|string|max:1000',
            'price' => 'required|integer|min:1000',
            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'is_available' => 'nullable|boolean',
        ], [
            'category_id.required' => 'Kategori wajib dipilih.',
            'category_id.exists' => 'Kategori tidak valid.',
            'name.required' => 'Nama menu wajib diisi.',
            'name.max' => 'Nama menu maksimal 120 karakter.',
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa angka.',
            'price.min' => 'Harga minimal Rp 1.000.',
            'image.image' => 'File harus berupa gambar.',
            'image.mimes' => 'Format gambar harus JPG, JPEG, PNG, atau WEBP.',
            'image.max' => 'Ukuran gambar maksimal 2MB.',
        ]);

        if ($request->hasFile('image')) {
            $filename = time() . '_' . preg_replace('/\s+/', '_', $request->file('image')->getClientOriginalName());
            $request->file('image')->move(public_path('images/menus'), $filename);
            $data['image'] = 'images/menus/' . $filename;
        }

        $data['is_available'] = $request->boolean('is_available');

        Menu::create($data);

        return back()->with('success', 'Menu berhasil ditambahkan.');
    }

    public function update(Request $request, Menu $menu)
    {
        $data = $request->validate([
            'price' => 'required|integer|min:1000',
            'is_available' => 'required|boolean',
        ], [
            'price.required' => 'Harga wajib diisi.',
            'price.integer' => 'Harga harus berupa angka.',
            'price.min' => 'Harga minimal Rp 1.000.',
            'is_available.required' => 'Status ketersediaan wajib dipilih.',
            'is_available.boolean' => 'Status ketersediaan tidak valid.',
        ]);

        $menu->update($data);

        return back()->with('success', "Menu \"{$menu->name}\" berhasil diperbarui.");
    }

    public function destroy(Menu $menu)
    {
        $name = $menu->name;

        if ($menu->image && !\Illuminate\Support\Str::startsWith($menu->image, ['http://', 'https://'])) {
            $oldPath = public_path(ltrim($menu->image, '/'));
            if (is_file($oldPath)) {
                @unlink($oldPath);
            }
        }

        $menu->delete();

        return back()->with('success', "Menu \"{$name}\" berhasil dihapus.");
    }
}
