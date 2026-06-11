<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Queue extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'patient_id',
		'poly_id',
		'doctor_id',
		'queue_type',
		'queue_number',
		'queue_date',
		'status'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'queue_date' => 'date',
		'created_at' => 'datetime',
		'updated_at' => 'datetime'
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'id');
    }

    public function poly()
    {
        return $this->belongsTo(Poly::class, 'poly_id', 'id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', 'id');
    }

    public function visits()
    {
        return $this->hasMany(Visit::class, 'queue_id', 'id');
    }

    // @enddbml-sync:relations
}