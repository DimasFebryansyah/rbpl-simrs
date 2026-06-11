<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IgdTracking extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    protected $table = 'igd_tracking';
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'visit_id',
		'current_stage',
		'notes'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function visit()
    {
        return $this->belongsTo(Visit::class, 'visit_id', 'id');
    }

    // @enddbml-sync:relations
}