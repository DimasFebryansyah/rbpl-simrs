<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabOrderItem extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'lab_order_id',
		'lab_test_id'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function labOrder()
    {
        return $this->belongsTo(LabOrder::class, 'lab_order_id', 'id');
    }

    public function labTest()
    {
        return $this->belongsTo(LabTest::class, 'lab_test_id', 'id');
    }

    public function labResults()
    {
        return $this->hasMany(LabResult::class, 'lab_order_item_id', 'id');
    }

    // @enddbml-sync:relations
}