<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WardBed extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'ward_id',
		'bed_number',
		'status'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function ward()
    {
        return $this->belongsTo(Ward::class, 'ward_id', 'id');
    }

    public function admissions()
    {
        return $this->hasMany(Admission::class, 'ward_bed_id', 'id');
    }

    public function bedTransfers()
    {
        return $this->hasMany(BedTransfer::class, 'from_bed_id', 'id');
    }

    // @enddbml-sync:relations
}