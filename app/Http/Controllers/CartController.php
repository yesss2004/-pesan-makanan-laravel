<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use Illuminate\Http\Request;
use Inertia\Inertia;

class CartController extends Controller
{
    public static function withImages(array $cart): array
    {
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
        return Inertia::render('Customer/Cart', [
            'cart' => $cart,
            'total' => $total,
        ]);
    }

    public function add(Request $request, Menu $menu)
    {
        abort_unless($menu->is_available, 422, 'Menu sedang habis.');

        $cart = session('cart', []);
        $qty = max(1, (int) $request->input('quantity', 1));
        $extra = max(0, (int) $request->input('extra_price', 0));
        $notes = trim((string) $request->input('notes', ''));
        $unitPrice = $menu->price + $extra;
        $key = (string) $menu->id . ':' . md5($unitPrice . '|' . $notes);

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $qty;
            $cart[$key]['image'] = $menu->image;
        } else {
            $cart[$key] = [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => $unitPrice,
                'base_price' => $menu->price,
                'extra_price' => $extra,
                'image' => $menu->image,
                'quantity' => $qty,
                'notes' => $notes !== '' ? $notes : null,
            ];
        }

        session(['cart' => $cart]);

        if ($request->boolean('stay')) {
            return back()->with('success', "{$menu->name} masuk keranjang.");
        }

        return redirect()->route('cart.index')->with('success', "{$menu->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, string $menuId)
    {
        $cart = session('cart', []);
        $key = (string) $menuId;
        if (isset($cart[$key])) {
            $qty = (int) $request->quantity;
            if ($qty <= 0) {
                unset($cart[$key]);
            } else {
                $cart[$key]['quantity'] = $qty;
            }
            session(['cart' => $cart]);
        }
        return back();
    }

    public function remove(string $menuId)
    {
        $cart = session('cart', []);
        unset($cart[(string) $menuId]);
        session(['cart' => $cart]);
        return back();
    }
}
