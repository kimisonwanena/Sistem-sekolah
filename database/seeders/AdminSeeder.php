<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Sekolah',
            'email' => 'admin@smpngoyage.sch.id',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'is_approved' => true,
        ]);

        echo "✅ Admin baru dibuat: admin@smpngoyage.sch.id / admin123\n";
    }
}
