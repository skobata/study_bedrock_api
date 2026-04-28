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
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (!Schema::hasColumn('users', 'user_type')) {
                    $table->string('user_type')->comment('ユーザーの種類（Enums/UserType）');
                    $table->timestamp('deleted_at')->nullable()->comment('論理削除のタイムスタンプ');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'user_type')) {
                    $table->dropColumn('user_type');
                    $table->dropColumn('deleted_at');
                }
            });
        }
    }
};
