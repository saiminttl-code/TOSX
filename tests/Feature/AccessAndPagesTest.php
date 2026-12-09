<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Vessel;

class AccessAndPagesTest extends TosTestCase
{
    public function test_guest_is_sent_to_login(): void
    {
        $this->get('/')->assertRedirect('/masuk');
    }

    public function test_login_and_inactive_user(): void
    {
        $u = User::factory()->create(['email' => 'a@b.test', 'password' => 'rahasia123']);
        $this->post('/masuk', ['email' => 'a@b.test', 'password' => 'rahasia123'])->assertRedirect('/');
        $this->post('/keluar');

        $u->update(['active' => false]);
        $this->post('/masuk', ['email' => 'a@b.test', 'password' => 'rahasia123'])->assertSessionHasErrors('email');
    }

    public function test_roles_limit_access(): void
    {
        $this->actingAs($this->user('yard'))->get('/gate/masuk')->assertForbidden();
        $this->actingAs($this->user('gate'))->post('/yard/tempatkan', [])->assertForbidden();
        $this->actingAs($this->user('gate'))->post('/kapal', ['name' => 'X'])->assertForbidden();
        $this->actingAs($this->user('planner'))->get('/pengguna')->assertForbidden();
        $this->actingAs($this->user('admin'))->get('/pengguna')->assertOk();
    }

    public function test_all_pages_render_for_admin(): void
    {
        $admin = $this->user();
        $this->block();
        $vessel = Vessel::create(['name' => 'KM Uji']);
        $voyage = $vessel->voyages()->create(['voyage_no' => '01N', 'status' => 'berthed']);
        $this->actingAs($admin)->post('/gate/masuk', $this->gateInData(['voyage_id' => $voyage->id]));

        foreach (['/', '/gate', '/gate/masuk', '/gate/keluar', '/gate/keluar?nomor=CSQU3054383', '/yard', '/kontainer',
            '/kontainer?status=semua&q=CSQU', '/kontainer/CSQU3054383', '/kapal', "/kapal/{$vessel->id}/ubah",
            '/voyage', "/voyage/{$voyage->id}/ubah", '/pengguna'] as $url) {
            $this->actingAs($admin)->get($url)->assertOk();
        }
    }

    public function test_full_number_search_opens_detail(): void
    {
        $admin = $this->user();
        $this->actingAs($admin)->post('/gate/masuk', $this->gateInData());
        $this->actingAs($admin)->get('/kontainer?q=csqu3054383')->assertRedirect('/kontainer/CSQU3054383');
    }

    public function test_planner_manages_vessels_and_voyages(): void
    {
        $p = $this->user('planner');
        $this->actingAs($p)->post('/kapal', ['name' => 'KM Baru', 'imo' => '9123456'])->assertSessionHasNoErrors();
        $vessel = Vessel::firstOrFail();
        $this->actingAs($p)->post('/voyage', ['vessel_id' => $vessel->id, 'voyage_no' => '02S', 'status' => 'planned'])->assertSessionHasNoErrors();
        $this->actingAs($p)->post('/voyage', ['vessel_id' => $vessel->id, 'voyage_no' => '02S', 'status' => 'planned'])->assertSessionHasErrors('voyage_no');
        $this->actingAs($p)->post('/yard/block', ['code' => 'd', 'bays' => 5, 'rows' => 4, 'tiers' => 3])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('yard_blocks', ['code' => 'D']);
    }

    public function test_admin_cannot_demote_self(): void
    {
        $admin = $this->user();
        $this->actingAs($admin)->put("/pengguna/{$admin->id}", ['role' => 'gate', 'active' => 1])->assertSessionHasErrors('role');
        $this->assertSame('admin', $admin->fresh()->role);
    }
}
