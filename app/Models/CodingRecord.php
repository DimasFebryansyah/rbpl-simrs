<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CodingRecord extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'visit_id',
		'primary_icd10_id',
		'primary_icd9cm_id',
		'verified_by',
		'verified_at',
		'notes'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'verified_at' => 'datetime'
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function visit()
    {
        return $this->belongsTo(Visit::class, 'visit_id', 'id');
    }

    public function icd10()
    {
        return $this->belongsTo(Icd10::class, 'primary_icd10_id', 'id');
    }

    public function icd9cm()
    {
        return $this->belongsTo(Icd9cm::class, 'primary_icd9cm_id', 'id');
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'verified_by', 'id');
    }

    // @enddbml-sync:relations
}