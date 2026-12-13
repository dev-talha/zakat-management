<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->foreignId('organization_id')
                ->nullable()
                ->after('beneficiary_id')
                ->constrained('organizations')
                ->nullOnDelete();
        });

        // Backfill organization_id from existing volunteer assignments if any
        DB::statement('
            UPDATE cases c
            INNER JOIN (
                SELECT case_id, MIN(organization_id) AS org_id
                FROM case_volunteer_assignments
                GROUP BY case_id
            ) a ON c.id = a.case_id
            SET c.organization_id = a.org_id
            WHERE c.organization_id IS NULL
        ');
    }

    public function down(): void
    {
        Schema::table('cases', function (Blueprint $table) {
            $table->dropConstrainedForeignId('organization_id');
        });
    }
};
