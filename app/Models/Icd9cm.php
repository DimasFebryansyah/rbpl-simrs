<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Icd9cm extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    protected $table = 'icd9cm';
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
    public function codingRecords()
    {
        return $this->hasMany(CodingRecord::class, 'primary_icd9cm_id', 'id');
    }

    // @enddbml-sync:relations
}