@extends('layouts.admin')

@section('title', 'Initialize New Product')

@section('content')
<div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
    <div>
        <h2 class="text-2xl font-bold text-white tracking-tight">Initialize New Unit</h2>
        <p class="text-zinc-500 font-mono text-sm mt-1">// COMMAND: CREATE_PRODUCT_SEQUENCE</p>
    </div>
    <div class="mt-4 md:mt-0">
        <a href="{{ route('admin.products.index') }}" class="text-zinc-400 hover:text-white font-mono text-sm flex items-center gap-2 transition-colors">
            <span class="text-lg">←</span> TERMINATE_AND_BACK
        </a>
    </div>
</div>

@if ($errors->any())
<div class="mb-6 bg-red-900/20 border border-red-800 text-red-400 px-4 py-3 rounded-lg text-sm font-mono">
    <p class="font-bold mb-1">SYSTEM_ERROR_LOG:</p>
    <ul class="list-disc list-inside">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

        <div class="lg:col-span-2 space-y-6">

            <div class="bg-myli-card border border-myli-border rounded-xl p-6 relative overflow-hidden">
                <div class="absolute top-0 left-0 w-1 h-full bg-blue-600"></div>
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-blue-600 rounded-full animate-pulse"></span> Primary Data
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-mono text-zinc-500 uppercase mb-1 tracking-widest">Product Name</label>
                        <input type="text" name="name" value="{{ old('name') }}" required
                               class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:outline-none focus:border-white focus:ring-1 focus:ring-white/20 transition-all placeholder-zinc-800"
                               placeholder="ENTER_UNIT_NAME...">
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-mono text-zinc-500 uppercase mb-1 tracking-widest">Category</label>
                            <select name="category_id" required class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:outline-none focus:border-white transition-all appearance-none cursor-pointer">
                                <option value="" class="text-zinc-700">SELECT_CATEGORY_</option>
                                @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="block text-xs font-mono text-zinc-500 uppercase mb-1 tracking-widest">Visibility</label>
                            <select name="status" required class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:outline-none focus:border-white transition-all appearance-none cursor-pointer">
                                <option value="active" selected>ONLINE (ACTIVE)</option>
                                <option value="inactive">OFFLINE (INACTIVE)</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-mono text-zinc-500 uppercase mb-1 tracking-widest">Description</label>
                        <textarea name="description" rows="4"
                                  class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:outline-none focus:border-white transition-all placeholder-zinc-800"
                                  placeholder="DATA_INPUT: SPECIFICATIONS, DETAILS, ETC...">{{ old('description') }}</textarea>
                    </div>
                </div>
            </div>

            <div class="bg-myli-card border border-myli-border rounded-xl p-6 relative overflow-hidden"
                 x-data="{
                    isDropping: false,
                    imageUrl: null
                 }">
                <div class="absolute top-0 left-0 w-1 h-full bg-purple-600 shadow-[0_0_15px_rgba(147,51,234,0.5)]"></div>
                <h3 class="text-lg font-bold text-white mb-4 flex items-center gap-2">
                    <span class="w-2 h-2 bg-purple-600 rounded-full"></span> Visual Input
                </h3>

                <div
                    class="border-2 border-dashed rounded-xl p-10 text-center transition-all relative min-h-[250px] flex items-center justify-center overflow-hidden"
                    :class="isDropping ? 'border-purple-500 bg-purple-500/10 scale-[1.01] shadow-[0_0_30px_rgba(147,51,234,0.1)]' : 'border-myli-border hover:border-zinc-500'"
                    @dragover.prevent="isDropping = true"
                    @dragleave.prevent="isDropping = false"
                    @drop.prevent="isDropping = false; const file = $event.dataTransfer.files[0]; if (file) { imageUrl = URL.createObjectURL(file); $refs.fileInput.files = $event.dataTransfer.files }"
                >
                    <input type="file" name="image" x-ref="fileInput" accept="image/*"
                           class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" required
                           @change="const file = $event.target.files[0]; if (file) { imageUrl = URL.createObjectURL(file) }">

                    <div class="space-y-4" x-show="!imageUrl">
                        <div class="relative mx-auto w-16 h-16">
                            <svg class="w-16 h-16 text-zinc-700" :class="isDropping ? 'text-purple-500 animate-pulse' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="font-mono">
                            <p class="text-sm text-zinc-400"><span class="text-white">UPLOAD_MEDIA</span> OR DRAG_AND_DROP</p>
                            <p class="text-[10px] text-zinc-600 mt-2">LIMIT: 2MB // JPG, PNG, WEBP</p>
                        </div>
                    </div>

                    <div x-show="imageUrl" x-cloak class="relative z-0 group">
                        <img :src="imageUrl" class="max-h-60 rounded-lg shadow-2xl border border-white/10 object-contain">
                        <div class="absolute inset-0 bg-gradient-to-t from-black/60 to-transparent opacity-0 group-hover:opacity-100 transition-opacity flex items-end justify-center pb-4">
                            <p class="text-xs font-mono text-white">CHANGE_FILE_</p>
                        </div>
                    </div>

                    <div x-show="isDropping" class="absolute inset-0 pointer-events-none z-0">
                        <div class="absolute inset-0 bg-gradient-to-b from-purple-500/20 via-transparent to-transparent h-20 w-full animate-scan-fast"></div>
                    </div>
                </div>
            </div>
        </div>

        <div class="lg:col-span-1" x-data="{
            showVariants: {{ old('variants') ? 'true' : 'false' }},
            variants: {{ old('variants') ? json_encode(old('variants')) : '[{ sku: \'\', price: \'\', stock: \'\' }]' }}
         }">

            <div class="sticky top-6 space-y-4">
                <div class="bg-myli-card border border-myli-border rounded-xl p-1 shadow-lg">
                    <button type="button" @click="showVariants = !showVariants"
                            class="w-full py-3 px-4 rounded-lg font-mono text-sm font-bold flex items-center justify-between transition-all duration-300"
                            :class="showVariants ? 'bg-white text-black' : 'bg-transparent text-zinc-500 hover:text-white'">
                        <span class="flex items-center gap-2">
                            <svg class="w-4 h-4 transition-transform duration-500" :class="showVariants ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                            <span x-text="showVariants ? 'VARIANTS: ENABLED' : 'VARIANTS: DISABLED'"></span>
                        </span>
                        <div class="w-1.5 h-1.5 rounded-full" :class="showVariants ? 'bg-green-500 animate-pulse' : 'bg-zinc-800'"></div>
                    </button>
                </div>

                <div x-show="showVariants"
                     x-transition:enter="transition ease-out duration-300"
                     x-transition:enter-start="opacity-0 -translate-y-2"
                     class="bg-myli-card border border-myli-border rounded-xl p-6 relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-green-500"></div>

                    <div class="space-y-4">
                        <template x-for="(variant, index) in variants" :key="index">
                            <div class="bg-[#050505] p-4 rounded-lg border border-myli-border relative group/item">
                                <button type="button" @click="variants.splice(index, 1)" x-show="variants.length > 1"
                                        class="absolute top-2 right-2 text-zinc-600 hover:text-red-500 transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                                </button>

                                <div class="space-y-3 mt-1">
                                    <div>
                                        <label class="text-[10px] font-mono text-zinc-600 uppercase">SKU_CODE</label>
                                        <input type="text" :name="`variants[${index}][sku]`" x-model="variant.sku" required
                                               class="w-full bg-transparent border-b border-zinc-800 text-white text-sm py-1 focus:outline-none focus:border-green-500 transition-colors font-mono" placeholder="MYL-REF-XXX">
                                    </div>
                                    <div class="grid grid-cols-2 gap-3">
                                        <div>
                                            <label class="text-[10px] font-mono text-zinc-600 uppercase">Price</label>
                                            <input type="number" :name="`variants[${index}][price]`" x-model="variant.price" required
                                                   class="w-full bg-transparent border-b border-zinc-800 text-white text-sm py-1 focus:outline-none focus:border-green-500 transition-colors font-mono" placeholder="0">
                                        </div>
                                        <div>
                                            <label class="text-[10px] font-mono text-zinc-600 uppercase">Stock</label>
                                            <input type="number" :name="`variants[${index}][stock]`" x-model="variant.stock" required
                                                   class="w-full bg-transparent border-b border-zinc-800 text-white text-sm py-1 focus:outline-none focus:border-green-500 transition-colors font-mono" placeholder="0">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>

                    <button type="button" @click="variants.push({ sku: '', price: '', stock: '' })"
                            class="mt-4 w-full py-2 border border-dashed border-zinc-800 text-zinc-500 hover:text-white hover:border-zinc-500 rounded-lg text-[10px] font-mono transition-all">
                        + APPEND_NEW_VARIANT
                    </button>
                </div>

                <button type="submit"
                        class="w-full bg-white text-black font-bold py-4 rounded-xl hover:bg-zinc-200 transition-all shadow-[0_0_25px_rgba(255,255,255,0.1)] font-mono flex items-center justify-center gap-3 group">
                    <span>INITIALIZE_UNIT</span>
                    <svg class="w-5 h-5 group-hover:translate-x-1 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                </button>
            </div>
        </div>

    </div>
</form>

<style>
@keyframes scan-fast {
    0% { transform: translateY(-100%); }
    100% { transform: translateY(400%); }
}
.animate-scan-fast {
    animation: scan-fast 2s linear infinite;
}
[x-cloak] { display: none !important; }
</style>
@endsection
