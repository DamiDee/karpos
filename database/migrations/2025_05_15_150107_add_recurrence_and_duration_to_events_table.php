<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB; // Import DB facade for column rename


return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('events', function (Blueprint $table) {
            // Add duration in minutes (nullable)
            $table->integer('duration')->nullable()->after('date');

            // Add recurrence columns (all nullable)
            // Type of recurrence: 'none', 'daily', 'weekly', 'monthly', 'yearly'
            $table->enum('recurrence_type', ['none', 'daily', 'weekly', 'monthly', 'yearly'])->default('none')->after('duration');
            // Interval for recurrence (e.g., every 1 week, every 2 months)
            $table->integer('recurrence_interval')->nullable()->default(1)->after('recurrence_type');
            // JSON for complex rules like days of the week (for weekly), days of the month (for monthly)
            $table->json('recurrence_days')->nullable()->after('recurrence_interval'); // e.g., [0, 6] for Sunday and Saturday
            // End date for the recurrence
            $table->date('recurrence_until')->nullable()->after('recurrence_days');


        });

        // Rename the existing 'date' column to 'start_date'
        // Using DB facade for renaming as it can be more reliable across DBs than Schema::renameColumn
        Schema::table('events', function (Blueprint $table) {
             $table->renameColumn('date', 'start_date');
         });

         // Note: If using SQLite, renameColumn might require a different approach or raw SQL

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('events', function (Blueprint $table) {
             // Rename the column back
             $table->renameColumn('start_date', 'date');
         });

        Schema::table('events', function (Blueprint $table) {
            // Drop the added columns
            $table->dropColumn([
                'duration',
                'recurrence_type',
                'recurrence_interval',
                'recurrence_days',
                'recurrence_until',
            ]);
        });
    }
};