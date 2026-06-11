<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Admission extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'patient_id',
		'visit_id',
		'ward_bed_id',
		'admitted_at',
		'discharged_at',
		'status'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'admitted_at' => 'datetime',
		'discharged_at' => 'datetime'
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'id');
    }

    public function visit()
    {
        return $this->belongsTo(Visit::class, 'visit_id', 'id');
    }

    public function wardBed()
    {
        return $this->belongsTo(WardBed::class, 'ward_bed_id', 'id');
    }

    public function bedTransfers()
    {
        return $this->hasMany(BedTransfer::class, 'admission_id', 'id');
    }

    public function dischargeSummaries()
    {
        return $this->hasMany(DischargeSummary::class, 'admission_id', 'id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'admission_id', 'id');
    }

    // @enddbml-sync:relations
}