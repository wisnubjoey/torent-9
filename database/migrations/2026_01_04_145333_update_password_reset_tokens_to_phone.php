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
        // Add phone column to password_reset_tokens table
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('email');
        });

        // Drop email column and make phone the primary key
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->dropColumn('email');
            $table->primary('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert to email as primary key
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->dropPrimary();
            $table->string('email')->nullable()->after('phone');
        });

        // Drop phone column and make email the primary key
        Schema::table('password_reset_tokens', function (Blueprint $table) {
            $table->dropColumn('phone');
            $table->primary('email');
        });
    }
};
