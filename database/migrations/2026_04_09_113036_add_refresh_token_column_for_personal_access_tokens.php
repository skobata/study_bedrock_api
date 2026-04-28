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
        if (Schema::hasTable('personal_access_tokens')) {
            if (!Schema::hasColumn('personal_access_tokens', 'refresh_token') && !Schema::hasColumn('personal_access_tokens', 'refresh_expires_at')) {
                Schema::table('personal_access_tokens', function (Blueprint $table) {
                    $table->string('refresh_token', 64)->unique()->nullable();
                    $table->timestamp('refresh_expires_at')->nullable();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('personal_access_tokens')) {
            if (Schema::hasColumn('personal_access_tokens', 'refresh_token') && Schema::hasColumn('personal_access_tokens', 'refresh_expires_at')) {
                Schema::table('personal_access_tokens', function (Blueprint $table) {
                    $table->dropColumn(['refresh_token', 'refresh_expires_at']);
                });
            }
        }
    }
};
