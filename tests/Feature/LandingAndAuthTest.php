<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LandingAndAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_landing_page_displays_hero_pillars_and_skylabyu_highlights(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get('/');

        $response->assertOk()
            ->assertSee('TALENTOPIA')
            ->assertSee('Tempat Skill Bertemu')
            ->assertSee('Talentopia Agency')
            ->assertSee('Talentopia Arena')
            ->assertSee('Talentopia Academy')
            ->assertSee('B2B Partner SMK')
            ->assertSee('Sistem Escrow Aman')
            ->assertSee('Quality Control Skylabyu')
            ->assertSee('Kenali Komunitas Skylabyu')
            ->assertSee('Lacak Pesanan');
    }

    public function test_all_navigation_placeholder_routes_return_200(): void
    {
        foreach ([
            '/agency',
            '/arena',
            '/academy',
            '/partner-smk',
            '/skylabyu',
            '/track',
            '/login',
            '/register',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_user_can_register_as_customer_or_worker_and_cannot_register_as_admin(): void
    {
        $this->post('/register', [
            'name' => 'Siti Customer',
            'email' => 'siti.customer@example.com',
            'whatsapp' => '6281234567890',
            'role' => 'customer',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'siti.customer@example.com',
            'role' => 'customer',
        ]);

        $this->post('/logout')->assertRedirect(route('home'));

        $this->post('/register', [
            'name' => 'Andi Worker',
            'email' => 'andi.worker@example.com',
            'whatsapp' => '6281234567891',
            'role' => 'worker',
            'alias_name' => 'CodeWizard #88',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', [
            'email' => 'andi.worker@example.com',
            'role' => 'worker',
            'alias_name' => 'CodeWizard #88',
        ]);

        $this->post('/logout')->assertRedirect(route('home'));

        $this->post('/register', [
            'name' => 'Invalid Admin',
            'email' => 'hack.admin@example.com',
            'whatsapp' => '6281234567892',
            'role' => 'admin',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('role');
    }

    public function test_user_can_login_logout_and_role_middleware_enforces_access(): void
    {
        $this->seed(DatabaseSeeder::class);

        // Guest redirected to login
        $this->get('/admin/panel')->assertRedirect(route('login'));
        $this->get('/dashboard')->assertRedirect(route('login'));

        // Customer login
        $this->post('/login', [
            'email' => 'customer@talentopia.id',
            'password' => 'password',
        ])->assertRedirect(route('dashboard'));

        $this->get('/dashboard')->assertOk();
        $this->get('/customer/panel')->assertOk();
        $this->get('/admin/panel')->assertForbidden();
        $this->get('/talent/panel')->assertForbidden();

        $this->post('/logout')->assertRedirect(route('home'));

        // Booster allowed on talent panel
        $booster = User::where('email', 'booster@talentopia.id')->firstOrFail();
        $this->actingAs($booster)->get('/talent/panel')->assertOk();
        $this->actingAs($booster)->get('/qc/panel')->assertForbidden();

        // Admin allowed on admin panel
        $admin = User::where('email', 'admin@talentopia.id')->firstOrFail();
        $this->actingAs($admin)->get('/admin/panel')->assertOk();
    }
}
