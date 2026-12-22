<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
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
            if ($request->filled('notes')) {
                $cart[$key]['notes'] = $request->notes;
            }
        } else {
            $cart[$key] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => $menu->price,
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