<?php

namespace App\Services;

use App\Models\Container;
use App\Models\User;
use App\Models\YardBlock;
use App\Support\ContainerNumber;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class GateService
{
    public function __construct(private YardService $yard) {}

    /**
     * Kontainer masuk terminal lewat gate.
     *
     * @param  array<string,mixed>  $data  hasil validasi form gate in
     */
    public function gateIn(array $data, ?User $user): Container
    {
        $number = ContainerNumber::normalize($data['number']);

        return DB::transaction(function () use ($data, $number, $user) {
            $container = Container::where('number', $number)->lockForUpdate()->first();

            if ($container?->inYard()) {
                throw ValidationException::withMessages(['number' => "Kontainer {$number} masih tercatat di yard. Gate out dulu sebelum gate in lagi."]);
            }

            $container ??= new Container(['number' => $number]);
            $container->fill([
                'size' => $data['size'],
                'type' => $data['type'],
                'line' => $data['line'] ?? null,
                'full_empty' => $data['full_empty'],
                'category' => $data['category'],
                'voyage_id' => $data['voyage_id'] ?? null,
                'gross_weight' => $data['gross_weight'] ?? null,
                'seal_no' => $data['seal_no'] ?? null,
                'condition' => $data['condition'],
                'status' => 'in_yard',
                'yard_block_id' => null, 'bay' => null, 'row' => null, 'tier' => null,
                'gate_in_at' => now(),
                'gate_out_at' => null,
            ])->save();

            $container->events()->create([
                'type' => 'gate_in',
                'truck_no' => $data['truck_no'] ?? null,
                'driver_name' => $data['driver_name'] ?? null,
                'seal_no' => $data['seal_no'] ?? null,
                'voyage_id' => $data['voyage_id'] ?? null,
                'condition' => $data['condition'],
                'notes' => $data['notes'] ?? null,
                'user_id' => $user?->id,
                'occurred_at' => now(),
            ]);

            if (! empty($data['yard_block_id'])) {
                $block = YardBlock::findOrFail($data['yard_block_id']);
                $slot = (! empty($data['bay']) && ! empty($data['row']) && ! empty($data['tier']))
                    ? ['bay' => (int) $data['bay'], 'row' => (int) $data['row'], 'tier' => (int) $data['tier']]
                    : $this->yard->suggest($block);

                if (! $slot) {
                    throw ValidationException::withMessages(['yard_block_id' => "Block {$block->code} sudah penuh."]);
                }

                $container = $this->yard->place($container, $block, $slot['bay'], $slot['row'], $slot['tier'], $user);
            }

            return $container;
        });
    }

    /**
     * Kontainer keluar terminal lewat gate.
     *
     * @param  array<string,mixed>  $data
     */
    public function gateOut(Container $container, array $data, ?User $user): Container
    {
        return DB::transaction(function () use ($container, $data, $user) {
            $container = Container::whereKey($container->id)->lockForUpdate()->firstOrFail();

            if (! $container->inYard()) {
                throw ValidationException::withMessages(['number' => "Kontainer {$container->number} tidak ada di yard."]);
            }

            $this->yard->assertNothingOnTop($container);

            $from = $container->location();
            $container->fill([
                'status' => 'out',
                'gate_out_at' => now(),
                'yard_block_id' => null, 'bay' => null, 'row' => null, 'tier' => null,
            ])->save();

            $container->events()->create([
                'type' => 'gate_out',
                'truck_no' => $data['truck_no'] ?? null,
                'driver_name' => $data['driver_name'] ?? null,
                'seal_no' => $data['seal_no'] ?? null,
                'location_from' => $from,
                'voyage_id' => $container->voyage_id,
                'notes' => $data['notes'] ?? null,
                'user_id' => $user?->id,
                'occurred_at' => now(),
            ]);

            return $container;
        });
    }
}
