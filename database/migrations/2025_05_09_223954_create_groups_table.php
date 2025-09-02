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
        Schema::create('group_members', function (Blueprint $table) {
            // No primary key needed for a simple pivot table
            $table->foreignId('member_id')->constrained()->onDelete('cascade');
            $table->foreignId('group_id')->constrained()->onDelete('cascade');
            $table->timestamp('joined_at')->useCurrent(); // Optional: tracks join date
            $table->timestamps(); // Adds created_at and updated_at for the relationship record

            // Define composite primary key to ensure a member can only be in a group once
            $table->primary(['member_id', 'group_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('group_members');
    }
};