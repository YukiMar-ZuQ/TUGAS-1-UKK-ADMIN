@extends('layouts.admin')

@section('title', 'Product Catalog')

@section('content')
<div x-data="{
        // State untuk Delete Modal
        deleteModalOpen: false,
        deleteUrl: '',
        deleteItemName: '',

        // State untuk Variant Modal
        variantModalOpen: false,
        activeVariants: [],
        activeProductName: '',

        confirmDelete(url, name) {
            this.deleteUrl = url;
            this.deleteItemName = name;
            this.deleteModalOpen = true;
        },

        openVariantModal(variants, name) {
            this.activeVariants = variants;
            this.activeProductName = name;
            this.variantModalOpen = true;
        }
    }">

    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
        <div>
            <h2 class="text-2xl font-bold text-white tracking-tight">Product Database</h2>
            <p class="text-zinc-500 font-mono text-sm mt-1">// INVENTORY MANAGEMENT SYSTEM</p>
        </div>
        <div class="mt-4 md:mt-0 flex gap-3">
            <button class="bg-myli-card border border-myli-border text-zinc-300 font-mono text-sm px-4 py-2 rounded-lg hover:text-white hover:border-white transition-all">
                Filter_
            </button>
            <a href="{{ route('admin.products.create') }}" class="bg-white text-black font-mono text-sm font-bold px-4 py-2 rounded-lg hover:bg-zinc-200 transition-all shadow-[0_0_15px_rgba(255,255,255,0.2)] flex items-center gap-2">
                <span>+</span> ADD NEW UNIT
            </a>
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
        <div class="h-0.5 w-full bg-gradient-to-r from-transparent via-zinc-700 to-transparent opacity-50"></div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#050505] font-mono text-xs uppercase text-zinc-500 tracking-wider">
                    <tr>
                        <th class="px-6 py-4">Product Info</th>
                        <th class="px-6 py-4">Category</th>
                        <th class="px-6 py-4">Price / SKU</th>
                        <th class="px-6 py-4">Stock</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-myli-border text-zinc-300">
                    @forelse($products as $product)
                    <tr class="hover:bg-white/5 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="h-12 w-12 rounded-lg bg-zinc-800 border border-zinc-700 flex items-center justify-center overflow-hidden">
                                    @if($product->images->where('is_primary', true)->first())
                                    <img src="{{ asset('storage/' . $product->images->where('is_primary', true)->first()->image) }}" class="h-full w-full object-cover">
                                    @else
                                    <span class="text-xs font-mono text-zinc-600">NO_IMG</span>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-bold text-white group-hover:text-blue-400 transition-colors cursor-default">
                                        {{ $product->name }}
                                    </div>
                                    <div class="text-xs text-zinc-500 font-mono mt-0.5">ID: #{{ $product->id }}</div>
                                </div>
                            </div>
                        </td>

                        <td class="px-6 py-4">
                            <span class="px-2 py-1 rounded-md bg-zinc-900 border border-zinc-800 text-xs text-zinc-400 font-mono">
                                {{ $product->category?->name ?? 'Uncategorized' }}
                            </span>
                        </td>

                        <td class="px-6 py-4 font-mono text-xs">
                            @if($product->variants->count() > 0)
                            <button type="button" @click="openVariantModal({{ $product->variants->toJson() }}, '{{ $product->name }}')" class="text-left group/btn outline-none">
                                <div class="text-white group-hover/btn:text-blue-400 transition-colors">
                                    Rp {{ number_format($product->variants->min('price'), 0, ',', '.') }}
                                </div>
                                <div class="text-zinc-600 mt-1 flex items-center gap-1 group-hover/btn:text-zinc-400">
                                    <span class="w-1 h-1 bg-blue-500 rounded-full animate-pulse"></span>
                                    {{ $product->variants->count() }} Variants_
                                </div>
                            </button>
                            @else
                            <span class="text-red-500">No Variant</span>
                            @endif
                        </td>

                        <td class="px-6 py-4 font-mono">
                            @php $totalStock = $product->variants->sum('stock'); @endphp
                            <span class="{{ $totalStock > 10 ? 'text-green-500' : ($totalStock > 0 ? 'text-yellow-500' : 'text-red-500') }}">
                                {{ $totalStock }} <span class="text-[10px] text-zinc-600 uppercase">Total</span>
                            </span>
                        </td>

                        <td class="px-6 py-4">
                            <div class="flex items-center gap-2">
                                <div class="w-1.5 h-1.5 rounded-full {{ $product->status == 'active' ? 'bg-green-500 shadow-[0_0_8px_rgba(34,197,94,0.6)]' : 'bg-red-500' }}"></div>
                                <span class="text-[10px] uppercase font-bold {{ $product->status == 'active' ? 'text-green-500' : 'text-red-500' }}">
                                    {{ $product->status }}
                                </span>
                            </div>
                        </td>

                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <a href="{{ route('admin.products.edit', $product->id) }}" class="p-2 rounded-lg hover:bg-zinc-800 text-zinc-400 hover:text-white transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path>
                                    </svg>
                                </a>
                                <button type="button" @click="confirmDelete('{{ route('admin.products.destroy', $product->id) }}', '{{ $product->name }}')" class="p-2 rounded-lg hover:bg-red-900/20 text-zinc-400 hover:text-red-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-zinc-500 font-mono italic">
                            // NO_PRODUCT_DATA_FOUND_IN_CORE_DATABASE
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-myli-border bg-[#050505]">
            {{ $products->links() }}
        </div>
    </div>

    <div x-show="variantModalOpen" style="display: none;" class="fixed inset-0 z-[60] flex items-center justify-center bg-black/90 backdrop-blur-md" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-end="opacity-0">
        <div @click.away="variantModalOpen = false" class="bg-myli-card border border-myli-border rounded-xl shadow-[0_0_40px_rgba(255,255,255,0.05)] w-full max-w-lg overflow-hidden relative">
            <div class="h-1 w-full bg-gradient-to-r from-transparent via-blue-500 to-transparent opacity-50"></div>
            <div class="p-8">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h3 class="text-xl font-bold text-white tracking-tight uppercase" x-text="activeProductName"></h3>
                        <p class="text-[10px] font-mono text-zinc-500 mt-1 tracking-[0.2em]">// VARIANT_SPECIFICATIONS</p>
                    </div>
                    <button @click="variantModalOpen = false" class="text-zinc-500 hover:text-white">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left font-mono text-sm">
                        <thead>
                            <tr class="text-zinc-600 border-b border-zinc-800/50">
                                <th class="pb-3 font-normal tracking-wider">SKU_CODE</th>
                                <th class="pb-3 font-normal text-center tracking-wider">STOCK_LVL</th>
                                <th class="pb-3 font-normal text-right tracking-wider">UNIT_PRICE</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-zinc-800/30">
                            <template x-for="variant in activeVariants" :key="variant.id">
                                <tr class="hover:bg-white/5 transition-colors group">
                                    <td class="py-4 text-zinc-400 group-hover:text-white font-mono" x-text="variant.sku"></td>
                                    <td class="py-4 text-center">
                                        <span :class="variant.stock <= 5 ? 'text-red-500 animate-pulse font-bold' : 'text-zinc-500'" x-text="variant.stock"></span>
                                    </td>
                                    <td class="py-4 text-right text-zinc-300 font-bold">
                                        Rp <span x-text="new Intl.NumberFormat('id-ID').format(variant.price)"></span>
                                    </td>
                                </tr>
                            </template>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <div x-show="deleteModalOpen" style="display: none;" class="fixed inset-0 z-[70] flex items-center justify-center bg-black/95 backdrop-blur-sm" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-end="opacity-0">
        <div @click.away="deleteModalOpen = false" class="bg-myli-card border border-red-900/50 rounded-xl shadow-[0_0_50px_rgba(220,38,38,0.2)] w-full max-w-sm overflow-hidden relative" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-90 translate-y-4" x-transition:enter-end="opacity-100 scale-100 translate-y-0">
            <div class="h-1 w-full bg-gradient-to-r from-red-600 via-red-500 to-red-600 animate-pulse"></div>
            <div class="p-6 text-center">
                <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-900/20 mb-6 border border-red-500/30">
                    <svg class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                    </svg>
                </div>
                <h3 class="text-xl font-bold text-white mb-2 tracking-tight">SYSTEM WARNING</h3>
                <p class="text-zinc-400 text-sm mb-6 font-sans leading-relaxed">
                    Are you sure you want to delete unit <br>
                    <span class="text-white font-mono bg-zinc-800 px-1 rounded" x-text="deleteItemName"></span>?
                    <br>
                    <span class="text-red-400 text-xs mt-2 block font-mono tracking-tighter"> // THIS ACTION CANNOT BE UNDONE</span>
                </p>
                <div class="flex gap-3">
                    <button @click="deleteModalOpen = false" class="flex-1 py-3 border border-zinc-700 text-zinc-400 rounded-lg hover:text-white transition-colors font-mono text-xs">CANCEL</button>
                    <form :action="deleteUrl" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full py-3 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition-all font-mono text-xs">CONFIRM_DELETE</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
