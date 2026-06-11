<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class VitalSign extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'visit_id',
		'systolic_bp',
		'diastolic_bp',
		'pulse_rate',
		'temperature',
		'respiratory_rate',
		'weight',
		'height'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'temperature' => 'float',
		'weight' => 'float',
		'height' => 'float',
		'created_at' => 'datetime',
		'updated_at' => 'datetime'
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function visit()
    {
        return $this->belongsTo(Visit::class, 'visit_id', 'id');
    }

    // @enddbml-sync:relations
}