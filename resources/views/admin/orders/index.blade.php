@extends('layouts.admin')

@section('title', 'Order Management')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
    <div>
        <h2 class="text-2xl font-bold text-white tracking-tight">Command Center: Orders</h2>
        <p class="text-zinc-500 font-mono text-sm mt-1">// MONITORING_INCOMING_TRANSACTIONS</p>
    </div>
    <div class="mt-4 md:mt-0 flex gap-3">
        <a href="{{ route('admin.orders.create') }}" class="bg-white text-black font-mono text-xs font-bold px-5 py-2.5 rounded-lg hover:bg-zinc-200 transition-all shadow-[0_0_20px_rgba(255,255,255,0.1)] flex items-center gap-2 group">
            <span class="group-hover:rotate-90 transition-transform duration-300 text-lg">+</span>
            NEW_ORDER_ENTRY
        </a>
    </div>
</div>

<div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
    <div class="bg-myli-card border border-myli-border p-4 rounded-xl">
        <p class="text-[10px] font-mono text-zinc-500 uppercase tracking-widest">Active_Orders</p>
        <p class="text-xl font-bold text-white mt-1">{{ $orders->total() }}</p>
    </div>
    <div class="bg-myli-card border border-myli-border p-4 rounded-xl border-l-blue-500">
        <p class="text-[10px] font-mono text-zinc-500 uppercase tracking-widest">Total_Revenue</p>
        <p class="text-xl font-bold text-blue-400 mt-1">Rp {{ number_format($orders->sum('total_price'), 0, ',', '.') }}</p>
    </div>
</div>

@if ($errors->any())
<div class="mb-6 bg-red-900/20 border border-red-800 text-red-400 px-4 py-3 rounded-lg text-sm font-mono">
    <ul class="list-disc list-inside">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif
@if (session('success'))
<div class="mb-6 bg-green-900/20 border border-green-800 text-green-400 px-4 py-3 rounded-lg text-sm font-mono flex items-center gap-2 animate-pulse">
    <span class="w-2 h-2 bg-green-500 rounded-full"></span>
    {{ session('success') }}
</div>
@endif
@if (session('error'))
<div class="mb-6 bg-red-900/20 border border-red-800 text-red-400 px-4 py-3 rounded-lg text-sm font-mono">
    {{ session('error') }}
</div>
@endif

<div class="bg-myli-card border border-myli-border rounded-xl overflow-hidden relative">
    <div class="h-0.5 w-full bg-gradient-to-r from-transparent via-blue-600 to-transparent opacity-30"></div>

    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead class="bg-[#050505] font-mono text-[10px] uppercase text-zinc-500 tracking-[0.15em]">
                <tr>
                    <th class="px-6 py-4">Invoice_ID</th>
                    <th class="px-6 py-4">Customer_Details</th>
                    <th class="px-6 py-4">Total_Value</th>
                    <th class="px-6 py-4">Process_Status</th>
                    <th class="px-6 py-4">Time_Logged</th>
                    <th class="px-6 py-4 text-right">Operation</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-myli-border text-zinc-300">
                @forelse($orders as $order)
                <tr class="hover:bg-white/5 transition-colors group">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-2">
                            <span class="w-1.5 h-1.5 bg-blue-500 rounded-full group-hover:animate-ping"></span>
                            <span class="font-mono text-white font-bold tracking-tighter italic">
                                {{ $order->order_code }}
                            </span>
                        </div>
                    </td>

                    <td class="px-6 py-4">
                        <div class="flex flex-col">
                            <span class="text-white font-semibold">{{ $order->user->name }}</span>
                            <span class="text-[10px] text-zinc-600 font-mono">{{ $order->user->email }}</span>
                        </div>
                    </td>

                    <td class="px-6 py-4 font-mono text-sm text-blue-400 font-bold">
                        Rp {{ number_format($order->total_price, 0, ',', '.') }}
                    </td>

                    <td class="px-6 py-4">
                        @php
                        $statusConfig = [
                        'pending' => ['bg' => 'bg-yellow-500/10', 'text' => 'text-yellow-500', 'border' => 'border-yellow-500/30', 'label' => 'AWAITING_PAYMENT'],
                        'paid' => ['bg' => 'bg-blue-500/10', 'text' => 'text-blue-400', 'border' => 'border-blue-500/30', 'label' => 'SYSTEM_CONFIRMED'],
                        'shipped' => ['bg' => 'bg-purple-500/10', 'text' => 'text-purple-400', 'border' => 'border-purple-500/30', 'label' => 'IN_TRANSIT'],
                        'done' => ['bg' => 'bg-green-500/10', 'text' => 'text-green-500', 'border' => 'border-green-500/30', 'label' => 'SUCCESS_DELIVERED'],
                        'cancel' => ['bg' => 'bg-red-500/10', 'text' => 'text-red-500', 'border' => 'border-red-500/30', 'label' => 'VOID_CANCELLED'],
                        ];
                        $config = $statusConfig[$order->status] ?? $statusConfig['pending'];
                        @endphp
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full border {{ $config['bg'] }} {{ $config['text'] }} {{ $config['border'] }} text-[9px] font-mono font-bold">
                            <span class="w-1 h-1 rounded-full bg-current mr-1.5 animate-pulse"></span>
                            {{ $config['label'] }}
                        </span>
                    </td>

                    <td class="px-6 py-4 font-mono text-[10px] text-zinc-500 italic">
                        {{ $order->created_at->format('Y/m/d_H:i') }}
                    </td>

                    <td class="px-6 py-4 text-right">
                        <a href="{{ route('admin.orders.show', $order->id) }}" class="inline-flex items-center justify-center bg-zinc-900 border border-zinc-800 text-zinc-400 px-3 py-1.5 rounded-lg hover:bg-white hover:text-black hover:border-white transition-all duration-300 font-mono text-[10px] group/btn">
                            <svg class="w-3 h-3 mr-2 group-hover/btn:animate-pulse" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            VIEW_SPEC_
                        </a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-16 text-center">
                        <div class="flex flex-col items-center">
                            <svg class="w-12 h-12 text-zinc-800 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-zinc-600 font-mono text-sm">// NO_ACTIVE_LOGS_DETECTED</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-myli-border bg-[#050505]/80 backdrop-blur-md">
        {{ $orders->links() }}
    </div>
</div>
@endsection
