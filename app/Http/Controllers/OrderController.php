<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Inertia\Inertia;

class OrderController extends Controller
{
    private function directCart(int $menuId, int $qty = 1, int $extra = 0, ?string $notes = null): array
    {
        $menu = Menu::findOrFail($menuId);
        abort_unless($menu->is_available, 422, 'Menu sedang habis.');
        $qty = max(1, $qty);
        $extra = max(0, $extra);
        $notes = trim((string) $notes);
        $unitPrice = $menu->price + $extra;

        return [
            (string) $menu->id . ':direct' => [
                'menu_id' => $menu->id,
                'name' => $menu->name,
                'price' => $unitPrice,
                'base_price' => $menu->price,
                'extra_price' => $extra,
                'image' => $menu->image,
                'quantity' => $qty,
                'notes' => $notes !== '' ? $notes : null,
            ],
        ];
    }

    public function create(Request $request)
    {
        $directMenuId = $request->integer('menu');
        $direct = $directMenuId > 0;

        $cart = $direct
            ? $this->directCart(
                $directMenuId,
                max(1, (int) $request->integer('qty', 1)),
                max(0, (int) $request->integer('extra', 0)),
                $request->input('notes')
            )
            : CartController::withImages(session('cart', []));

        if (empty($cart)) {
            return redirect()->route('home')->with('error', 'Keranjang masih kosong.');
        }
        $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);
        return Inertia::render('Customer/Checkout', [
            'cart' => $cart,
            'total' => $total,
            'direct' => $direct,
            'direct_menu' => $direct ? $directMenuId : null,
            'direct_qty' => $direct ? max(1, (int) $request->integer('qty', 1)) : null,
            'direct_extra' => $direct ? max(0, (int) $request->integer('extra', 0)) : null,
            'direct_notes' => $direct ? trim((string) $request->input('notes', '')) : null,
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'customer_name' => 'required|string|max:120',
            'phone' => 'required|string|max:30',
            'address_or_table' => 'required|string|max:255',
            'payment_method' => 'required|in:COD,QRIS,Transfer',
            'direct_menu' => 'nullable|integer|exists:menus,id',
            'direct_qty' => 'nullable|integer|min:1|max:99',
            'direct_extra' => 'nullable|integer|min:0',
            'direct_notes' => 'nullable|string|max:255',
        ]);

        $directMenuId = $data['direct_menu'] ?? null;
        $cart = $directMenuId
            ? $this->directCart(
                (int) $directMenuId,
                (int) ($data['direct_qty'] ?? 1),
                (int) ($data['direct_extra'] ?? 0),
                $data['direct_notes'] ?? null
            )
            : session('cart', []);

        if (empty($cart)) {
            return redirect()->route('home');
        }

        $order = DB::transaction(function () use ($data, $cart) {
            $total = collect($cart)->sum(fn($item) => $item['price'] * $item['quantity']);

            $order = Order::create([
                'order_code' => 'ORD-' . strtoupper(Str::random(6)),
                'customer_name' => $data['customer_name'],
                'phone' => $data['phone'],
                'address_or_table' => $data['address_or_table'],
                'payment_method' => $data['payment_method'],
                'total_price' => $total,
                'status' => 'pending',
            ]);

            foreach ($cart as $item) {
                $order->items()->create([
                    'menu_id' => $item['menu_id'],
                    'quantity' => $item['quantity'],
                    'price_at_time' => $item['price'],
                    'notes' => $item['notes'] ?? null,
                ]);
            }

            return $order;
        });

        if (!$directMenuId) {
            session()->forget('cart');
        }

        $adminWhatsapp = preg_replace('/\D+/', '', (string) env('ADMIN_WHATSAPP', ''));
        $waUrl = null;
        if ($adminWhatsapp !== '') {
            $lines = [];
            $lines[] = "Halo Admin, ada pesanan baru.";
            $lines[] = "Kode: {$order->order_code}";
            $lines[] = "Nama: {$order->customer_name}";
            $lines[] = "No. HP: {$order->phone}";
            $lines[] = "Alamat/Meja: {$order->address_or_table}";
            $lines[] = "Pembayaran: {$order->payment_method}";
            $lines[] = "Item:";
            foreach ($order->items()->with('menu')->get() as $item) {
                $menuName = $item->menu->name ?? 'Menu';
                $subtotal = $item->price_at_time * $item->quantity;
                $note = $item->notes ? " ({$item->notes})" : '';
                $lines[] = "- {$menuName} x{$item->quantity} (Rp " . number_format($subtotal, 0, ',', '.') . ")" . $note;
            }
            $lines[] = "Total: Rp " . number_format($order->total_price, 0, ',', '.');
            $waUrl = 'https://wa.me/' . $adminWhatsapp . '?text=' . rawurlencode(implode("\n", $lines));
        }

        return redirect()->route('orders.status', $order->order_code)
            ->with('success', 'Pesanan berhasil dibuat!')
            ->with('whatsapp_admin_url', $waUrl);
    }

    public function status(string $orderCode)
    {
        $order = Order::with('items.menu')
            ->where('order_code', $orderCode)
            ->firstOrFail();

        return Inertia::render('Customer/OrderStatus', [
            'order' => $order,
        ]);
    }
}
