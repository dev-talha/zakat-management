<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Beneficiary extends Model
{
    use SoftDeletes;

    /**
     * The recognized Zakat categories (asnaf) selectable on applications.
     * Single source of truth — reused by forms, validation and display.
     * (Amil/administrators is an institutional category, not a self-applied one,
     * so it is intentionally excluded from the applicant list.)
     */
    public const ZAKAT_CATEGORIES = [
        'faqir'        => ['en' => 'Faqir',              'bn' => 'অত্যন্ত দরিদ্র',       'icon' => '😔'],
        'miskin'       => ['en' => 'Miskin',             'bn' => 'অভাবী',                'icon' => '🏚️'],
        'muallaf'      => ['en' => 'Muallafatul Qulub',  'bn' => 'অন্তর আকৃষ্টকরণ',      'icon' => '🤲'],
        'riqab'        => ['en' => 'Fir-Riqab',          'bn' => 'দাসত্ব/বন্দিত্ব মুক্তি', 'icon' => '⛓️'],
        'gharimin'     => ['en' => 'Gharimin',           'bn' => 'ঋণগ্রস্ত',              'icon' => '📉'],
        'fisabilillah' => ['en' => 'Fi Sabilillah',      'bn' => 'আল্লাহর পথে',          'icon' => '🕌'],
        'ibnussabil'   => ['en' => 'Ibnus Sabil',        'bn' => 'অসহায় মুসাফির',        'icon' => '🚶'],
    ];

    /** Valid category keys, for `Rule::in()` validation. */
    public static function zakatCategoryKeys(): array
    {
        return array_keys(self::ZAKAT_CATEGORIES);
    }

    /** Human-readable label for the stored category (handles legacy/blank values). */
    public function getZakatCategoryLabelAttribute(): string
    {
        return self::ZAKAT_CATEGORIES[$this->zakat_category]['en']
            ?? ($this->zakat_category ? ucfirst($this->zakat_category) : '—');
    }

    protected $fillable = [
        'user_id', 'application_no', 'primary_person_name', 'primary_person_name_bn',
        'gender', 'dob', 'identity_type', 'identity_no', 'mobile',
        'monthly_income', 'mobile_banking_provider', 'mobile_banking_account', 'category_specific_data_json',
        'total_assets_value', 'total_liabilities',
        'medical_status', 'disability_flag', 'disability_type',
        'education_level', 'employment_status', 'vulnerability_score', 'ai_score', 'ai_verification_status', 'ai_notes',
        'gov_allowances_json', 'gov_allowance_checked_at',
        'zakat_category', 'status', 'blacklist_flag', 'watchlist_flag',
        'duplicate_confidence_score', 'rejection_reason', 'branch_id', 'geo_area_id',

        // ML Zakat Form Features & Ratios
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
        'ml_priority_score', 'ml_model_version', 'ml_feature_vector_json',
    ];

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'gov_allowances_json' => 'array',
            'gov_allowance_checked_at' => 'datetime',
            'disability_flag' => 'boolean',
            'blacklist_flag' => 'boolean',
            'watchlist_flag' => 'boolean',
            'data_consent' => 'boolean',
            'truthful_declaration' => 'boolean',
            'category_specific_data_json' => 'array',
            'applied_categories_json' => 'array',
            'category_eligibility_answers_json' => 'array',
            'category_scoring_answers_json' => 'array',
            'auto_eligible_categories_json' => 'array',
            'auto_reason_codes_json' => 'array',
            'calculated_ratios_json' => 'array',
            'ml_feature_vector_json' => 'array',
            'ml_priority_score' => 'float',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function household()
    {
        return $this->hasOne(BeneficiaryHousehold::class);
    }

    public function geoArea()
    {
        return $this->belongsTo(GeographicArea::class, 'geo_area_id');
    }

    public function documents()
    {
        return $this->hasMany(BeneficiaryDocument::class);
    }

    public function cases()
    {
        return $this->hasMany(CaseRecord::class);
    }

    public function distributions()
    {
        return $this->hasMany(Distribution::class);
    }

    public function branch()
    {
        return $this->belongsTo(Branch::class);
    }

    public static function generateApplicationNo(): string
    {
        $prefix = 'BEN-' . date('Y') . '-';
        $last = static::where('application_no', 'like', $prefix . '%')
            ->orderBy('application_no', 'desc')
            ->value('application_no');
        $num = $last ? (int)substr($last, strlen($prefix)) + 1 : 1;
        return $prefix . str_pad($num, 6, '0', STR_PAD_LEFT);
    }
}
