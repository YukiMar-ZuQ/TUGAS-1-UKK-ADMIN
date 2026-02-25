@extends('layouts.admin')

@section('title', 'Create Manual Order')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-8">
        <h2 class="text-2xl font-bold text-white tracking-tight">Create Manual Order</h2>
        <p class="text-zinc-500 font-mono text-sm mt-1">// INTERNAL_TRANSACTION_ENTRY</p>
    </div>

    <form action="{{ route('admin.orders.store') }}" method="POST" class="space-y-6">
        @csrf

        <div class="bg-myli-card border border-myli-border rounded-xl p-6">
            <label class="block text-xs font-mono text-zinc-500 uppercase mb-2">Select_Customer</label>
            <select name="user_id" class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:border-white outline-none font-mono text-sm">
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->email }})</option>
                @endforeach
            </select>
        </div>

        <div class="bg-myli-card border border-myli-border rounded-xl p-6">
            <label class="block text-xs font-mono text-zinc-500 uppercase mb-2">Product_Variant</label>
            <select name="variant_id" class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:border-white outline-none font-mono text-sm">
                @foreach($variants as $variant)
                    <option value="{{ $variant->id }}">
                        {{ $variant->product->name }} - {{ $variant->sku }} (Stock: {{ $variant->stock }}) - Rp {{ number_format($variant->price, 0, ',', '.') }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="bg-myli-card border border-myli-border rounded-xl p-6">
            <label class="block text-xs font-mono text-zinc-500 uppercase mb-2">Quantity</label>
            <input type="number" name="quantity" value="1" min="1"
                   class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:border-white outline-none font-mono text-sm">
        </div>

        <div class="flex gap-4">
            <button type="submit" class="flex-1 bg-white text-black font-mono font-bold py-3 rounded-lg hover:bg-zinc-200 transition-all">
                EXECUTE_ORDER_
            </button>
            <a href="{{ route('admin.orders.index') }}" class="px-8 py-3 border border-zinc-800 text-zinc-500 font-mono rounded-lg hover:text-white transition-all text-sm flex items-center">
                CANCEL
            </a>
        </div>
    </form>
</div>
@endsection
