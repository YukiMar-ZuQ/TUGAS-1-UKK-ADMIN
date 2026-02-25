@extends('layouts.admin')

@section('title', 'Order Details')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
    <div>
        <h2 class="text-2xl font-bold text-white tracking-tight">Order Details</h2>
        <p class="text-zinc-500 font-mono text-sm mt-1">// TRANSACTION_ID: {{ $order->order_code }} </p>
    </div>
    <div class="mt-4 md:mt-0">
        <a href="{{ route('admin.orders.index') }}" class="text-zinc-400 hover:text-white font-mono text-sm flex items-center gap-2 transition-colors">
            <span class="text-lg">←</span> BACK_TO_LOGS
        </a>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-myli-card border border-myli-border rounded-xl overflow-hidden relative">
            <div class="absolute top-0 left-0 w-1 h-full bg-blue-500"></div>
            <div class="p-6 border-b border-myli-border flex justify-between items-center">
                <h3 class="font-bold text-white uppercase font-mono text-sm tracking-widest">Ordered_Items</h3>
                <span class="text-[10px] text-zinc-500 font-mono italic">TIMESTAMP: {{ $order->created_at }} </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#050505] font-mono text-[10px] uppercase text-zinc-500">
                        <tr>
                            <th class="px-6 py-4">Product_Unit</th>
                            <th class="px-6 py-4 text-center">Qty</th>
                            <th class="px-6 py-4 text-right">Price</th>
                            <th class="px-6 py-4 text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-myli-border text-zinc-300">
                        @foreach($order->items as $item)
                        <tr class="hover:bg-white/5 transition-colors">
                            <td class="px-6 py-4">
                                <div class="font-bold text-white">{{ $item->variant->product->name }}</div>
                                <div class="text-[10px] text-zinc-500 font-mono">SKU: {{ $item->variant->sku }}</div>
                            </td>
                            <td class="px-6 py-4 text-center font-mono">{{ $item->quantity }} </td>
                            <td class="px-6 py-4 text-right font-mono">Rp {{ number_format($item->price, 0, ',', '.') }} </td>
                            <td class="px-6 py-4 text-right font-mono text-white">
                                Rp {{ number_format($item->price * $item->quantity, 0, ',', '.') }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="p-6 bg-[#050505]/50 border-t border-myli-border">
                <div class="flex justify-end">
                    <div class="w-full max-w-xs space-y-2">
                        <div class="flex justify-between text-xs text-zinc-500 font-mono">
                            <span>TOTAL_ITEMS_PRICE</span>
                            <span>Rp {{ number_format($order->total_price, 0, ',', '.') }} </span>
                        </div>
                        <div class="flex justify-between text-lg font-bold text-white border-t border-zinc-800 pt-2 font-mono">
                            <span>GRAND_TOTAL</span>
                            <span>Rp {{ number_format($order->total_price, 0, ',', '.') }} </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="lg:col-span-1 space-y-6">
        <div class="bg-myli-card border border-myli-border rounded-xl p-6 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1 h-full bg-green-500"></div>
            <h3 class="text-xs font-mono text-zinc-500 uppercase tracking-widest mb-4">Control_Status</h3>

            <form action="{{ route('admin.orders.updateStatus', $order->id) }}" method="POST">
                @csrf
                @method('PATCH')
                <select name="status" onchange="this.form.submit()"
                        class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:outline-none focus:border-white transition-all appearance-none font-mono text-xs cursor-pointer">
                    <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>PENDING_WAITING</option>
                    <option value="paid" {{ $order->status == 'paid' ? 'selected' : '' }}>PAID_CONFIRMED</option>
                    <option value="shipped" {{ $order->status == 'shipped' ? 'selected' : '' }}>SHIPPED_OUT</option>
                    <option value="done" {{ $order->status == 'done' ? 'selected' : '' }}>COMPLETED_SUCCESS</option>
                    <option value="cancel" {{ $order->status == 'cancel' ? 'selected' : '' }}>CANCELLED_VOID</option>
                </select>
            </form>
        </div>

        <div class="bg-myli-card border border-myli-border rounded-xl p-6 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1 h-full bg-zinc-600"></div>
            <h3 class="text-xs font-mono text-zinc-500 uppercase tracking-widest mb-4">Customer_Info</h3>
            <div class="space-y-3">
                <div>
                    <p class="text-[10px] text-zinc-600 font-mono uppercase">Name</p>
                    <p class="text-sm text-white font-bold">{{ $order->user->name }}</p>
                </div>
                <div>
                    <p class="text-[10px] text-zinc-600 font-mono uppercase">Email</p>
                    <p class="text-sm text-zinc-400">{{ $order->user->email }}</p>
                </div>
            </div>
        </div>

        @if($order->payment)
        <div class="bg-myli-card border border-myli-border rounded-xl p-6 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-1 h-full bg-yellow-600"></div>
            <h3 class="text-xs font-mono text-zinc-500 uppercase tracking-widest mb-4">Payment_Verification</h3>
            <div class="space-y-3 font-mono">
                <div class="flex justify-between items-center">
                    <span class="text-[10px] text-zinc-600">METHOD</span>
                    <span class="text-xs text-white uppercase">{{ $order->payment->payment_type }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-[10px] text-zinc-600">STATUS</span>
                    <span class="text-xs {{ $order->payment->payment_status == 'success' ? 'text-green-500' : 'text-red-500' }} uppercase">
                        {{ $order->payment->payment_status }}
                    </span>
                </div>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection
