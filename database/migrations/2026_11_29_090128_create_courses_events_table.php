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
        Schema::create('courses_events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('type', ['bootcamp', 'webinar', 'hackathon'])->index();
            $table->text('description');
            $table->decimal('price', 12, 2)->default(0);
            $table->dateTime('schedule');
            $table->string('mentor_name');
            $table->integer('quota');
            $table->enum('location_type', ['online', 'offline_riau'])->index();
            $table->boolean('is_open')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('courses_events');
    }
};
