<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Support\Facades\Log;

class SiswaLinkSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Log::info('=== Starting Siswa-User Linkage Seeder ===');
        
        $totalLinked = 0;
        $totalSkipped = 0;
        
        // Get all siswa without user_id
        $siswas = Siswa::whereNull('user_id')->get();
        
        Log::info("Found {$siswas->count()} siswa without user_id");
        
        foreach ($siswas as $siswa) {
            // Find matching user by role='siswa' and similar name
            $matchingUsers = User::where('role', 'siswa')
                ->whereDoesntHave('siswa') // No existing siswa link
                ->whereRaw("LOWER(name) LIKE ?", ['%' . strtolower(trim($siswa->nama)) . '%'])
                ->orderByRaw("LENGTH(name) - LENGTH(?), name", [strtolower(trim($siswa->nama))])
                ->limit(1)
                ->get();
            
            if ($matchingUsers->isNotEmpty()) {
                $user = $matchingUsers->first();
                
                // Link them
                $siswa->update(['user_id' => $user->id]);
                $user->update(['name' => $siswa->nama]); // Sync name
                
                $totalLinked++;
                Log::info("✅ Linked: Siswa {$siswa->nama} (ID:{$siswa->id}) -> User {$user->name} (ID:{$user->id})");
            } else {
                $totalSkipped++;
                Log::info("⏭️ Skipped: No match for {$siswa->nama} (ID:{$siswa->id})");
            }
        }
        
        Log::info("=== Seeder Complete: {$totalLinked} linked, {$totalSkipped} skipped ===");
    }
}

