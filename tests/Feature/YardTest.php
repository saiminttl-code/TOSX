<?php

namespace Tests\Feature;

use App\Models\Container;

class YardTest extends TosTestCase
{
    private function gateIn(string $number): void
    {
        $this->actingAs($this->user('gate'))->post('/gate/masuk', $this->gateInData(['number' => $number]))->assertSessionHasNoErrors();
    }

    private function place(array $data)
    {
        return $this->actingAs($this->user('yard'))->post('/yard/tempatkan', $data);
    }

    public function test_place_and_move_container(): void
    {
        $block = $this->block();
        $n = $this->cno('TGHU', 1);
        $this->gateIn($n);

        $this->place(['number' => $n, 'yard_block_id' => $block->id, 'bay' => 2, 'row' => 1, 'tier' => 1])->assertSessionHasNoErrors();
        $this->assertSame('A-02-01-1', Container::first()->location());

        $this->place(['number' => $n, 'yard_block_id' => $block->id, 'bay' => 1, 'row' => 2, 'tier' => 1])->assertSessionHasNoErrors();
        $this->assertSame('A-01-02-1', Container::first()->location());
        $this->assertDatabaseHas('container_events', ['type' => 'yard_move', 'location_from' => 'A-02-01-1', 'location_to' => 'A-01-02-1']);
    }

    public function test_cannot_use_occupied_slot_or_float_in_air(): void
    {
        $block = $this->block();
        [$a, $b] = [$this->cno('TGHU', 1), $this->cno('TGHU', 2)];
        $this->gateIn($a);
        $this->gateIn($b);
        $this->place(['number' => $a, 'yard_block_id' => $block->id, 'bay' => 1, 'row' => 1, 'tier' => 1]);

        $this->place(['number' => $b, 'yard_block_id' => $block->id, 'bay' => 1, 'row' => 1, 'tier' => 1])->assertSessionHasErrors('slot');
        $this->place(['number' => $b, 'yard_block_id' => $block->id, 'bay' => 2, 'row' => 1, 'tier' => 2])->assertSessionHasErrors('slot');
        $this->place(['number' => $b, 'yard_block_id' => $block->id, 'bay' => 3, 'row' => 1, 'tier' => 1])->assertSessionHasErrors('slot');
        $this->place(['number' => $b, 'yard_block_id' => $block->id, 'bay' => 1, 'row' => 1, 'tier' => 2])->assertSessionHasNoErrors();
    }

    public function test_cannot_move_or_gate_out_container_with_one_on_top(): void
    {
        $block = $this->block();
        [$a, $b] = [$this->cno('TGHU', 1), $this->cno('TGHU', 2)];
        $this->gateIn($a);
        $this->gateIn($b);
        $this->place(['number' => $a, 'yard_block_id' => $block->id, 'bay' => 1, 'row' => 1, 'tier' => 1]);
        $this->place(['number' => $b, 'yard_block_id' => $block->id, 'bay' => 1, 'row' => 1, 'tier' => 2]);

        $this->place(['number' => $a, 'yard_block_id' => $block->id, 'bay' => 2, 'row' => 2, 'tier' => 1])->assertSessionHasErrors('container');
        $this->actingAs($this->user('gate'))->post('/gate/keluar', ['number' => $a, 'truck_no' => 'B 1 X'])->assertSessionHasErrors('container');
    }

    public function test_auto_slot_fills_block_and_reports_full(): void
    {
        $block = $this->block('B', 1, 1, 2);
        $numbers = [$this->cno('TGHU', 1), $this->cno('TGHU', 2), $this->cno('TGHU', 3)];
        foreach ($numbers as $n) {
            $this->gateIn($n);
        }

        $this->place(['number' => $numbers[0], 'yard_block_id' => $block->id])->assertSessionHasNoErrors();
        $this->place(['number' => $numbers[1], 'yard_block_id' => $block->id])->assertSessionHasNoErrors();
        $this->assertSame('B-01-01-2', Container::where('number', $numbers[1])->first()->location());
        $this->place(['number' => $numbers[2], 'yard_block_id' => $block->id])->assertSessionHasErrors('yard_block_id');
    }

    public function test_auto_slot_fills_ground_level_first(): void
    {
        $block = $this->block();
        [$a, $b] = [$this->cno('TGHU', 1), $this->cno('TGHU', 2)];
        $this->gateIn($a);
        $this->gateIn($b);
        $this->place(['number' => $a, 'yard_block_id' => $block->id]);
        $this->place(['number' => $b, 'yard_block_id' => $block->id]);

        $this->assertSame('A-01-01-1', Container::where('number', $a)->first()->location());
        $this->assertSame('A-01-02-1', Container::where('number', $b)->first()->location());
    }

    public function test_block_map_page_renders(): void
    {
        $block = $this->block();
        $n = $this->cno('TGHU', 1);
        $this->gateIn($n);
        $this->place(['number' => $n, 'yard_block_id' => $block->id]);

        $this->actingAs($this->user('gate'))->get("/yard/block/{$block->id}")->assertOk()->assertSee($n);
        $this->actingAs($this->user('gate'))->get('/yard')->assertOk();
    }
}
