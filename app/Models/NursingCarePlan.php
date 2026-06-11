<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NursingCarePlan extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'visit_id',
		'nursing_diagnosis_id',
		'notes'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function visit()
    {
        return $this->belongsTo(Visit::class, 'visit_id', 'id');
    }

    public function nursingDiagnosis()
    {
        return $this->belongsTo(NursingDiagnosis::class, 'nursing_diagnosis_id', 'id');
    }

    public function nursingCarePlanInterventions()
    {
        return $this->hasMany(NursingCarePlanIntervention::class, 'nursing_care_plan_id', 'id');
    }

    // @enddbml-sync:relations
}