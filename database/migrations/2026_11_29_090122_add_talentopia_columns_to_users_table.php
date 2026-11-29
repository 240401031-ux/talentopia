<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->enum('role', ['admin', 'qc', 'worker', 'booster', 'customer'])
                ->default('customer')
                ->after('password');
            $table->string('whatsapp')->nullable()->after('role');
            $table->boolean('is_verified')->default(false)->after('whatsapp');
            $table->decimal('wallet_balance', 15, 2)->default(0)->after('is_verified');
            $table->string('alias_name')->nullable()->after('wallet_balance');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'whatsapp',
                'is_verified',
                'wallet_balance',
                'alias_name',
            ]);
        });
    }
};
