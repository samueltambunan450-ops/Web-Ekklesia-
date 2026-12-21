<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\BirthdayMember;
use App\Models\BoardMember;
use App\Models\PrayerRequest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CommunityFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_prayer_requests_require_moderation_and_prayer_clicks_are_deduplicated(): void
    {
        $this->post(route('prayers.store'), [
            'body' => 'Mohon doakan keluarga kami.',
            'is_anonymous' => '1',
        ])->assertRedirect(route('home').'#dinding-doa');

        $prayer = PrayerRequest::firstOrFail();
        $this->assertTrue($prayer->is_anonymous);
        $this->assertFalse($prayer->is_approved);
        $this->get(route('home'))->assertDontSee('Mohon doakan keluarga kami.');

        $this->actingAs(User::factory()->create())
            ->patch(route('admin.prayers.approve', $prayer))
            ->assertRedirect();

        $this->get(route('admin.prayers.index'))
            ->assertOk()
            ->assertSee('Moderasi Dinding Doa');
        $this->get(route('home'))->assertSee('Mohon doakan keluarga kami.');

        $this->withSession(['prayed_request_ids' => []])
            ->post(route('prayers.pray', $prayer))
            ->assertRedirect(route('home').'#dinding-doa');
        $this->post(route('prayers.pray', $prayer));

        $this->assertSame(1, $prayer->fresh()->prayed_count);
    }

    public function test_home_shows_only_current_month_birthdays_without_birth_year(): void
    {
        $thisMonth = today()->setMonth(now()->month)->setDay(min(15, today()->daysInMonth));
        BirthdayMember::create(['name' => 'Ulang Tahun Bulan Ini', 'birth_date' => $thisMonth]);
        BirthdayMember::create([
            'name' => 'Ulang Tahun Bulan Depan',
            'birth_date' => today()->addMonthNoOverflow()->setDay(min(15, today()->addMonthNoOverflow()->daysInMonth)),
        ]);

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Ulang Tahun Bulan Ini')
            ->assertDontSee('Ulang Tahun Bulan Depan')
            ->assertDontSee($thisMonth->format('Y-m-d'));
    }

    public function test_admin_can_manage_birthday_entries(): void
    {
        $admin = User::factory()->create();

        $this->actingAs($admin)
            ->get(route('admin.birthdays.index'))
            ->assertOk()
            ->assertSee('Ulang Tahun Anggota');

        $this->post(route('admin.birthdays.store'), [
            'name' => 'Anggota Baru',
            'birth_date' => today()->subYears(20)->toDateString(),
        ])->assertRedirect();

        $birthday = BirthdayMember::firstOrFail();
        $this->patch(route('admin.birthdays.update', $birthday), [
            'name' => 'Nama Diperbarui',
            'birth_date' => today()->subYears(21)->toDateString(),
        ])->assertRedirect();

        $this->assertDatabaseHas('birthday_members', ['name' => 'Nama Diperbarui']);

        $this->delete(route('admin.birthdays.destroy', $birthday))
            ->assertRedirect();
        $this->assertDatabaseCount('birthday_members', 0);
    }

    public function test_board_cards_render_member_unit_and_favorite_quote(): void
    {
        BoardMember::create([
            'name' => 'Pengurus Contoh',
            'position' => 'Ketua',
            'period' => '2026-2028',
            'sort_order' => 1,
            'unit' => 'Seksi Musik',
            'favorite_quote' => 'Tetaplah berdoa',
        ]);

        $this->get(route('about'))
            ->assertOk()
            ->assertSee('Seksi Musik')
            ->assertSee('Tetaplah berdoa');
    }

    public function test_dashboard_reports_public_visitors_activity_views_and_join_clicks(): void
    {
        $activity = Activity::create([
            'title' => 'Agenda Terpopuler',
            'date' => today()->addDays(7),
            'location' => 'HKBP Mahanaim',
        ]);

        $this->get(route('activity.show', $activity->slug))->assertOk();
        $this->get(route('join.click'))->assertRedirect(route('contact').'#join');
        $this->actingAs(User::factory()->create())
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pengunjung unik hari ini')
            ->assertSee('Agenda Terpopuler')
            ->assertSee('Klik tombol Gabung');

        $this->assertSame(1, $activity->fresh()->view_count);
        $this->assertSame(1, DB::table('join_clicks')->count());
        $this->assertGreaterThanOrEqual(1, DB::table('visitor_logs')->count());
    }

    public function test_every_admin_page_and_create_edit_form_renders_for_authenticated_admin(): void
    {
        $activity = Activity::create([
            'title' => 'Admin Smoke Test',
            'date' => today()->addDays(7),
            'location' => 'HKBP Mahanaim',
        ]);
        $member = BoardMember::create([
            'name' => 'Pengurus Smoke Test',
            'position' => 'Ketua',
            'period' => '2026-2028',
            'sort_order' => 1,
        ]);

        $this->actingAs(User::factory()->create());

        $adminPages = [
            'dashboard' => route('admin.dashboard'),
            'prayer moderation' => route('admin.prayers.index'),
            'birthday management' => route('admin.birthdays.index'),
            'gallery list' => route('admin.gallery.index'),
            'gallery create form' => route('admin.gallery.create'),
            'calendar' => route('admin.calendar.index'),
            'activity list' => route('admin.activities.index'),
            'activity create form' => route('admin.activities.create'),
            'activity edit form' => route('admin.activities.edit', $activity),
            'activity registrations' => route('admin.activities.registrations', $activity),
            'board list' => route('admin.board.index'),
            'board create form' => route('admin.board.create'),
            'board edit form' => route('admin.board.edit', $member),
            'messages' => route('admin.messages.index'),
            'settings' => route('admin.settings.index'),
        ];

        foreach ($adminPages as $label => $url) {
            $this->get($url)->assertOk("Admin {$label} failed to render: {$url}");
        }
    }
}
