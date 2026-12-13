<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CaseVolunteerAssignment extends Model
{
    protected $fillable = [
        'case_id',
        'volunteer_id',
        'organization_id',
        'role',
        'assigned_by',
    ];

    public function caseRecord()
    {
        return $this->belongsTo(CaseRecord::class, 'case_id');
    }

    public function volunteer()
    {
        return $this->belongsTo(Volunteer::class);
    }

    public function organization()
    {
        return $this->belongsTo(Organization::class);
    }

    public function assigner()
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }
}
