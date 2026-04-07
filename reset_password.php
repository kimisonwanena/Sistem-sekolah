<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$user = User::where('email', 'admin@smpnkutime.sch.id')->first();
if ($user) {
    $user->password = Hash::make('admin123');
    $user->save();
    echo "Password admin berhasil di reset!\n";
    echo "Email: admin@smpnkutime.sch.id\n";
    echo "Password baru: admin123\n";
} else {
    echo "User tidak ditemukan!\n";
}
