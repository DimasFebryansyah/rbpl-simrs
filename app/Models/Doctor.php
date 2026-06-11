<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Doctor extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'full_name',
		'specialization',
		'sip_number',
		'phone'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'created_at' => 'datetime',
		'updated_at' => 'datetime'
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function queues()
    {
        return $this->hasMany(Queue::class, 'doctor_id', 'id');
    }

    public function visits()
    {
        return $this->hasMany(Visit::class, 'doctor_id', 'id');
    }

    public function labOrders()
    {
        return $this->hasMany(LabOrder::class, 'doctor_id', 'id');
    }

    public function radiologyOrders()
    {
        return $this->hasMany(RadiologyOrder::class, 'doctor_id', 'id');
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'doctor_id', 'id');
    }

    // @enddbml-sync:relations
}