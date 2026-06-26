<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            RoleSeeder::class,
        ]);

        // ambil role admin
        $role = DB::table('roles')
            ->where('role_name', 'Admin')
            ->first();

        if (!$role) {
            throw new \Exception('Role Admin tidak ditemukan di tabel roles');
        }

        // buat / update user admin
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'role_id' => $role->id,
                'name' => 'Admin System',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('admin123'),
                'status' => 'aktif',
            ]
        );
    }
}