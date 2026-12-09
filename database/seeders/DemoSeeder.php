<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Voyage;
use App\Models\YardBlock;
use App\Services\GateService;
use App\Support\ContainerNumber;
use Illuminate\Database\Seeder;

/**
 * Isi yard dengan kontainer contoh supaya tampilan bisa dicoba.
 * php artisan db:seed --class=DemoSeeder
 */
class DemoSeeder extends Seeder
{
    public function run(GateService $gate): void
    {
        $user = User::where('role', 'admin')->first();
        $voyage = Voyage::first();
        $blocks = YardBlock::orderBy('code')->get();
        $prefixes = ['MSKU', 'TGHU', 'CMAU', 'SPNU', 'TEMU'];

        for ($i = 1; $i <= 30; $i++) {
            $first10 = $prefixes[$i % 5].str_pad((string) (100000 + $i * 37), 6, '0', STR_PAD_LEFT);
            $number = $first10.ContainerNumber::checkDigit($first10);
            $full = $i % 3 !== 0;

            $gate->gateIn([
                'number' => $number,
                'size' => $i % 4 === 0 ? 40 : 20,
                'type' => $i % 7 === 0 ? 'RF' : ($i % 4 === 0 ? 'HC' : 'GP'),
                'line' => substr($prefixes[$i % 5], 0, 3),
                'full_empty' => $full ? 'F' : 'E',
                'category' => $full ? ($i % 2 ? 'import' : 'export') : 'empty',
                'voyage_id' => $full ? $voyage?->id : null,
                'gross_weight' => $full ? 18000 + $i * 120 : 2200,
                'condition' => 'sound',
                'truck_no' => 'B '.(9000 + $i).' TX',
                'yard_block_id' => $i % 6 === 0 ? null : $blocks[$i % $blocks->count()]->id,
            ], $user);
        }
    }
}
