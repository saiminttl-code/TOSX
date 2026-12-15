<?php

namespace App\Services;

use App\Models\Container;
use App\Models\ContainerEvent;
use App\Models\User;
use App\Models\YardBlock;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class YardService
{
    /**
     * Tempatkan atau pindahkan kontainer ke slot block-bay-row-tier.
     */
    public function place(Container $container, YardBlock $block, int $bay, int $row, int $tier, ?User $user, ?string $notes = null): Container
    {
        return DB::transaction(function () use ($container, $block, $bay, $row, $tier, $user, $notes) {
            // Kunci block supaya dua operator tidak mengisi slot yang sama bersamaan.
            YardBlock::whereKey($block->id)->lockForUpdate()->first();
            $container = Container::whereKey($container->id)->lockForUpdate()->firstOrFail();

            if (! $container->inYard()) {
                $this->fail('Kontainer sudah gate out, tidak bisa ditempatkan di yard.');
            }

            $this->assertSlotUsable($block, $bay, $row, $tier, $container);

            if ($container->yard_block_id) {
                $this->assertNothingOnTop($container);
            }

            $from = $container->location();
            $container->fill(['yard_block_id' => $block->id, 'bay' => $bay, 'row' => $row, 'tier' => $tier])->save();
            $container->load('block');

            $container->events()->create([
                'type' => $from ? 'yard_move' : 'yard_place',
                'location_from' => $from,
                'location_to' => $container->location(),
                'notes' => $notes,
                'user_id' => $user?->id,
                'occurred_at' => now(),
            ]);

            return $container;
        });
    }

    /**
     * Cari slot kosong yang boleh diisi, mulai dari tumpukan terendah.
     *
     * @return array{bay:int,row:int,tier:int}|null
     */
    public function suggest(YardBlock $block): ?array
    {
        $heights = Container::where('yard_block_id', $block->id)
            ->selectRaw('bay, row, max(tier) as h')
            ->groupBy('bay', 'row')
            ->get()
            ->mapWithKeys(fn ($r) => [$r->bay.'-'.$r->row => (int) $r->h]);

        // Isi tumpukan paling rendah dulu (tier 1 di semua slot, lalu tier 2, dst.)
        // supaya kontainer jarang tertimpa dan mudah diambil.
        $best = null;
        for ($bay = 1; $bay <= $block->bays; $bay++) {
            for ($row = 1; $row <= $block->rows; $row++) {
                $h = $heights[$bay.'-'.$row] ?? 0;
                if ($h < $block->tiers && ($best === null || $h + 1 < $best['tier'])) {
                    $best = ['bay' => $bay, 'row' => $row, 'tier' => $h + 1];
                }
            }
        }

        return $best;
    }

    public function assertNothingOnTop(Container $container): void
    {
        if (! $container->yard_block_id) {
            return;
        }

        $above = Container::where('yard_block_id', $container->yard_block_id)
            ->where('bay', $container->bay)->where('row', $container->row)
            ->where('tier', '>', $container->tier)
            ->orderBy('tier')->value('number');

        if ($above) {
            $this->fail("Ada kontainer {$above} di atasnya. Pindahkan yang di atas terlebih dahulu.", 'container');
        }
    }

    private function assertSlotUsable(YardBlock $block, int $bay, int $row, int $tier, Container $container): void
    {
        if ($bay < 1 || $bay > $block->bays || $row < 1 || $row > $block->rows || $tier < 1 || $tier > $block->tiers) {
            $this->fail("Slot di luar ukuran block {$block->code} (bay 1-{$block->bays}, row 1-{$block->rows}, tier 1-{$block->tiers}).");
        }

        $stack = Container::where('yard_block_id', $block->id)
            ->where('bay', $bay)->where('row', $row)
            ->whereKeyNot($container->id)
            ->pluck('number', 'tier');

        if ($stack->has($tier)) {
            $this->fail("Slot sudah terisi oleh {$stack[$tier]}.");
        }

        if ($tier > 1 && ! $stack->has($tier - 1)) {
            $this->fail('Tier di bawahnya masih kosong. Kontainer harus ditumpuk dari tier 1.');
        }
    }

    private function fail(string $message, string $field = 'slot'): never
    {
        throw ValidationException::withMessages([$field => $message]);
    }
}
