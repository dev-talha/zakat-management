<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->json('gov_allowances_json')->nullable()->after('ai_verification_status');
            $table->timestamp('gov_allowance_checked_at')->nullable()->after('gov_allowances_json');
        });
    }

    public function down(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->dropColumn(['gov_allowances_json', 'gov_allowance_checked_at']);
        });
    }
};
