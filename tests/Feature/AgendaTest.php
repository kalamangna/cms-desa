<?php

namespace Tests\Feature;

use App\Models\Agenda;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class AgendaTest extends TestCase
{
    use RefreshDatabase;

    public function test_agenda_page_displays_only_published_agendas(): void
    {
        Agenda::create([
            'title' => 'Musyawarah Desa RKPDes',
            'start_date' => now()->addDays(3)->toDateString(),
            'start_time' => '09:00',
            'location' => 'Aula Kantor Desa',
            'organizer' => 'Pemerintah Desa',
            'is_annual' => true,
            'is_published' => true,
        ]);

        Agenda::create([
            'title' => 'Rapat Internal Draft',
            'start_date' => now()->addDays(5)->toDateString(),
            'is_published' => false,
        ]);

        $response = $this->get('/agenda');

        $response->assertOk();
        $response->assertSee('Musyawarah Desa RKPDes');
        $response->assertDontSee('Rapat Internal Draft');
    }

    public function test_ics_download_returns_valid_icalendar_for_published_agenda(): void
    {
        $agenda = Agenda::create([
            'title' => 'Kerja Bakti Dusun',
            'start_date' => '2026-12-20',
            'start_time' => '07:30',
            'end_time' => '10:00',
            'location' => 'Dusun I',
            'organizer' => 'Karang Taruna',
            'is_published' => true,
        ]);

        $response = $this->get(route('agendas.ics', $agenda->slug));

        $response->assertOk();
        $this->assertStringContainsString('text/calendar', (string) $response->headers->get('Content-Type'));
        $response->assertSee('BEGIN:VCALENDAR', false);
        $response->assertSee('SUMMARY:Kerja Bakti Dusun', false);
        $response->assertSee('LOCATION:Dusun I', false);
    }

    public function test_ics_download_returns_404_for_unpublished_agenda(): void
    {
        $agenda = Agenda::create([
            'title' => 'Agenda Belum Tayang',
            'start_date' => '2026-12-22',
            'is_published' => false,
        ]);

        $this->get(route('agendas.ics', $agenda->slug))->assertNotFound();
    }

    public function test_home_page_displays_upcoming_agenda(): void
    {
        Agenda::create([
            'title' => 'Posyandu Balita Terpadu',
            'start_date' => now()->addDays(2)->toDateString(),
            'location' => 'Poskesdes',
            'is_published' => true,
        ]);

        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Agenda Terdekat');
        $response->assertSee('Posyandu Balita Terpadu');
    }

    public function test_agenda_generates_google_calendar_and_whatsapp_urls(): void
    {
        $agenda = Agenda::create([
            'title' => 'Musrenbangdes 2027',
            'start_date' => '2026-12-25',
            'location' => 'Balai Desa',
            'is_annual' => true,
            'is_published' => true,
        ]);

        $this->assertStringStartsWith('https://calendar.google.com/calendar/render?', $agenda->google_calendar_url);
        $this->assertStringContainsString('Musrenbangdes', $agenda->google_calendar_url);
        $this->assertStringStartsWith('https://api.whatsapp.com/send?text=', $agenda->whatsapp_share_url);
    }

    public function test_unauthorized_users_cannot_access_admin_agenda_resource(): void
    {
        $this->get('/admin/agendas')->assertRedirect('/admin/login');

        $userWithoutPermission = User::factory()->create();
        $this->actingAs($userWithoutPermission)
            ->get('/admin/agendas')
            ->assertForbidden();
    }

    public function test_authorized_user_can_access_admin_agenda_resource_and_policy_enforces_permissions(): void
    {
        $agenda = Agenda::create([
            'title' => 'Rapat Koordinasi Desa',
            'start_date' => '2026-12-28',
            'is_published' => true,
        ]);

        $viewAny = Permission::findOrCreate('ViewAny:Agenda');
        $create = Permission::findOrCreate('Create:Agenda');
        $role = Role::findOrCreate('admin_desa');
        $role->givePermissionTo([$viewAny, $create]);

        $authorizedUser = User::factory()->create();
        $authorizedUser->assignRole($role);

        $unauthorizedUser = User::factory()->create();

        $this->actingAs($authorizedUser)
            ->get('/admin/agendas')
            ->assertOk();

        $this->assertTrue($authorizedUser->can('viewAny', Agenda::class));
        $this->assertTrue($authorizedUser->can('create', Agenda::class));
        $this->assertFalse($authorizedUser->can('delete', $agenda));

        $this->assertFalse($unauthorizedUser->can('viewAny', Agenda::class));
        $this->assertFalse($unauthorizedUser->can('create', Agenda::class));
        $this->assertFalse($unauthorizedUser->can('update', $agenda));
        $this->assertFalse($unauthorizedUser->can('delete', $agenda));
    }
}
