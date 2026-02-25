<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Role;
use App\Models\UserProfile;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with(['roles', 'profile'])->where('id', '!=', auth()->id());

        // Fitur Search (Nama atau Email)
        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function ($cari) use ($search) {
                $cari->where('name', 'LIKE', "%{$search}%")
                    ->orWhere('email', 'LIKE', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(15);
        $allRoles = Role::all();

        return view('admin.users.index', compact('users', 'allRoles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'phone' => 'nullable|string',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'roles' => 'required|array'
        ]);

        DB::transaction(function () use ($request) {
            // 1. Simpan Data User Utama
            $user = User::create([
                'name' => $request->name,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'status_akun' => 'active',
            ]);

            // 2. Hubungkan Role
            $user->roles()->attach($request->roles);

            // 3. Handle Foto Profil
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('photos', 'public');
            }

            // 4. Simpan Data Profil
            UserProfile::create([
                'user_id' => $user->id,
                'phone' => $request->phone,
                'address' => $request->address,
                'photo' => $photoPath,
            ]);
        });

        return back()->with('success', 'IDENTITY_CREATED: NEW_USER_SYNCED');
    }

    public function update(Request $request, User $user)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $user->id,
            'phone' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'roles' => 'required|array'
        ]);

        DB::transaction(function () use ($request, $user) {
            // 1. Update Data User Utama
            $user->update([
                'name' => $request->name,
                'email' => $request->email,
            ]);

            if ($request->filled('password')) {
                $user->update(['password' => Hash::make($request->password)]);
            }

            // 2. Sync Role (Pivot)
            $user->roles()->sync($request->roles);

            // 3. Update Profil
            $profileData = [
                'phone' => $request->phone,
                'address' => $request->address,
            ];

            if ($request->hasFile('photo')) {
                // Hapus foto lama jika ada
                if ($user->profile && $user->profile->photo) {
                    Storage::disk('public')->delete($user->profile->photo);
                }
                $profileData['photo'] = $request->file('photo')->store('photos', 'public');
            }

            // Gunakan updateOrCreate untuk menjaga konsistensi data profil
            UserProfile::updateOrCreate(
                ['user_id' => $user->id],
                $profileData
            );
        });

        return back()->with('success', 'IDENTITY_RECALIBRATED: DATABASE_UPDATED');
    }

    public function updateStatus(Request $request, User $user)
    {
        $request->validate(['status_akun' => 'required|in:active,inactive,blocked']);
        $user->update(['status_akun' => $request->status_akun]);
        return back()->with('success', 'ACCESS_STATUS_RECONFIGURED');
    }

    public function destroy(User $user)
    {
        // Proteksi Admin
        if ($user->roles()->where('name', 'admin')->exists()) {
            return back()->with('error', 'CRITICAL_ERROR: PROTECTED_ADMIN_ACCOUNT');
        }

        DB::transaction(function () use ($user) {
            // Hapus foto fisik jika ada
            if ($user->profile && $user->profile->photo) {
                Storage::disk('public')->delete($user->profile->photo);
            }
            $user->delete(); // Ini juga akan menghapus profile jika cascade diset di database
        });

        return back()->with('success', 'IDENTITY_PURGED_FROM_CORE');
    }
}
