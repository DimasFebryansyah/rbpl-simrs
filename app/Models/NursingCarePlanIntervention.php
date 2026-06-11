<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class NursingCarePlanIntervention extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'nursing_care_plan_id',
		'nursing_intervention_id'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function nursingCarePlan()
    {
        return $this->belongsTo(NursingCarePlan::class, 'nursing_care_plan_id', 'id');
    }

    public function nursingIntervention()
    {
        return $this->belongsTo(NursingIntervention::class, 'nursing_intervention_id', 'id');
    }

    // @enddbml-sync:relations
}