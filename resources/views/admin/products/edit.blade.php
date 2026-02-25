@extends('layouts.admin')

@section('title', 'Edit Product')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
    <div>
        <h2 class="text-2xl font-bold text-white tracking-tight">Edit Product Unit</h2>
        <p class="text-zinc-500 font-mono text-sm mt-1">// UPDATE SYSTEM_DATA_REF: #{{ $product->id }}</p>
    </div>
    <div class="mt-4 md:mt-0">
        <a href="{{ route('admin.products.index') }}" class="text-zinc-400 hover:text-white font-mono text-sm flex items-center gap-2 transition-colors">
            <span class="text-lg">←</span> CANCEL_BACK
        </a>
    </div>
</div>

@if ($errors->any())
<div class="mb-6 bg-red-900/20 border border-red-800 text-red-400 px-4 py-3 rounded-lg text-sm font-mono">
    <p class="font-bold mb-1">SYSTEM ERROR:</p>
    <ul class="list-disc list-inside">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-6">

            <div class="bg-myli-card border border-myli-border rounded-xl p-6 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-blue-600"></div>
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full"></span> Basic Information
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-mono text-zinc-500 uppercase mb-1">Product Name</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:outline-none focus:border-white focus:ring-0 transition-all">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-mono text-zinc-500 uppercase mb-1">Category</label>
                            <select name="category_id" required class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:outline-none focus:border-white focus:ring-0 appearance-none">
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ (old('category_id', $product->category_id) == $category->id) ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-mono text-zinc-500 uppercase mb-1">Status</label>
                            <select name="status" required class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:outline-none focus:border-white focus:ring-0 appearance-none">
                                <option value="active" {{ $product->status == 'active' ? 'selected' : '' }}>Active</option>
                                <option value="inactive" {{ $product->status == 'inactive' ? 'selected' : '' }}>Inactive</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-mono text-zinc-500 uppercase mb-1">Description</label>
                        <textarea name="description" rows="4" class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:outline-none focus:border-white focus:ring-0 transition-all">{{ old('description', $product->description) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="bg-myli-card border border-myli-border rounded-xl p-6 relative overflow-hidden"
                 x-data="{
                    isDropping: false,
                    imageUrl: '{{ $product->images->where('is_primary', true)->first() ? asset('storage/' . $product->images->where('is_primary', true)->first()->image) : null }}'
                 }">
                <div class="absolute top-0 left-0 w-1 h-full bg-purple-600"></div>
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-purple-600 rounded-full"></span> Media Asset
                </h3>

                <div
                    class="border-2 border-dashed rounded-xl p-8 text-center transition-all relative min-h-[220px] flex items-center justify-center overflow-hidden"
                    :class="isDropping ? 'border-purple-500 bg-purple-500/10 scale-[1.01] shadow-[0_0_20px_rgba(147,51,234,0.2)]' : 'border-myli-border hover:border-zinc-500'"
                    @dragover.prevent="isDropping = true"
                    @dragleave.prevent="isDropping = false"
                    @drop.prevent="isDropping = false; const file = $event.dataTransfer.files[0]; if (file) { imageUrl = URL.createObjectURL(file); $refs.fileInput.files = $event.dataTransfer.files }"
                >
                    <input type="file" name="image" x-ref="fileInput" accept="image/*"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                           @change="const file = $event.target.files[0]; if (file) { imageUrl = URL.createObjectURL(file) }">

                    <div class="space-y-4 text-center">
                        <template x-if="!imageUrl">
                            <div class="space-y-2">
                                <svg class="mx-auto h-12 w-12 text-zinc-500" :class="isDropping ? 'animate-bounce text-purple-400' : ''" stroke="currentColor" fill="none" viewBox="0 0 48 48">
                                    <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                                <div class="text-sm text-zinc-400 font-mono">
                                    <span class="text-white font-bold">Drop your image</span> or click to browse
                                </div>
                            </div>
                        </template>

                        <template x-if="imageUrl">
                            <div class="relative group/img">
                                <img :src="imageUrl" class="mx-auto max-h-52 rounded-lg shadow-2xl object-contain border border-zinc-700">
                                <div class="mt-3 text-xs text-zinc-500 font-mono flex items-center justify-center gap-2">
                                    <span class="w-1.5 h-1.5 bg-purple-500 rounded-full animate-pulse"></span>
                                    SYSTEM_READY: IMAGE_LOADED
                                </div>
                            </div>
                        </template>
                    </div>

                    <div x-show="isDropping" class="absolute inset-0 pointer-events-none bg-gradient-to-b from-purple-500/10 via-transparent to-transparent h-1/2 w-full animate-scan-fast z-0"></div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1" x-data="{
            showVariants: true,
            variants: {{ $product->variants->map(fn($v) => ['sku' => $v->sku, 'price' => (float)$v->price, 'stock' => $v->stock])->toJson() }}
         }">
            <div class="sticky top-2 z-10 space-y-4">
                <div class="bg-myli-card border border-myli-border rounded-xl p-1 shadow-lg">
                    <button type="button" @click="showVariants = !showVariants" class="w-full py-3 px-4 rounded-lg font-mono text-sm font-bold flex items-center justify-between transition-all duration-300 group" :class="showVariants ? 'bg-white text-black' : 'bg-transparent text-zinc-400 hover:text-white hover:bg-zinc-800'">
                        <span class="flex items-center gap-2">
                            <svg class="w-5 h-5" :class="showVariants ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"></path></svg>
                            <span x-text="showVariants ? 'VARIANT SYSTEM: ONLINE' : 'SHOW VARIANTS'"></span>
                        </span>
                        <div class="w-2 h-2 rounded-full shadow-[0_0_10px_currentColor]" :class="showVariants ? 'bg-green-500' : 'bg-zinc-700'"></div>
                    </button>
                </div>

                <div x-show="showVariants" x-transition:enter="transition ease-out duration-300" class="bg-myli-card border border-myli-border rounded-xl p-6 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-green-500"></div>
                    <div class="space-y-4">
                        <template x-for="(variant, index) in variants" :key="index">
                            <div class="bg-[#050505] p-4 rounded-lg border border-myli-border relative group">
                                <button type="button" @click="variants.splice(index, 1)" x-show="variants.length > 1" class="absolute top-2 right-2 text-zinc-600 hover:text-red-500">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>
                                <div class="space-y-3">
                                    <input type="text" :name="`variants[${index}][sku]`" x-model="variant.sku" required class="w-full bg-myli-card border border-myli-border text-white text-sm px-3 py-2 rounded font-mono" placeholder="SKU">
                                    <div class="grid grid-cols-2 gap-3">
                                        <input type="number" :name="`variants[${index}][price]`" x-model="variant.price" required class="w-full bg-myli-card border border-myli-border text-white text-sm px-3 py-2 rounded font-mono" placeholder="Price">
                                        <input type="number" :name="`variants[${index}][stock]`" x-model="variant.stock" required class="w-full bg-myli-card border border-myli-border text-white text-sm px-3 py-2 rounded font-mono" placeholder="Stock">
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                    <button type="button" @click="variants.push({ sku: '', price: '', stock: '' })" class="mt-4 w-full py-2 border border-dashed border-zinc-700 text-zinc-400 text-xs font-mono">+ ADD UNIT</button>
                </div>

                <button type="submit" class="w-full bg-white text-black font-bold py-4 rounded-xl hover:bg-zinc-200 transition-all shadow-[0_0_20px_rgba(255,255,255,0.15)] font-mono text-lg flex items-center justify-center gap-2 group relative overflow-hidden">
                    <span class="relative z-10 text-sm">UPDATE PRODUCT_</span>
                </button>
            </div>
        </div>
    </div>
</form>

<style>
@keyframes scan-fast {
    from { top: -100%; }
    to { top: 100%; }
}
.animate-scan-fast {
    animation: scan-fast 1.5s linear infinite;
}
</style>
@endsection
