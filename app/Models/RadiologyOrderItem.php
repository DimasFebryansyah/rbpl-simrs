<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RadiologyOrderItem extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'radiology_order_id',
		'radiology_exam_id'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function radiologyOrder()
    {
        return $this->belongsTo(RadiologyOrder::class, 'radiology_order_id', 'id');
    }

    public function radiologyExam()
    {
        return $this->belongsTo(RadiologyExam::class, 'radiology_exam_id', 'id');
    }

    // @enddbml-sync:relations
}