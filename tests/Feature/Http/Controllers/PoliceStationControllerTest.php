<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\PoliceStation;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\Test;
use Tests\TestCase;

final class PoliceStationControllerTest extends TestCase
{
    use RefreshDatabase;

    #[Test]
    public function crud_views_and_actions_work_for_admin(): void
    {
        $citizen = User::factory()->create(['role' => 'citizen']);
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($citizen)->get(route('police-stations.index'))
            ->assertOk()
            ->assertViewIs('police-stations.index');

        $this->actingAs($citizen)->get(route('police-stations.create'))->assertForbidden();

        $this->actingAs($admin)->get(route('police-stations.create'))
            ->assertOk()
            ->assertViewIs('police-stations.create');

        $this->actingAs($admin)->post(route('police-stations.store'), [
            'name' => 'PS Zemun',
            'address' => 'Glavna 10',
            'city' => 'Beograd',
            'is_active' => 1,
        ])->assertRedirect(route('police-stations.index'));

        $station = PoliceStation::where('name', 'PS Zemun')->firstOrFail();

        $this->actingAs($citizen)->get(route('police-stations.show', $station))
            ->assertOk()
            ->assertViewIs('police-stations.show');

        $this->actingAs($admin)->get(route('police-stations.edit', $station))
            ->assertOk()
            ->assertViewIs('police-stations.edit');

        $this->actingAs($admin)->put(route('police-stations.update', $station), [
            'name' => 'PS Zemun Centar',
            'address' => 'Glavna 12',
            'city' => 'Beograd',
            'is_active' => 1,
        ])->assertRedirect(route('police-stations.index'));

        $this->assertSame('PS Zemun Centar', $station->fresh()->name);

        $this->actingAs($admin)->delete(route('police-stations.destroy', $station))
            ->assertRedirect(route('police-stations.index'));

        $this->assertModelMissing($station);
    }
}
