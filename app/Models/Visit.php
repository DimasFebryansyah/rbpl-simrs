<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    use HasFactory;

    // @dbml-sync:table-property
    
    // @enddbml-sync:table-property

    // @dbml-sync:fillable
    protected $fillable = [
        'patient_id',
		'doctor_id',
		'poly_id',
		'queue_id',
		'visit_type',
		'visit_date',
		'status',
		'locked_at'
    ];
    // @enddbml-sync:fillable

    // @dbml-sync:casts
    protected $casts = [
        'visit_date' => 'datetime',
		'locked_at' => 'datetime',
		'created_at' => 'datetime',
		'updated_at' => 'datetime'
    ];
    // @enddbml-sync:casts

    // @dbml-sync:relations
    public function patient()
    {
        return $this->belongsTo(Patient::class, 'patient_id', 'id');
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class, 'doctor_id', 'id');
    }

    public function poly()
    {
        return $this->belongsTo(Poly::class, 'poly_id', 'id');
    }

    public function queue()
    {
        return $this->belongsTo(Queue::class, 'queue_id', 'id');
    }

    public function soapNotes()
    {
        return $this->hasMany(SoapNote::class, 'visit_id', 'id');
    }

    public function vitalSigns()
    {
        return $this->hasMany(VitalSign::class, 'visit_id', 'id');
    }

    public function visitDiagnoses()
    {
        return $this->hasMany(VisitDiagnosis::class, 'visit_id', 'id');
    }

    public function codingRecords()
    {
        return $this->hasMany(CodingRecord::class, 'visit_id', 'id');
    }

    public function labOrders()
    {
        return $this->hasMany(LabOrder::class, 'visit_id', 'id');
    }

    public function radiologyOrders()
    {
        return $this->hasMany(RadiologyOrder::class, 'visit_id', 'id');
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class, 'visit_id', 'id');
    }

    public function triageAssessments()
    {
        return $this->hasMany(TriageAssessment::class, 'visit_id', 'id');
    }

    public function igdTrackings()
    {
        return $this->hasMany(IgdTracking::class, 'visit_id', 'id');
    }

    public function nursingCarePlans()
    {
        return $this->hasMany(NursingCarePlan::class, 'visit_id', 'id');
    }

    public function nursingNotes()
    {
        return $this->hasMany(NursingNote::class, 'visit_id', 'id');
    }

    public function admissions()
    {
        return $this->hasMany(Admission::class, 'visit_id', 'id');
    }

    public function invoices()
    {
        return $this->hasMany(Invoice::class, 'visit_id', 'id');
    }

    // @enddbml-sync:relations
}