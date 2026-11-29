<?php

namespace Tests\Feature;

use App\Models\B2bInquiry;
use App\Models\CourseEvent;
use App\Models\Enrollment;
use App\Models\Order;
use App\Models\OrderDetail;
use App\Models\OrderLog;
use App\Models\Service;
use App\Models\SkylabyuProfile;
use App\Models\User;
use App\Models\Withdrawal;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseArchitectureTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_talentopia_tables_and_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('users', [
            'role',
            'whatsapp',
            'is_verified',
            'wallet_balance',
            'alias_name',
        ]));

        foreach ([
            'skylabyu_profiles',
            'services',
            'orders',
            'order_details',
            'order_logs',
            'courses_events',
            'enrollments',
            'b2b_inquiries',
            'withdrawals',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Table {$table} should exist.");
        }
    }

    public function test_database_seeder_populates_expected_records_and_relationships(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(5, User::count());
        $this->assertSame('admin', User::where('email', 'admin@talentopia.id')->value('role'));
        $this->assertSame('qc', User::where('email', 'qc@talentopia.id')->value('role'));
        $this->assertSame('worker', User::where('email', 'worker@talentopia.id')->value('role'));
        $this->assertSame('booster', User::where('email', 'booster@talentopia.id')->value('role'));
        $this->assertSame('customer', User::where('email', 'customer@talentopia.id')->value('role'));

        $this->assertSame(5, Service::where('pillar', 'agency')->count());
        $this->assertSame(5, Service::where('pillar', 'arena')->count());

        $this->assertSame(3, SkylabyuProfile::where('section_type', 'mentor')->count());
        $this->assertSame(4, SkylabyuProfile::where('section_type', 'portfolio')->count());
        $this->assertSame(2, SkylabyuProfile::where('section_type', 'event')->count());

        $this->assertSame(3, CourseEvent::count());
        $this->assertSame(1, Enrollment::count());
        $this->assertSame(1, B2bInquiry::count());
        $this->assertSame(1, Withdrawal::count());

        $agencyOrder = Order::where('invoice_code', 'TLP-AGY-2026001')->firstOrFail();
        $arenaOrder = Order::where('invoice_code', 'TLP-ARN-2026001')->firstOrFail();

        $this->assertNotNull($agencyOrder->customer);
        $this->assertNotNull($agencyOrder->worker);
        $this->assertInstanceOf(Service::class, $agencyOrder->service);
        $this->assertInstanceOf(OrderDetail::class, $agencyOrder->detail);
        $this->assertCount(3, $agencyOrder->logs);

        $this->assertNull($arenaOrder->customer);
        $this->assertSame('booster', $arenaOrder->worker->role);
        $this->assertCount(3, $arenaOrder->logs);

        $firstLog = $arenaOrder->logs()->first();
        $this->assertInstanceOf(OrderLog::class, $firstLog);
        $this->assertInstanceOf(Order::class, $firstLog->order);
        $this->assertInstanceOf(User::class, $firstLog->updater);

        $worker = User::where('email', 'worker@talentopia.id')->firstOrFail();
        $this->assertCount(1, $worker->workerOrders);
        $this->assertCount(1, $worker->withdrawals);

        $customer = User::where('email', 'customer@talentopia.id')->firstOrFail();
        $this->assertCount(1, $customer->customerOrders);
        $this->assertCount(1, $customer->coursesEvents);
    }

    public function test_game_credentials_are_encrypted_in_database_and_hidden_from_serialization(): void
    {
        $this->seed(DatabaseSeeder::class);

        $arenaOrder = Order::where('invoice_code', 'TLP-ARN-2026001')->firstOrFail();
        $detail = $arenaOrder->detail;

        $this->assertIsArray($detail->encrypted_game_creds);
        $this->assertSame('Moonton', $detail->encrypted_game_creds['login_method']);

        $rawValue = DB::table('order_details')
            ->where('id', $detail->id)
            ->value('encrypted_game_creds');

        $this->assertIsString($rawValue);
        $this->assertStringNotContainsString('SecretDemoPass#2026', $rawValue);
        $this->assertArrayNotHasKey('encrypted_game_creds', $detail->toArray());
    }

    public function test_database_seeder_is_idempotent(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(5, User::count());
        $this->assertSame(10, Service::count());
        $this->assertSame(9, SkylabyuProfile::count());
        $this->assertSame(3, CourseEvent::count());
        $this->assertSame(2, Order::count());
    }
}
