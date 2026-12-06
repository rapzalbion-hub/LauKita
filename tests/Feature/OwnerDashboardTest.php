<?php

namespace Tests\Feature;

use App\Models\User;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OwnerDashboardTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Carbon::setTestNow(Carbon::parse('2026-12-05 09:00:00', 'Asia/Jakarta'));
        $this->seed(DatabaseSeeder::class);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_owner_dashboard_shows_seven_days_and_keeps_navigation_and_charts(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();

        $response = $this->actingAs($owner)->get(route('owner.dashboard', ['date' => '7days']));

        $response->assertOk();
        $response->assertViewHas('dailyScheduleSummary', function (array $days): bool {
            return count($days) === 7
                && $days[0]['date'] === '2026-12-05'
                && $days[6]['date'] === '2026-12-11';
        });
        $response->assertViewHas('chartLabels', fn (array $labels): bool => count($labels) === 7);
        $response->assertViewHas('packageMixLabels', fn ($labels) => count($labels) === 3);
        $response->assertViewHas('packageMixData', fn ($data) => count($data) === 3);
        $response->assertSee(route('owner.orders.index'));
        $response->assertSee(route('owner.inventory.index'));
        $response->assertSee('ownerSalesChart');
        $response->assertSee('ownerOperationsChart');
    }

    public function test_owner_date_filter_keeps_the_selected_day_and_seven_day_calendar(): void
    {
        $owner = User::where('role', 'owner')->firstOrFail();

        $response = $this->actingAs($owner)->get(route('owner.dashboard', ['date' => '2026-12-12']));

        $response->assertOk();
        $response->assertViewHas('isRangeMode', false);
        $response->assertViewHas('selectedDate', '2026-12-12');
        $response->assertViewHas('dailyScheduleSummary', function (array $days): bool {
            return count($days) === 7
                && $days[0]['date'] === '2026-12-12'
                && $days[6]['date'] === '2026-12-18';
        });
    }
}
