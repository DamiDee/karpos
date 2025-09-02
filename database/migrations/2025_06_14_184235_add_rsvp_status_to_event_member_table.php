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
        Schema::table('event_member', function (Blueprint $table) {
            // Add a status for RSVP: pending, accepted, declined
            $table->string('rsvp_status')->default('pending')->after('member_id');
            // Add a timestamp for when they RSVP'd
            $table->timestamp('rsvp_at')->nullable()->after('rsvp_status');
            // Add optional notes for RSVP (e.g., dietary restrictions)
            $table->text('rsvp_notes')->nullable()->after('rsvp_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('event_member', function (Blueprint $table) {
            $table->dropColumn(['rsvp_status', 'rsvp_at', 'rsvp_notes']);
        });
    }
};
