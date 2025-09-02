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
        Schema::table('members', function (Blueprint $table) {
            // Add the user_id column (nullable foreign key)
            $table->foreignId('user_id')->nullable()->constrained()->after('id')->onDelete('set null'); // Use onDelete('set null') or 'cascade'

            // Note: using after('id') to place it early in the table structure
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('members', function (Blueprint $table) {
            // Drop the foreign key constraint first
            $table->dropConstrainedForeignId('user_id');
            // Then drop the column
            $table->dropColumn('user_id');
        });
    }
};