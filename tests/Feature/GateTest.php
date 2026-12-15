<?php

namespace Tests\Feature;

use App\Models\Container;

class GateTest extends TosTestCase
{
    public function test_gate_in_creates_container_and_event(): void
    {
        $this->actingAs($this->user('gate'))
            ->post('/gate/masuk', $this->gateInData(['number' => 'csqu 3054383']))
            ->assertRedirect('/gate/masuk')->assertSessionHasNoErrors();

        $c = Container::where('number', 'CSQU3054383')->firstOrFail();
        $this->assertSame('in_yard', $c->status);
        $this->assertNull($c->yard_block_id);
        $this->assertDatabaseHas('container_events', ['container_id' => $c->id, 'type' => 'gate_in', 'truck_no' => 'B 1234 XY']);
    }

    public function test_gate_in_rejects_wrong_check_digit(): void
    {
        $this->actingAs($this->user('gate'))
            ->post('/gate/masuk', $this->gateInData(['number' => 'CSQU3054384']))
            ->assertSessionHasErrors('number');

        $this->assertDatabaseCount('containers', 0);
    }

    public function test_gate_in_twice_is_refused_while_in_yard(): void
    {
        $user = $this->user('gate');
        $this->actingAs($user)->post('/gate/masuk', $this->gateInData());
        $this->actingAs($user)->post('/gate/masuk', $this->gateInData())->assertSessionHasErrors('number');
    }

    public function test_gate_in_with_block_places_in_first_free_slot(): void
    {
        $block = $this->block();
        $this->actingAs($this->user('gate'))
            ->post('/gate/masuk', $this->gateInData(['yard_block_id' => $block->id]))
            ->assertSessionHasNoErrors();

        $c = Container::firstOrFail();
        $this->assertSame('A-01-01-1', $c->location());
        $this->assertDatabaseHas('container_events', ['type' => 'yard_place', 'location_to' => 'A-01-01-1']);
    }

    public function test_gate_out_then_gate_in_again(): void
    {
        $user = $this->user('gate');
        $block = $this->block();
        $this->actingAs($user)->post('/gate/masuk', $this->gateInData(['yard_block_id' => $block->id]));

        $this->actingAs($user)->post('/gate/keluar', ['number' => 'CSQU3054383', 'truck_no' => 'B 9 X'])
            ->assertSessionHasNoErrors();

        $c = Container::firstOrFail();
        $this->assertSame('out', $c->status);
        $this->assertNull($c->yard_block_id);
        $this->assertNotNull($c->gate_out_at);
        $this->assertDatabaseHas('container_events', ['type' => 'gate_out', 'location_from' => 'A-01-01-1']);

        // Gate out lagi ditolak, gate in lagi boleh (kunjungan baru).
        $this->actingAs($user)->post('/gate/keluar', ['number' => 'CSQU3054383', 'truck_no' => 'B 9 X'])->assertSessionHasErrors('number');
        $this->actingAs($user)->post('/gate/masuk', $this->gateInData())->assertSessionHasNoErrors();
        $this->assertSame('in_yard', $c->fresh()->status);
        $this->assertSame(1, Container::count());
    }

    public function test_gate_out_unknown_container(): void
    {
        $this->actingAs($this->user('gate'))
            ->post('/gate/keluar', ['number' => 'CSQU3054383', 'truck_no' => 'B 9 X'])
            ->assertSessionHasErrors('number');
    }
}
