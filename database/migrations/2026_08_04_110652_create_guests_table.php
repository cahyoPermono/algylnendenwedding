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
        Schema::create('guests', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->default('umum'); // keluarga-nenden, keluarga-algyl, teman-nenden, teman-algyl, kantor, umum
            $table->integer('max_guests')->default(2);
            $table->string('phone')->nullable();
            $table->enum('rsvp_status', ['pending', 'confirmed', 'declined'])->default('pending');
            $table->timestamp('rsvp_at')->nullable();
            $table->integer('attendee_count')->default(0);
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('guests');
    }
};
