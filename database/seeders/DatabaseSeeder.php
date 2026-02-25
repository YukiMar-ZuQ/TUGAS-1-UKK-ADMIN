<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\UserProfile;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. Buat Role (Berdasarkan Schema Role)
        // Kita buat role 'admin' dan 'customer' sebagai dasar
        $roleAdmin = Role::create(['name' => 'admin']);
        $roleCustomer = Role::create(['name' => 'customer']);

        // 2. Buat Akun Admin Utama
        $admin = User::create([
            'name' => 'Super Admin MyLi',
            'email' => 'admin@myli.id', // Sesuai desain login
            'password' => Hash::make('password'), // Password default
            'status_akun' => 'active', // PENTING: LoginController mengecek status ini
            'email_verified_at' => now(),
        ]);

        // 3. Hubungkan User dengan Role (Tabel Pivot user_roles)
        // Menggunakan relasi belongsToMany yang ada di User model
        $admin->roles()->attach($roleAdmin->id);

        // 4. Buat Profil Dummy (Opsional, tapi bagus untuk kelengkapan data)
        UserProfile::create([
            'user_id' => $admin->id,
            'phone' => '081299998888',
            'address' => 'MyLi Tech HQ, Jakarta',
            'photo' => null,
        ]);

        // (Opsional) Buat 1 akun Customer untuk testing nanti
        $customer = User::create([
            'name' => 'Test Customer',
            'email' => 'user@myli.id',
            'password' => Hash::make('password'),
            'status_akun' => 'active',
            'email_verified_at' => now(),
        ]);
        $customer->roles()->attach($roleCustomer->id);
        UserProfile::create([
            'user_id' => $customer->id,
            'phone' => '081277776666',
            'address' => 'Jl. Teknologi No. 10',
        ]);
    }
}
