<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function create()
    {
        $products = Product::active()->with('variants')->get();
        return view('order.create', compact('products'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_name'  => 'required|string|max:100',
            'customer_phone' => 'required|string|max:20',
            'address'        => 'required|string',
            'delivery_type'  => 'required|in:pickup,delivery',
            'items'          => 'required|array|min:1',
        ]);

        $items      = $request->input('items');
        $totalPrice = 0;
        $orderItems = [];

        foreach ($items as $item) {
            $product    = Product::findOrFail($item['product_id']);
            $price      = $product->price;
            $qty        = (int) $item['quantity'];
            $subtotal   = $price * $qty;
            $totalPrice += $subtotal;

            $orderItems[] = [
                'product_id'   => $product->id,
                'product_name' => $product->name,
                'size'         => $item['size'] ?? null,
                'color'        => $item['color'] ?? null,
                'price'        => $price,
                'quantity'     => $qty,
                'subtotal'     => $subtotal,
            ];
        }

        $order = Order::create([
            'user_id'        => auth()->id(),
            'order_number'   => 'ORD-' . date('Y') . '-' . strtoupper(Str::random(6)),
            'customer_name'  => $request->customer_name,
            'customer_phone' => $request->customer_phone,
            'address'        => $request->address,
            'delivery_type'  => $request->delivery_type,
            'notes'          => $request->notes,
            'total_price'    => $totalPrice,
            'status'         => 'pending',
        ]);

        foreach ($orderItems as $item) {
            $order->items()->create($item);
        }

        return redirect()->route('order.whatsapp', ['order' => $order->id]);
    }

    public function whatsapp(Request $request)
    {
        $order = Order::with('items')->findOrFail($request->order);

        $noWa = '6282159188280';

        // Buat pesan WhatsApp
        $pesan  = "Halo Kak, saya ingin memesan produk dari FaFa Shop\n\n";
        $pesan .= "*DETAIL PESANAN*\n";
        $pesan .= "No. Order : {$order->order_number}\n";
        $pesan .= "─────────────────\n";

        foreach ($order->items as $item) {
            $pesan .= "*{$item->product_name}*\n";
            if ($item->size)  $pesan .= "   Ukuran : {$item->size}\n";
            if ($item->color) $pesan .= "   Warna  : {$item->color}\n";
            $pesan .= "   Jumlah : {$item->quantity}\n";
            $pesan .= "   Harga  : Rp " . number_format($item->price, 0, ',', '.') . "\n";
            $pesan .= "   Total  : Rp " . number_format($item->subtotal, 0, ',', '.') . "\n\n";
        }

        $pesan .= "─────────────────\n";
        $pesan .= "*Total Harga : Rp " . number_format($order->total_price, 0, ',', '.') . "*\n\n";
        $pesan .= "*IDENTITAS PEMESAN*\n";
        $pesan .= "Nama     : {$order->customer_name}\n";
        $pesan .= "HP       : {$order->customer_phone}\n";
        $pesan .= "Alamat   : {$order->address}\n";
        $pesan .= "Kirim    : " . ucfirst($order->delivery_type) . "\n";

        if ($order->notes) {
            $pesan .= "Catatan  : {$order->notes}\n";
        }

        $pesan .= "\nMohon konfirmasinya ya Kak";

        $waUrl = 'https://wa.me/' . $noWa . '?text=' . urlencode($pesan);

        return redirect()->away($waUrl);
    }
}
