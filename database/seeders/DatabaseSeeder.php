<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Vessel;
use App\Models\YardBlock;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Data awal: akun admin + contoh block yard dan kapal.
     * Jalankan: php artisan db:seed
     * Data contoh kontainer (opsional): php artisan db:seed --class=DemoSeeder
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL', 'admin@tosx.test');
        $password = env('ADMIN_PASSWORD') ?: Str::password(12, symbols: false);

        $admin = User::firstOrCreate(['email' => $email], [
            'name' => 'Administrator',
            'role' => 'admin',
            'password' => $password,
        ]);

        if ($admin->wasRecentlyCreated) {
            $this->command?->info("Akun admin: {$email} / kata sandi: {$password}");
            $this->command?->warn('Simpan kata sandi ini, lalu ganti lewat menu Pengguna bila perlu.');
        }

        foreach ([['A', 10, 6, 5], ['B', 10, 6, 5], ['C', 8, 4, 4]] as [$code, $bays, $rows, $tiers]) {
            YardBlock::firstOrCreate(['code' => $code], compact('bays', 'rows', 'tiers'));
        }

        $vessel = Vessel::firstOrCreate(['name' => 'KM Contoh Nusantara'], ['call_sign' => 'YBCN', 'line' => 'SPIL']);
        $vessel->voyages()->firstOrCreate(['voyage_no' => '001N'], [
            'berth' => 'Dermaga 1',
            'eta' => now()->addDay()->setTime(8, 0),
            'etd' => now()->addDays(2)->setTime(18, 0),
            'status' => 'planned',
        ]);
    }
}
