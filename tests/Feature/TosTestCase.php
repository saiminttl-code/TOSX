<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\YardBlock;
use App\Support\ContainerNumber;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

abstract class TosTestCase extends TestCase
{
    use RefreshDatabase;

    protected function user(string $role = 'admin'): User
    {
        return User::factory()->create(['role' => $role]);
    }

    protected function block(string $code = 'A', int $bays = 2, int $rows = 2, int $tiers = 2): YardBlock
    {
        return YardBlock::create(compact('code', 'bays', 'rows', 'tiers'));
    }

    protected function cno(string $prefix, int $serial): string
    {
        $first10 = $prefix.str_pad((string) $serial, 6, '0', STR_PAD_LEFT);

        return $first10.ContainerNumber::checkDigit($first10);
    }

    protected function gateInData(array $over = []): array
    {
        return array_merge([
            'number' => 'CSQU3054383',
            'size' => 20,
            'type' => 'GP',
            'full_empty' => 'F',
            'category' => 'export',
            'condition' => 'sound',
            'truck_no' => 'B 1234 XY',
        ], $over);
    }
}
