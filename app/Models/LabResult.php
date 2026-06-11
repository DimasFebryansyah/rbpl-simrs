<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabResult extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'lab_order_item_id',
		'result_value',
		'reference_min',
		'reference_max',
		'flag'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'reference_min' => 'float',
		'reference_max' => 'float'
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function labOrderItem()
    {
        return $this->belongsTo(LabOrderItem::class, 'lab_order_item_id', 'id');
    }

    // @enddbml-sync:relations
}