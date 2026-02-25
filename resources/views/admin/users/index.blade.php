@extends('layouts.admin')

@section('title', 'User Access Control')

@section('content')
<div x-data="{
    // State Control
    deleteModalOpen: false,
    deleteUrl: '',
    deleteItemName: '',
    formModalOpen: false,
    formUrl: '',
    formTitle: '',
    isEdit: false,
    detailModalOpen: false,

    // Form & Detail Data
    activeUser: {},
    userName: '',
    userEmail: '',
    userPhone: '',
    userAddress: '',
    userRoles: [],
    imageUrl: null,

    openCreate() {
        this.isEdit = false;
        this.formTitle = 'CREATE_NEW_IDENTITY';
        this.formUrl = '{{ route('admin.users.store') }}';
        this.userName = ''; this.userEmail = ''; this.userPhone = '';
        this.userAddress = ''; this.userRoles = []; this.imageUrl = null;
        this.formModalOpen = true;
    },

    openEdit(user) {
        this.isEdit = true;
        this.formTitle = 'UPDATE_IDENTITY_CORE';
        this.formUrl = `/admin/users/${user.id}`;
        this.userName = user.name;
        this.userEmail = user.email;
        this.userPhone = user.profile?.phone || '';
        this.userAddress = user.profile?.address || '';
        this.userRoles = user.roles.map(r => r.id);
        this.imageUrl = user.profile?.photo ? `/storage/${user.profile.photo}` : null;
        this.formModalOpen = true;
    },

    openDetail(user) {
        this.activeUser = user;
        this.detailModalOpen = true;
    },

    confirmDelete(url, name) {
        this.deleteUrl = url;
        this.deleteItemName = name;
        this.deleteModalOpen = true;
    }
}">

    <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
        <div>
            <h2 class="text-2xl font-bold text-white tracking-tight">User Access Control</h2>
            <p class="text-zinc-500 font-mono text-sm mt-1">// IDENTITY_AND_ACCESS_MANAGEMENT</p>
        </div>

        <div class="flex items-center gap-3">
            <form action="{{ route('admin.users.index') }}" method="GET" class="relative group">
                <input type="text" name="search" placeholder="Search Identity..." value="{{ request('search') }}" class="bg-myli-card border border-myli-border text-white text-xs font-mono rounded-lg pl-10 pr-4 py-2.5 focus:border-blue-500 outline-none transition-all w-64">
                <svg class="w-4 h-4 text-zinc-500 absolute left-3 top-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" stroke-width="2" stroke-linecap="round"></path>
                </svg>
            </form>
            <button @click="openCreate()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2.5 rounded-lg font-mono text-xs transition-all flex items-center gap-2">
                <span>+</span> ADD_USER
            </button>
        </div>
    </div>

    @if ($errors->any())
    <div class="mb-6 bg-red-900/20 border border-red-800 text-red-400 px-4 py-3 rounded-lg text-sm font-mono">
        <ul class="list-disc list-inside">@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
    </div>
    @endif
    @if (session('success'))
    <div class="mb-6 bg-green-900/20 border border-green-800 text-green-400 px-4 py-3 rounded-lg text-sm font-mono flex items-center gap-2 animate-pulse">
        <span class="w-2 h-2 bg-green-500 rounded-full"></span> {{ session('success') }}
    </div>
    @endif

    <div class="bg-myli-card border border-myli-border rounded-xl relative text-white min-h-[500px]">
        <div class="h-0.5 w-full bg-gradient-to-r from-transparent via-orange-500 to-transparent opacity-30"></div>
        <div class="overflow-visible">
            <table class="w-full text-left text-sm">
                <thead class="bg-[#050505] font-mono text-[10px] uppercase text-zinc-500 tracking-[0.15em]">
                    <tr>
                        <th class="px-6 py-4">Identity</th>
                        <th class="px-6 py-4">Role</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Operation</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-myli-border">
                    @foreach($users as $user)
                    <tr class="hover:bg-white/5 transition-colors group">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-4">
                                <div class="w-10 h-10 rounded-lg bg-zinc-900 border border-zinc-800 overflow-hidden">
                                    @if($user->profile?->photo)
                                    <img src="{{ asset('storage/'.$user->profile->photo) }}" class="w-full h-full object-cover">
                                    @else
                                    <div class="w-full h-full flex items-center justify-center text-[10px] text-zinc-700 font-mono">VOID</div>
                                    @endif
                                </div>
                                <div>
                                    <div class="font-bold text-zinc-100">{{ $user->name }}</div>
                                    <div class="text-[10px] text-zinc-500 font-mono italic">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex gap-1">
                                @foreach($user->roles as $role)
                                <span class="px-2 py-0.5 rounded border border-blue-500/30 text-[9px] font-mono bg-blue-500/10 text-blue-400 tracking-tighter">{{ $role->name }}</span>
                                @endforeach
                            </div>
                        </td>
                        <td class="px-6 py-4 overflow-visible">
                            <div x-data="{ open: false }" class="relative">
                                <button @click="open = !open" @click.away="open = false" class="flex items-center justify-between gap-2 px-3 py-1.5 rounded-lg bg-zinc-900 border border-zinc-800 min-w-[120px] hover:border-zinc-600 transition-all group">

                                    <div class="flex items-center gap-2">
                                        <span class="w-1 h-1 rounded-full {{ $user->status_akun == 'active' ? 'bg-green-500 shadow-[0_0_5px_#22c55e]' : ($user->status_akun == 'blocked' ? 'bg-red-500 shadow-[0_0_5px_#ef4444]' : 'bg-yellow-500') }}"></span>
                                        <span class="text-[9px] font-mono uppercase {{ $user->status_akun == 'active' ? 'text-green-500' : ($user->status_akun == 'blocked' ? 'text-red-500' : 'text-yellow-500') }}">
                                            {{ $user->status_akun }}
                                        </span>
                                    </div>

                                    <svg class="w-3 h-3 text-zinc-600 transition-transform duration-300" :class="open ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </button>

                                <div x-show="open" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 scale-95" x-transition:enter-end="opacity-100 scale-100" class="absolute left-0 mt-2 w-32 rounded-xl bg-[#0a0a0a] border border-zinc-800 shadow-2xl z-[100] p-1 space-y-0.5">

                                    @foreach(['active', 'inactive', 'blocked'] as $st)
                                    <form action="{{ route('admin.users.updateStatus', $user->id) }}" method="POST">
                                        @csrf @method('PATCH')
                                        <input type="hidden" name="status_akun" value="{{ $st }}">
                                        <button type="submit" class="w-full text-left px-3 py-2 rounded-lg hover:bg-white/5 text-[9px] font-mono uppercase {{ $user->status_akun == $st ? 'text-white bg-white/5' : 'text-zinc-500 hover:text-white' }} transition-colors">
                                            {{ $st }}
                                        </button>
                                    </form>
                                    @endforeach
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end gap-2 opacity-0 group-hover:opacity-100 transition-opacity">
                                <button @click="openDetail({{ $user->load(['roles', 'profile'])->toJson() }})" class="inline-flex items-center justify-center bg-zinc-900 border border-zinc-800 text-zinc-400 px-3 py-1.5 rounded-lg hover:bg-white hover:text-black hover:border-white transition-all font-mono text-[10px] group/btn">
                                    <svg class="w-3 h-3 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" stroke-width="2" />
                                        <path d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" stroke-width="2" /></svg>
                                    VIEW_SPEC_
                                </button>

                                <button @click="openEdit({{ $user->load(['roles', 'profile'])->toJson() }})" class="p-2 text-zinc-500 hover:text-blue-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z" stroke-width="2"></path>
                                    </svg></button>

                                @if(!$user->roles->contains('name', 'admin'))
                                <button @click="confirmDelete('{{ route('admin.users.destroy', $user->id) }}', '{{ $user->name }}')" class="p-2 text-zinc-500 hover:text-red-500"><svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" stroke-width="2"></path>
                                    </svg></button>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div x-show="detailModalOpen" style="display:none" class="fixed inset-0 z-[140] flex items-center justify-center p-4 bg-black/90 backdrop-blur-md" x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100">

        <div @click.away="detailModalOpen = false" class="bg-myli-card border border-myli-border rounded-2xl w-full max-w-2xl overflow-hidden shadow-2xl relative">

            <div class="h-1 w-full bg-gradient-to-r from-blue-600 via-blue-400 to-blue-600"></div>

            <div class="flex flex-col md:flex-row">
                <div class="w-full md:w-2/5 bg-[#050505] p-8 flex flex-col items-center justify-center border-b md:border-b-0 md:border-r border-myli-border">
                    <div class="relative group">
                        <div class="absolute -inset-1 bg-gradient-to-tr from-blue-600 to-purple-600 rounded-2xl blur opacity-20"></div>

                        <div class="relative w-32 h-32 rounded-2xl bg-zinc-900 border border-zinc-800 overflow-hidden p-1">
                            <template x-if="activeUser.profile?.photo">
                                <img :src="'/storage/' + activeUser.profile.photo" class="w-full h-full object-cover rounded-xl shadow-2xl">
                            </template>
                            <template x-if="!activeUser.profile?.photo">
                                <div class="w-full h-full flex items-center justify-center text-[10px] text-zinc-700 font-mono tracking-tighter uppercase text-center p-4">
                                    No_Profile_Image_Detected
                                </div>
                            </template>
                        </div>
                    </div>

                    <div class="mt-6 text-center">
                        <span class="px-3 py-1 rounded-full border border-zinc-800 bg-zinc-900 text-[10px] font-mono text-zinc-400 uppercase tracking-widest" x-text="activeUser.roles?.[0]?.name || 'User'"></span>
                    </div>
                </div>

                <div class="w-full md:w-3/5 p-8 relative">
                    <div class="flex justify-between items-start mb-6">
                        <div>
                            <h3 class="text-xl font-bold text-white tracking-tight uppercase italic" x-text="activeUser.name"></h3>
                            <p class="text-[10px] font-mono text-blue-500 mt-1 tracking-[0.2em] animate-pulse">// ACCESS_GRANTED_SPEC_</p>
                        </div>
                        <button @click="detailModalOpen = false" class="text-zinc-600 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <div class="space-y-5 font-mono">
                        <div class="group">
                            <label class="text-[9px] text-zinc-600 uppercase tracking-widest block mb-1">Electronic_Mail</label>
                            <p class="text-xs text-white bg-zinc-900/50 p-2 rounded border border-zinc-800/50 group-hover:border-zinc-700 transition-colors" x-text="activeUser.email"></p>
                        </div>

                        <div class="group">
                            <label class="text-[9px] text-zinc-600 uppercase tracking-widest block mb-1">Communication_Line</label>
                            <p class="text-xs text-white bg-zinc-900/50 p-2 rounded border border-zinc-800/50 group-hover:border-zinc-700 transition-colors" x-text="activeUser.profile?.phone || 'UNREGISTERED'"></p>
                        </div>

                        <div class="group">
                            <label class="text-[9px] text-zinc-600 uppercase tracking-widest block mb-1">Base_Operations (Address)</label>
                            <div class="text-[11px] text-zinc-400 leading-relaxed bg-zinc-900/50 p-2 rounded border border-zinc-800/50 group-hover:border-zinc-700 transition-colors italic">
                                <span x-text="activeUser.profile?.address || 'NO_PHYSICAL_DATA_FOUND_IN_CORE'"></span>
                            </div>
                        </div>

                        <div class="flex justify-between items-center pt-2">
                            <div class="text-left">
                                <label class="text-[9px] text-zinc-600 uppercase tracking-widest block">System_Registry</label>
                                <span class="text-[10px] text-zinc-300" x-text="new Date(activeUser.created_at).toLocaleDateString('id-ID', { year: 'numeric', month: 'long', day: 'numeric' })"></span>
                            </div>
                            <div class="text-right">
                                <label class="text-[9px] text-zinc-600 uppercase tracking-widest block">Status</label>
                                <span class="text-[10px] font-bold uppercase" :class="activeUser.status_akun === 'active' ? 'text-green-500' : 'text-red-500'" x-text="activeUser.status_akun"></span>
                            </div>
                        </div>
                    </div>

                    <div class="absolute bottom-4 right-4 opacity-5 pointer-events-none">
                        <svg class="w-16 h-16 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 1L3 5v6c0 5.55 3.84 10.74 9 12 5.16-1.26 9-6.45 9-12V5l-9-4zm0 10.5h7c-.47 4.07-3.02 7.67-7 8.86V11.5H5V6.3l7-3.11v8.31z" /></svg>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div x-show="formModalOpen" style="display:none" class="fixed inset-0 z-[120] flex items-center justify-center p-4 bg-black/90 backdrop-blur-md">
        <div @click.away="formModalOpen = false" class="bg-myli-card border border-myli-border rounded-2xl w-full max-w-3xl overflow-hidden shadow-2xl relative">
            <div class="absolute top-0 left-0 w-full h-1 bg-blue-600"></div>
            <form :action="formUrl" method="POST" enctype="multipart/form-data" class="flex flex-col md:flex-row h-full">
                @csrf
                <template x-if="isEdit"><input type="hidden" name="_method" value="PATCH"></template>

                <div class="w-full md:w-1/3 bg-[#050505] p-8 border-b md:border-b-0 md:border-r border-myli-border flex flex-col items-center">
                    <h3 class="text-[10px] font-mono text-zinc-600 uppercase mb-6 self-start tracking-widest">// MEDIA_PORT</h3>
                    <div class="relative group w-32 h-32 mb-6">
                        <div class="w-full h-full rounded-2xl border-2 border-dashed border-zinc-800 overflow-hidden flex items-center justify-center bg-zinc-900 group-hover:border-blue-500 transition-all">
                            <template x-if="!imageUrl">
                                <svg class="w-8 h-8 text-zinc-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 4v16m8-8H4" stroke-width="1"></path>
                                </svg>
                            </template>
                            <template x-if="imageUrl">
                                <img :src="imageUrl" class="w-full h-full object-cover">
                            </template>
                        </div>
                        <input type="file" name="photo" class="absolute inset-0 w-full h-full opacity-0 cursor-pointer" @change="imageUrl = URL.createObjectURL($event.target.files[0])">
                    </div>
                </div>

                <div class="w-full md:w-2/3 p-8 space-y-4">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-xs font-mono font-bold text-white tracking-widest uppercase" x-text="formTitle"></h3>
                        <button type="button" @click="formModalOpen = false" class="text-zinc-600 hover:text-white">&times;</button>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-mono text-zinc-500 uppercase">Identity_Name</label>
                            <input type="text" name="name" x-model="userName" required class="w-full bg-[#050505] border-zinc-800 rounded-lg text-sm text-white focus:border-blue-500 outline-none p-2.5">
                        </div>
                        <div class="space-y-1">
                            <label class="text-[10px] font-mono text-zinc-500 uppercase">Email_Gate</label>
                            <input type="email" name="email" x-model="userEmail" required class="w-full bg-[#050505] border-zinc-800 rounded-lg text-sm text-white focus:border-blue-500 outline-none p-2.5">
                        </div>
                    </div>
                    <div class="grid grid-cols-2 gap-4">
                        <div class="space-y-1">
                            <label class="text-[10px] font-mono text-zinc-500 uppercase">Phone_Line</label>
                            <input type="text" name="phone" x-model="userPhone" class="w-full bg-[#050505] border-zinc-800 rounded-lg text-sm text-white focus:border-blue-500 outline-none p-2.5">
                        </div>
                        <div class="space-y-1 text-white">
                            <label class="text-[10px] font-mono text-zinc-500 uppercase block mb-1">Access_Roles</label>
                            <div class="flex gap-3 items-center mt-2">
                                @foreach($allRoles as $role)
                                <label class="flex items-center gap-1.5 cursor-pointer">
                                    <input type="checkbox" name="roles[]" value="{{ $role->id }}" :checked="userRoles.includes({{ $role->id }})" class="rounded bg-zinc-900 border-zinc-800 text-blue-600 focus:ring-0">
                                    <span class="text-[10px] font-mono text-zinc-500 uppercase">{{ $role->name }}</span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-mono text-zinc-500 uppercase">Physical_Address</label>
                        <textarea name="address" x-model="userAddress" rows="2" class="w-full bg-[#050505] border-zinc-800 rounded-lg text-sm text-white focus:border-blue-500 outline-none p-2.5"></textarea>
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-mono text-zinc-500 uppercase">Encryption_Secret (Password)</label>
                        <input type="password" name="password" :required="!isEdit" class="w-full bg-[#050505] border-zinc-800 rounded-lg text-sm text-white focus:border-blue-500 outline-none p-2.5" :placeholder="isEdit ? '// UNCHANGED' : 'Set identity password'">
                    </div>
                    <div class="pt-6">
                        <button type="submit" class="w-full bg-white text-black font-mono font-bold py-3 rounded-xl hover:bg-zinc-200 transition-all text-[10px] uppercase">Execute_Recalibration</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div x-show="deleteModalOpen" style="display:none" class="fixed inset-0 z-[150] flex items-center justify-center p-4 bg-black/90 backdrop-blur-md">
        <div @click.away="deleteModalOpen = false" class="bg-myli-card border border-red-900/50 rounded-2xl w-full max-w-sm overflow-hidden shadow-2xl relative">
            <div class="h-1 w-full bg-red-600 animate-pulse"></div>
            <div class="p-8 text-center">
                <div class="mx-auto flex items-center justify-center h-12 w-12 rounded-full bg-red-900/20 mb-4 border border-red-500/30">
                    <svg class="h-6 w-6 text-red-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" stroke-width="2" /></svg>
                </div>
                <h3 class="text-lg font-bold text-white mb-2 uppercase italic tracking-tighter">Purge_Warning</h3>
                <p class="text-zinc-500 text-[10px] font-mono mb-6 uppercase tracking-widest">// Terminating identity:<br><span class="text-white" x-text="deleteItemName"></span></p>
                <div class="flex gap-3">
                    <button @click="deleteModalOpen = false" class="flex-1 py-2 text-zinc-500 font-mono text-[9px] uppercase">Cancel</button>
                    <form :action="deleteUrl" method="POST" class="flex-1">
                        @csrf @method('DELETE')
                        <button type="submit" class="w-full py-2 bg-red-600 text-white font-bold rounded-lg font-mono text-[9px] uppercase">Confirm_Purge</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
