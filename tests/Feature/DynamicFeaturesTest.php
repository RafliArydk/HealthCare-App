<?php

namespace Tests\Feature;

use App\Models\Chat;
use App\Models\Scan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DynamicFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_history_can_be_filtered_and_exported(): void
    {
        $user = User::factory()->create();
        Scan::create(['user_id' => $user->id, 'image_path' => 'scans/obat.jpg', 'type' => 'obat', 'status' => 'accepted']);
        Scan::create(['user_id' => $user->id, 'image_path' => 'scans/luka.jpg', 'type' => 'luka', 'status' => 'rejected']);

        $this->actingAs($user)->get(route('history.index', ['type' => 'obat']))
            ->assertOk()
            ->assertSee('Scan Obat')
            ->assertSee('Dari tanggal')
            ->assertSee('Sampai tanggal')
            ->assertSee('Hapus riwayat scan dan chat terkait')
            ->assertDontSee('Scan Luka');

        $this->actingAs($user)->get(route('history.export', ['type' => 'obat']))
            ->assertStatus(200)
            ->assertHeader('content-type', 'text/csv; charset=UTF-8');
    }

    public function test_admin_pages_use_database_data_and_filters(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create(['role' => 'user']);
        Scan::create(['user_id' => $user->id, 'image_path' => 'scans/obat.jpg', 'type' => 'obat', 'status' => 'accepted']);

        $this->actingAs($admin)->get(route('admin.dashboard'))->assertOk()->assertSee('Total AI scan');
        $this->actingAs($admin)->get(route('admin.monitoring', ['status' => 'accepted']))
            ->assertOk()
            ->assertSee('obat');
        $this->actingAs($admin)->get(route('admin.users', ['search' => $user->email]))
            ->assertOk()
            ->assertSee($user->email);
        $this->actingAs($admin)->get(route('admin.reports'))->assertOk()->assertSee('Distribusi scan');
    }

    public function test_admin_visiting_the_generic_dashboard_is_redirected_to_global_stats(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->get(route('dashboard'))
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_admin_reports_filter_activity_by_period(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $user = User::factory()->create();
        $today = now()->startOfDay();

        foreach ([
            ['obat', 'accepted', $today->copy()->subDays(2)],
            ['luka', 'rejected', $today->copy()->subDays(20)],
            ['luka', 'accepted', $today->copy()->subMonths(8)],
            ['obat', 'accepted', $today->copy()->subYears(2)],
        ] as [$type, $status, $createdAt]) {
            $scan = Scan::create([
                'user_id' => $user->id,
                'image_path' => 'scans/'.$type.'.jpg',
                'type' => $type,
                'status' => $status,
            ]);
            $scan->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();
        }

        foreach ([
            $today->copy()->subDay(),
            $today->copy()->subMonths(2),
            $today->copy()->subMonths(13),
        ] as $createdAt) {
            $chat = Chat::create(['sender' => 'user', 'message' => 'Test activity']);
            $chat->forceFill(['created_at' => $createdAt, 'updated_at' => $createdAt])->save();
        }

        $this->actingAs($admin)
            ->get(route('admin.reports', ['period' => '7d']))
            ->assertOk()
            ->assertSee('Aktivitas 7 hari terakhir')
            ->assertSee('aria-current="page"', false)
            ->assertSee('<h3 class="text-3xl font-bold text-gray-900 mt-2">2</h3>', false);

        $this->actingAs($admin)
            ->get(route('admin.reports', ['period' => '1m']))
            ->assertOk()
            ->assertSee('Aktivitas 1 bulan terakhir')
            ->assertSee('<h3 class="text-3xl font-bold text-gray-900 mt-2">3</h3>', false);

        $this->actingAs($admin)
            ->get(route('admin.reports', ['period' => '1y']))
            ->assertOk()
            ->assertSee('Aktivitas 1 tahun terakhir')
            ->assertSee('<h3 class="text-3xl font-bold text-gray-900 mt-2">5</h3>', false);

        $this->actingAs($admin)
            ->get(route('admin.reports', ['period' => 'all']))
            ->assertOk()
            ->assertSee('Aktivitas sepanjang waktu')
            ->assertSee('<h3 class="text-3xl font-bold text-gray-900 mt-2">7</h3>', false);
    }
}
