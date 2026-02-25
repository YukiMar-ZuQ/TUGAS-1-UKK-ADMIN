<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\ProductVariant;
use App\Models\OrderItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    public function index()
    {
        // Mengambil data order beserta user yang memesan [cite: 112]
        $orders = Order::with('user')->latest()->paginate(10);
        return view('admin.orders.index', compact('orders'));
    }
    public function create()
    {
        $users = User::all();
        $variants = ProductVariant::with('product')->where('stock', '>', 0)->get();
        return view('admin.orders.create', compact('users', 'variants'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($request) {
            $variant = ProductVariant::findOrFail($request->variant_id);
            $totalPrice = $variant->price * $request->quantity;

            // 1. Buat Order Utama
            $order = Order::create([
                'user_id' => $request->user_id,
                'order_code' => 'INV-' . strtoupper(Str::random(10)),
                'total_price' => $totalPrice,
                'status' => 'pending',
            ]);

            // 2. Buat Item Pesanan
            OrderItem::create([
                'order_id' => $order->id,
                'product_variant_id' => $variant->id,
                'quantity' => $request->quantity,
                'price' => $variant->price,
            ]);

            // 3. Kurangi Stok Varian
            $variant->decrement('stock', $request->quantity);
        });

        return redirect()->route('admin.orders.index')->with('success', 'MANUAL_ORDER_CREATED_SUCCESSFULLY');
    }

    public function show(Order $order)
    {
        // Mengambil detail item pesanan, varian produk, dan informasi pembayaran
        $order->load(['user', 'items.variant.product', 'payment', 'shipment']);
        return view('admin.orders.show', compact('order'));
    }

    public function updateStatus(Request $request, Order $order)
    {
        $request->validate([
            'status' => 'required|in:pending,paid,shipped,done,cancel' // Sesuai enum di database
        ]);

        $order->update(['status' => $request->status]);

        return back()->with('success', 'ORDER_STATUS_RECALIBRATED: ' . strtoupper($request->status));
    }
}
