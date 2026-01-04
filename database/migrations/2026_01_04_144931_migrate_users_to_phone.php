<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Clear existing users (development environment)
        // This removes any existing users to allow dropping the email column
        DB::table('users')->truncate();
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No reverse action needed for truncate
        // In production, you would implement proper data migration
    }
};
