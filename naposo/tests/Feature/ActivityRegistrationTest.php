<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\ActivityRegistration;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ActivityRegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_member_can_register_for_an_open_activity(): void
    {
        $activity = $this->createActivity();

        $response = $this->post(route('activity.register', $activity), [
            'name' => 'Budi Naposo',
            'notes' => 'Datang bersama teman',
        ]);

        $response->assertRedirect(route('activity.show', $activity->slug));
        $response->assertSessionHas('registration_success');
        $this->assertDatabaseHas('activity_registrations', [
            'activity_id' => $activity->id,
            'name' => 'Budi Naposo',
            'notes' => 'Datang bersama teman',
            'status' => 'confirmed',
        ]);

        $this->get(route('activity.show', $activity->slug))
            ->assertOk()
            ->assertSee('Daftar Kegiatan')
            ->assertSee('1 / 2');

        $this->get(route('activities'))
            ->assertOk()
            ->assertSee('Daftar Sekarang');
    }

    public function test_admin_roster_is_not_publicly_accessible(): void
    {
        $activity = $this->createActivity();

        $this->get(route('admin.activities.registrations', $activity))
            ->assertRedirect(route('admin.login'));
    }

    public function test_member_cannot_register_when_capacity_is_full(): void
    {
        $activity = $this->createActivity(['max_participants' => 1]);
        ActivityRegistration::create([
            'activity_id' => $activity->id,
            'name' => 'Peserta Pertama',
        ]);

        $this->post(route('activity.register', $activity), ['name' => 'Peserta Kedua'])
            ->assertSessionHasErrors('registration');

        $this->assertDatabaseCount('activity_registrations', 1);
    }

    public function test_member_cannot_register_after_the_deadline(): void
    {
        $activity = $this->createActivity([
            'registration_deadline' => now()->subMinute(),
        ]);

        $this->post(route('activity.register', $activity), ['name' => 'Budi Naposo'])
            ->assertSessionHasErrors('registration');

        $this->assertDatabaseCount('activity_registrations', 0);
    }

    public function test_activities_with_duplicate_titles_receive_unique_slugs(): void
    {
        $first = $this->createActivity(['title' => 'Latihan Koor']);
        $second = $this->createActivity(['title' => 'Latihan Koor']);

        $this->assertSame('latihan-koor', $first->slug);
        $this->assertSame('latihan-koor-1', $second->slug);
    }

    public function test_activity_title_update_receives_a_unique_slug(): void
    {
        $this->createActivity(['title' => 'Latihan Koor']);
        $activity = $this->createActivity(['title' => 'Rapat Naposo']);

        $activity->update(['title' => 'Latihan Koor']);

        $this->assertSame('latihan-koor-1', $activity->fresh()->slug);
    }

    private function createActivity(array $overrides = []): Activity
    {
        return Activity::create(array_merge([
            'title' => 'Kegiatan Naposo',
            'date' => today()->addDays(7),
            'time' => '19:00 WIB',
            'category' => 'ibadah',
            'location' => 'HKBP Mahanaim',
            'requires_registration' => true,
            'max_participants' => 2,
        ], $overrides));
    }
}
