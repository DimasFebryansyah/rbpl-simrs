<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BedTransfer extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'admission_id',
		'from_bed_id',
		'to_bed_id',
		'transferred_at',
		'notes'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'transferred_at' => 'datetime'
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function admission()
    {
        return $this->belongsTo(Admission::class, 'admission_id', 'id');
    }

    public function wardBed()
    {
        return $this->belongsTo(WardBed::class, 'from_bed_id', 'id');
    }

    public function wardBed()
    {
        return $this->belongsTo(WardBed::class, 'to_bed_id', 'id');
    }

    // @enddbml-sync:relations
}