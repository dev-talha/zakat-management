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
        Schema::table('beneficiaries', function (Blueprint $table) {
            // Shariah & Policy Gates
            $table->string('is_muslim', 20)->default('unknown')->after('zakat_category');
            $table->string('is_syed_family', 20)->default('unknown')->after('is_muslim');
            $table->string('received_other_zakat', 20)->default('no')->after('is_syed_family');

            // Household Demographics
            $table->unsignedInteger('total_family_members')->default(1)->after('received_other_zakat');
            $table->unsignedInteger('number_of_earning_members')->default(0)->after('total_family_members');
            $table->unsignedInteger('number_of_dependent_members')->default(0)->after('number_of_earning_members');
            $table->unsignedInteger('number_of_children')->default(0)->after('number_of_dependent_members');
            $table->unsignedInteger('number_of_elderly_members')->default(0)->after('number_of_children');
            $table->unsignedInteger('number_of_disabled_members')->default(0)->after('number_of_elderly_members');

            // Shared Economic Breakdown
            $table->decimal('family_monthly_income_bdt', 12, 2)->default(0)->after('number_of_disabled_members');
            $table->decimal('monthly_assistance_amount_bdt', 12, 2)->default(0)->after('family_monthly_income_bdt');
            $table->decimal('monthly_essential_need_bdt', 12, 2)->default(0)->after('monthly_assistance_amount_bdt');
            $table->decimal('monthly_rent_bdt', 12, 2)->default(0)->after('monthly_essential_need_bdt');
            $table->decimal('monthly_medical_cost_bdt', 12, 2)->default(0)->after('monthly_rent_bdt');
            $table->decimal('total_asset_value_bdt', 12, 2)->default(0)->after('monthly_medical_cost_bdt');
            $table->decimal('productive_asset_value_bdt', 12, 2)->default(0)->after('total_asset_value_bdt');
            $table->string('owns_nisab_gold_silver', 20)->default('unknown')->after('productive_asset_value_bdt');

            // Hardship Signals & Consent
            $table->string('food_security_status', 50)->default('enough')->after('owns_nisab_gold_silver');
            $table->unsignedSmallInteger('meals_per_day')->nullable()->after('food_security_status');
            $table->string('living_arrangement', 50)->default('own_house')->after('meals_per_day');
            $table->string('has_disability_flag', 20)->default('no')->after('living_arrangement');
            $table->string('has_serious_illness_flag', 20)->default('no')->after('has_disability_flag');
            $table->decimal('requested_support_amount_bdt', 12, 2)->default(0)->after('has_serious_illness_flag');
            $table->text('applicant_need_summary')->nullable()->after('requested_support_amount_bdt');
            $table->boolean('data_consent')->default(false)->after('applicant_need_summary');
            $table->boolean('truthful_declaration')->default(false)->after('data_consent');

            // Multi-Category Selection & Dynamic Data
            $table->json('applied_categories_json')->nullable()->after('truthful_declaration');
            $table->json('category_eligibility_answers_json')->nullable()->after('applied_categories_json');
            $table->json('category_scoring_answers_json')->nullable()->after('category_eligibility_answers_json');

            // Derived Financial Ratios & Rule Engine Outputs
            $table->json('auto_eligible_categories_json')->nullable()->after('category_scoring_answers_json');
            $table->json('auto_reason_codes_json')->nullable()->after('auto_eligible_categories_json');
            $table->json('calculated_ratios_json')->nullable()->after('auto_reason_codes_json');

            // ML Model Metadata & Score
            $table->decimal('ml_priority_score', 5, 2)->nullable()->after('calculated_ratios_json');
            $table->string('ml_model_version', 50)->nullable()->after('ml_priority_score');
            $table->json('ml_feature_vector_json')->nullable()->after('ml_model_version');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('beneficiaries', function (Blueprint $table) {
            $table->dropColumn([
                'is_muslim', 'is_syed_family', 'received_other_zakat',
                'total_family_members', 'number_of_earning_members', 'number_of_dependent_members',
                'number_of_children', 'number_of_elderly_members', 'number_of_disabled_members',
                'family_monthly_income_bdt', 'monthly_assistance_amount_bdt', 'monthly_essential_need_bdt',
                'monthly_rent_bdt', 'monthly_medical_cost_bdt', 'total_asset_value_bdt', 'productive_asset_value_bdt',
                'owns_nisab_gold_silver', 'food_security_status', 'meals_per_day', 'living_arrangement',
                'has_disability_flag', 'has_serious_illness_flag', 'requested_support_amount_bdt',
                'applicant_need_summary', 'data_consent', 'truthful_declaration',
                'applied_categories_json', 'category_eligibility_answers_json', 'category_scoring_answers_json',
                'auto_eligible_categories_json', 'auto_reason_codes_json', 'calculated_ratios_json',
                'ml_priority_score', 'ml_model_version', 'ml_feature_vector_json'
            ]);
        });
    }
};
