@extends('layouts.admin')

@section('title', 'System Overview')

@section('content')
<div class="space-y-8">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-white tracking-tight">Dashboard Overview</h2>
            <p class="text-zinc-500 font-mono text-sm mt-1">// OPERATIONAL_REALTIME_MONITORING</p>
        </div>
        <button class="bg-white text-black font-mono text-[10px] font-bold px-5 py-2.5 rounded-lg hover:bg-zinc-200 transition-all shadow-[0_0_20px_rgba(255,255,255,0.1)] flex items-center gap-2 group">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
            DOWNLOAD_REPORT_
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        @php
            $cards = [
                ['label' => 'Total Revenue', 'val' => 'Rp ' . number_format($stats['total_revenue'], 0, ',', '.'), 'icon' => 'M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z', 'sub' => '+12.5% vs last month', 'color' => 'text-blue-400'],
                ['label' => 'Total Orders', 'val' => number_format($stats['total_orders']), 'icon' => 'M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z', 'sub' => $stats['processing_orders'] . ' processing node', 'color' => 'text-white'],
                ['label' => 'Active Products', 'val' => $stats['total_products'], 'icon' => 'M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4', 'sub' => $stats['low_stock'] . ' low stock alert', 'color' => 'text-white', 'alert' => $stats['low_stock'] > 0],
                ['label' => 'Registered Users', 'val' => number_format($stats['total_users']), 'icon' => 'M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z', 'sub' => '+' . $stats['new_users_today'] . ' today sync', 'color' => 'text-green-500'],
            ];
        @endphp
        @foreach($cards as $card)
        <div class="bg-myli-card border border-myli-border p-6 rounded-2xl group relative overflow-hidden transition-all hover:border-zinc-700">
            <div class="absolute top-0 right-0 p-3 opacity-10 group-hover:opacity-20 transition-opacity text-white pointer-events-none">
                <svg class="w-16 h-16" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path d="{{ $card['icon'] }}" stroke-width="1.5"/></svg>
            </div>
            <p class="text-[10px] font-mono text-zinc-500 uppercase tracking-widest">{{ $card['label'] }}</p>
            <h3 class="text-xl font-bold mt-1 {{ $card['color'] }}">{{ $card['val'] }}</h3>
            <p class="text-[10px] mt-2 font-mono italic {{ isset($card['alert']) && $card['alert'] ? 'text-red-400 animate-pulse font-bold' : 'text-zinc-600' }}">{{ $card['sub'] }}</p>
        </div>
        @endforeach
    </div>

    <div class="bg-myli-card border border-myli-border rounded-2xl overflow-hidden shadow-2xl">
        <div class="px-8 py-5 border-b border-myli-border flex justify-between items-center bg-[#050505]/50">
            <div>
                <h3 class="text-sm font-mono font-bold text-white uppercase tracking-widest">Recent_Activity_Logs</h3>
                <p class="text-[9px] text-zinc-500 font-mono mt-1">// LIVE_TRANSACTION_FEED</p>
            </div>
            <a href="{{ route('admin.orders.index') }}" class="text-[10px] font-mono text-zinc-400 hover:text-white transition-all bg-zinc-900 px-4 py-2 rounded-lg border border-zinc-800 hover:border-zinc-600 uppercase tracking-widest">
                Access_Full_Logs_ →
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-zinc-400">
                <thead class="bg-[#050505] font-mono text-[10px] uppercase text-zinc-500 tracking-[0.15em]">
                    <tr>
                        <th class="px-8 py-4">Invoice_ID</th>
                        <th class="px-8 py-4">Customer_Entity</th>
                        <th class="px-8 py-4 text-center">Process_Status</th>
                        <th class="px-8 py-4">Time_Logged</th>
                        <th class="px-8 py-4 text-right">Transaction_Value</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-myli-border">
                    @forelse($recentOrders as $order)
                    <tr class="hover:bg-white/[0.02] transition-colors group">
                        <td class="px-8 py-5">
                            <span class="text-[11px] font-mono font-bold text-white group-hover:text-blue-400 transition-colors tracking-wider">
                                {{ $order->order_code }}
                            </span>
                        </td>
                        <td class="px-8 py-5">
                            <div class="flex flex-col">
                                <span class="text-zinc-200 font-bold tracking-tight">{{ $order->user->name }}</span>
                                <span class="text-[9px] text-zinc-600 font-mono italic lowercase tracking-tighter">{{ $order->user->email }}</span>
                            </div>
                        </td>
                        <td class="px-8 py-5 text-center">
                            @php
                                $statusStyle = match(strtolower($order->status)) {
                                    'pending' => 'bg-yellow-500/10 text-yellow-500 border-yellow-500/20',
                                    'paid', 'success_delivered', 'done' => 'bg-green-500/10 text-green-500 border-green-500/20',
                                    'cancel', 'void_cancelled' => 'bg-red-500/10 text-red-500 border-red-500/20',
                                    default => 'bg-blue-500/10 text-blue-500 border-blue-500/20',
                                };
                            @endphp
                            <span class="px-3 py-1 rounded-full border text-[9px] font-mono uppercase tracking-widest {{ $statusStyle }}">
                                {{ str_replace('_', ' ', $order->status) }}
                            </span>
                        </td>
                        <td class="px-8 py-5">
                            <span class="text-[10px] font-mono text-zinc-500 uppercase">
                                {{ $order->created_at->diffForHumans() }}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-right font-mono font-bold text-white">
                            Rp {{ number_format($order->total_price, 0, ',', '.') }}
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="px-8 py-12 text-center">
                            <p class="text-[10px] text-zinc-600 font-mono uppercase tracking-[0.2em] italic">// NO_RECENT_TRANSACTIONS_DETECTED_IN_CORE</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="h-1.5 w-full bg-gradient-to-r from-transparent via-blue-500/30 to-transparent"></div>
    </div>
</div>
@endsection
