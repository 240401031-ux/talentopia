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
        Schema::create('b2b_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('school_name');
            $table->string('city_riau')->index();
            $table->string('pic_name');
            $table->string('pic_whatsapp');
            $table->enum('program_type', [
                'guru_tamu',
                'workshop_ukk',
                'kurikulum_link_match',
                'program_pkl',
            ])->index();
            $table->text('message');
            $table->enum('status', ['new', 'contacted', 'mou_signed', 'closed'])
                ->default('new')
                ->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('b2b_inquiries');
    }
};
