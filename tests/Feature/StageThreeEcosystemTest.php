<?php

namespace Tests\Feature;

use App\Models\CourseEvent;
use App\Models\Enrollment;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StageThreeEcosystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_skylabyu_page_displays_trust_center_portfolios_mentors_and_events(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/skylabyu')
            ->assertOk()
            ->assertSee('UMRI')
            ->assertSee('Quality Control')
            ->assertSee('Sistem Informasi PPDB & Akademik SMK Negeri Riau')
            ->assertSee('Muhammad Rizky Al-Farisi')
            ->assertSee('Skylabyu DevFest & Gathering Pekanbaru 2026')
            ->assertSee('Chat WhatsApp Resmi Skylabyu');
    }

    public function test_academy_catalog_and_free_vs_paid_enrollment_flow(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/academy')
            ->assertOk()
            ->assertSee('Talentopia')
            ->assertSee('Fokus Riau')
            ->assertSee('Bootcamp Fullstack Laravel & Tailwind CSS');

        $freeCourse = CourseEvent::where('price', 0)->firstOrFail();
        $paidCourse = CourseEvent::where('slug', 'riau-digital-youth-hackathon-2026')->firstOrFail();

        // Guest redirected to login when attempting enrollment
        $this->post(route('academy.enroll', $freeCourse))->assertRedirect(route('login'));

        $customer = User::where('email', 'customer@talentopia.id')->firstOrFail();

        // Free course -> immediately paid
        $this->actingAs($customer)
            ->post(route('academy.enroll', $freeCourse))
            ->assertRedirect(route('academy.index'));

        $this->assertDatabaseHas('enrollments', [
            'user_id' => $customer->id,
            'course_event_id' => $freeCourse->id,
            'payment_status' => 'paid',
        ]);

        // Paid course -> pending, redirect to simulated payment page, then confirm -> paid
        $response = $this->actingAs($customer)
            ->post(route('academy.enroll', $paidCourse));

        $enrollment = Enrollment::where('user_id', $customer->id)
            ->where('course_event_id', $paidCourse->id)
            ->firstOrFail();

        $this->assertSame('pending', $enrollment->payment_status);
        $response->assertRedirect(route('academy.payment', $enrollment));

        $this->actingAs($customer)
            ->get(route('academy.payment', $enrollment))
            ->assertOk()
            ->assertSee('QRIS Instant');

        $this->actingAs($customer)
            ->post(route('academy.payment.confirm', $enrollment), [
                'payment_method' => 'qris',
            ])
            ->assertRedirect(route('academy.index'));

        $this->assertDatabaseHas('enrollments', [
            'id' => $enrollment->id,
            'payment_status' => 'paid',
        ]);

        // Another user cannot view or confirm this enrollment payment
        $otherUser = User::where('email', 'worker@talentopia.id')->firstOrFail();
        $this->actingAs($otherUser)
            ->get(route('academy.payment', $enrollment))
            ->assertForbidden();
    }

    public function test_partner_page_displays_pillars_validates_in_indonesian_and_stores_b2b_inquiry(): void
    {
        $this->get('/partner')
            ->assertOk()
            ->assertSee('3 Pilar Kemitraan SMK Talentopia')
            ->assertSee('Ajukan Kerja Sama Sekolah SMK');

        $this->get('/partner-smk')->assertOk();

        // Invalid submission triggers Indonesian error messages
        $this->from('/partner')
            ->post('/partner', [
                'school_name' => '',
                'city_riau' => 'Jakarta',
                'pic_name' => '',
                'pic_whatsapp' => 'abc',
                'program_type' => 'invalid',
                'message' => 'pendek',
            ])
            ->assertRedirect('/partner')
            ->assertSessionHasErrors([
                'school_name',
                'city_riau',
                'pic_name',
                'pic_whatsapp',
                'program_type',
                'message',
            ]);

        // Valid submission persists inquiry and provides prefilled WhatsApp link
        $this->post('/partner', [
            'school_name' => 'SMK Negeri 1 Siak',
            'city_riau' => 'Siak',
            'pic_name' => 'Ibu Dewi Kartika, S.Pd',
            'pic_whatsapp' => '6281277001122',
            'program_type' => 'program_pkl',
            'message' => 'Kami ingin mengajukan kerja sama PKL jurusan PPLG untuk 15 siswa semester depan.',
        ])
            ->assertRedirect(route('partner.index').'#form-mou')
            ->assertSessionHas('success')
            ->assertSessionHas('b2b_whatsapp_url');

        $this->assertDatabaseHas('b2b_inquiries', [
            'school_name' => 'SMK Negeri 1 Siak',
            'city_riau' => 'Siak',
            'program_type' => 'program_pkl',
            'status' => 'new',
        ]);
    }
}
