<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Icd10 extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    protected $table = 'icd10';
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'code',
		'name'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function visitDiagnoses()
    {
        return $this->hasMany(VisitDiagnosis::class, 'icd10_id', 'id');
    }

    public function codingRecords()
    {
        return $this->hasMany(CodingRecord::class, 'primary_icd10_id', 'id');
    }

    // @enddbml-sync:relations
}