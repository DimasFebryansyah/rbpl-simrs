<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ward extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'name',
		'class',
		'daily_rate'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'daily_rate' => 'float'
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function wardBeds()
    {
        return $this->hasMany(WardBed::class, 'ward_id', 'id');
    }

    // @enddbml-sync:relations
}