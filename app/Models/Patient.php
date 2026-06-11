<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'medical_record_number',
		'national_id',
		'full_name',
		'gender',
		'birth_date',
		'phone',
		'address'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'birth_date' => 'date',
		'created_at' => 'datetime',
		'updated_at' => 'datetime'
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function queues()
    {
        return $this->hasMany(Queue::class, 'patient_id', 'id');
    }

    public function visits()
    {
        return $this->hasMany(Visit::class, 'patient_id', 'id');
    }

    public function surveyAnswers()
    {
        return $this->hasMany(SurveyAnswer::class, 'patient_id', 'id');
    }

    public function admissions()
    {
        return $this->hasMany(Admission::class, 'patient_id', 'id');
    }

    // @enddbml-sync:relations
}