<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public static function withImages(array $cart): array
    {
        // Isi ulang foto dari database untuk item yang sudah ada di sesi sebelum foto disimpan di keranjang.
        $menuImages = Menu::whereIn('id', array_column($cart, 'menu_id'))->pluck('image', 'id');
        foreach ($cart as $key => $item) {
            if (empty($item['image']) && $menuImages->has($item['menu_id'])) {
                $cart[$key]['image'] = $menuImages[$item['menu_id']];
            }
        }
        return $cart;
    }

    public function index()
    {
        $cart = self::withImages(session('cart', []));
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        return view('customer.cart', compact('cart', 'total'));
    }

    public function add(Request $request, Menu $menu)
    {
        abort_unless($menu->is_available, 422, 'Menu sedang habis.');

        $cart = session('cart', []);
        $key = (string) $menu->id;
        $qty = max(1, (int) $request->input('quantity', 1));

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $qty;
            $cart[$key]['image'] = $menu->image;
            if ($request->filled('notes')) {
                $cart[$key]['notes'] = $request->notes;
            }
        } else {
            $cart[$key] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
                'image' => $menu->image,
                'quantity' => $qty,
                'notes' => $request->input('notes'),
            ];
        }

        session(['cart' => $cart]);

        if ($request->input('redirect_to') === 'checkout') {
            return redirect()->route('checkout.create')->with('success', "{$menu->name} ditambahkan. Silakan lanjut checkout.");
        }

        $previous = url()->previous();
        $target = $previous ?: route('home');
        if (!str_contains($target, '#menu-list')) {
            $target .= '#menu-list';
        }

        return redirect()->to($target)->with('success', "{$menu->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, int $menuId)
    {
        $cart = session('cart', []);
        if (isset($cart[$menuId])) {
            $qty = (int) $request->quantity;
            if ($qty <= 0) {
                unset($cart[$menuId]);
            } else {
                $cart[$menuId]['quantity'] = $qty;
            }
            session(['cart' => $cart]);
        }
        return back();
    }

    public function remove(int $menuId)
    {
        $cart = session('cart', []);
        unset($cart[$menuId]);
        session(['cart' => $cart]);
        return back();
    }
}