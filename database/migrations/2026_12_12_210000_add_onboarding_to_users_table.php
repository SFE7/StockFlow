<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (! Schema::hasColumn('users', 'onboarding_stage')) {
                    // Existing users default to 'completed' so they do not see the first-login onboarding
                    $table->string('onboarding_stage', 20)->default('completed')->after('locale');
                }
                if (! Schema::hasColumn('users', 'onboarding_step')) {
                    $table->unsignedTinyInteger('onboarding_step')->default(0)->after('onboarding_stage');
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('users')) {
            Schema::table('users', function (Blueprint $table) {
                if (Schema::hasColumn('users', 'onboarding_step')) {
                    $table->dropColumn('onboarding_step');
                }
                if (Schema::hasColumn('users', 'onboarding_stage')) {
                    $table->dropColumn('onboarding_stage');
                }
            });
        }
    }
};
