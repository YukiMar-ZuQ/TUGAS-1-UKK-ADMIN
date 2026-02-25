@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
    <div x-data="{
            // STATE: Create/Edit Modal
            showModal: false,
            editMode: false,
            categoryName: '',
            actionUrl: '',
            method: 'POST',

            // STATE: Delete Modal
            deleteModalOpen: false,
            deleteUrl: '',
            deleteItemName: '',

            // FUNGSI: Buka Create Modal
            openCreateModal() {
                this.showModal = true;
                this.editMode = false;
                this.categoryName = '';
                this.actionUrl = '{{ route('admin.categories.store') }}';
                this.method = 'POST';
            },

            // FUNGSI: Buka Edit Modal
            openEditModal(id, name) {
                this.showModal = true;
                this.editMode = true;
                this.categoryName = name;
                // Hack URL untuk update
                this.actionUrl = '{{ route('admin.categories.update', ':id') }}'.replace(':id', id);
                this.method = 'PUT';
            },

            // FUNGSI: Buka Delete Modal
            openDeleteModal(url, name) {
                this.deleteUrl = url;
                this.deleteItemName = name;
                this.deleteModalOpen = true;
            }
         }">

        <div class="flex flex-col md:flex-row md:items-center justify-between mb-8">
            <div>
                <h2 class="text-2xl font-bold text-white tracking-tight">Category Structure</h2>
                <p class="text-zinc-500 font-mono text-sm mt-1">// CLASSIFICATION PROTOCOLS</p>
            </div>
            <div class="mt-4 md:mt-0">
                <button @click="openCreateModal()"
                    class="bg-white text-black font-mono text-sm font-bold px-4 py-2 rounded-lg hover:bg-zinc-200 transition-all shadow-[0_0_15px_rgba(255,255,255,0.2)] flex items-center gap-2">
                    <span>+</span> NEW CLASS
                </button>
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
            <div class="h-0.5 w-full bg-gradient-to-r from-transparent via-purple-600 to-transparent opacity-50"></div>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="bg-[#050505] font-mono text-xs uppercase text-zinc-500 tracking-wider">
                        <tr>
                            <th class="px-6 py-4">Category Name</th>
                            <th class="px-6 py-4">Slug (System ID)</th>
                            <th class="px-6 py-4">Total Units</th>
                            <th class="px-6 py-4 text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-myli-border text-zinc-300">
                        @forelse($categories as $category)
                        <tr class="hover:bg-white/5 transition-colors group">
                            <td class="px-6 py-4 font-bold text-white">{{ $category->name }}</td>
                            <td class="px-6 py-4 font-mono text-xs text-zinc-500">{{ $category->slug }}</td>
                            <td class="px-6 py-4 font-mono">
                                <span class="bg-zinc-800 text-zinc-300 px-2 py-1 rounded text-xs border border-zinc-700">
                                    {{ $category->products_count }} ITEMS
                                </span>
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                    <button @click="openEditModal({{ $category->id }}, '{{ $category->name }}')"
                                        class="p-2 rounded-lg hover:bg-zinc-800 text-zinc-400 hover:text-white transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                                    </button>

                                    <button @click="openDeleteModal('{{ route('admin.categories.destroy', $category->id) }}', '{{ $category->name }}')"
                                        class="p-2 rounded-lg hover:bg-red-900/20 text-zinc-400 hover:text-red-500 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-zinc-500 font-mono">
                                // NO PROTOCOLS DEFINED_<br>
                                <span class="text-xs">Create a new category to begin classification.</span>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
             <div class="px-6 py-4 border-t border-myli-border bg-[#050505]">
                {{ $categories->links() }}
            </div>
        </div>

        <div x-show="showModal"
            style="display: none;"
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/80 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">

            <div @click.away="showModal = false"
                 class="bg-myli-card border border-myli-border rounded-xl shadow-2xl w-full max-w-md overflow-hidden relative"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-95 translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-end="opacity-0 scale-95 translate-y-4">

                <div class="h-1 w-full bg-gradient-to-r from-blue-500 to-purple-600"></div>

                <div class="p-6">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-white flex items-center gap-2">
                            <span x-text="editMode ? 'RE-CALIBRATE CLASS' : 'INITIALIZE CLASS'"></span>
                        </h3>
                        <button @click="showModal = false" class="text-zinc-500 hover:text-white transition-colors">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                        </button>
                    </div>

                    <form :action="actionUrl" method="POST">
                        @csrf
                        <input type="hidden" name="_method" :value="editMode ? 'PUT' : 'POST'">

                        <div class="space-y-4">
                            <div>
                                <label class="block text-xs font-mono text-zinc-500 uppercase mb-1">Category Name</label>
                                <input type="text" name="name" x-model="categoryName" required autofocus
                                    class="w-full bg-[#050505] border border-myli-border text-white px-4 py-3 rounded-lg focus:outline-none focus:border-white focus:ring-0 transition-all font-bold placeholder-zinc-700"
                                    placeholder="e.g. Gaming Laptops">
                                <p class="text-[10px] text-zinc-600 mt-1 font-mono">Slug will be generated automatically via system.</p>
                            </div>
                        </div>

                        <div class="mt-8 flex gap-3">
                            <button type="button" @click="showModal = false"
                                class="flex-1 py-3 border border-zinc-700 text-zinc-400 rounded-lg hover:text-white hover:border-white transition-colors font-mono text-xs">
                                CANCEL
                            </button>
                            <button type="submit"
                                class="flex-1 py-3 bg-white text-black font-bold rounded-lg hover:bg-zinc-200 transition-colors shadow-[0_0_15px_rgba(255,255,255,0.1)] font-mono text-xs">
                                <span x-text="editMode ? 'UPDATE SYSTEM' : 'SAVE DATA'"></span>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div x-show="deleteModalOpen"
             style="display: none;"
             class="fixed inset-0 z-50 flex items-center justify-center bg-black/90 backdrop-blur-sm"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0">

            <div @click.away="deleteModalOpen = false"
                 class="bg-myli-card border border-red-900/50 rounded-xl shadow-[0_0_50px_rgba(220,38,38,0.2)] w-full max-w-sm overflow-hidden relative"
                 x-transition:enter="transition ease-out duration-300"
                 x-transition:enter-start="opacity-0 scale-90 translate-y-4"
                 x-transition:enter-end="opacity-100 scale-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-200"
                 x-transition:leave-end="opacity-0 scale-90 translate-y-4">

                <div class="h-1 w-full bg-gradient-to-r from-red-600 via-red-500 to-red-600 animate-pulse"></div>

                <div class="p-6 text-center">
                    <div class="mx-auto flex items-center justify-center h-16 w-16 rounded-full bg-red-900/20 mb-6 border border-red-500/30">
                        <svg class="h-8 w-8 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
                        </svg>
                    </div>

                    <h3 class="text-xl font-bold text-white mb-2 tracking-tight">SYSTEM WARNING</h3>
                    <p class="text-zinc-400 text-sm mb-6">
                        Are you sure you want to delete category <br>
                        <span class="text-white font-mono bg-zinc-800 px-1 rounded" x-text="deleteItemName"></span>?
                        <br>
                        <span class="text-red-400 text-xs mt-2 block font-mono"> // THIS WILL AFFECT LINKED PRODUCTS</span>
                    </p>

                    <div class="flex gap-3">
                        <button @click="deleteModalOpen = false"
                            class="flex-1 py-3 border border-zinc-700 text-zinc-400 rounded-lg hover:text-white hover:border-white transition-colors font-mono text-xs">
                            CANCEL
                        </button>
                        <form :action="deleteUrl" method="POST" class="flex-1">
                            @csrf @method('DELETE')
                            <button type="submit"
                                class="w-full py-3 bg-red-600 text-white font-bold rounded-lg hover:bg-red-700 transition-all shadow-[0_0_15px_rgba(220,38,38,0.4)] font-mono text-xs flex items-center justify-center gap-2">
                                CONFIRM DELETE
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
