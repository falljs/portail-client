<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
     protected $fillable = [
        'company_id',
        'insurance_company_id',
        'name',
        'contract_number',
        'start_date',
        'end_date',
        'status',
        'broker_contact',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date'   => 'date',
    ];

    public function company()
    {
        return $this->belongsTo(Companie::class);
    }

    public function insuranceCompany()
    {
        return $this->belongsTo(InsuranceCompany::class);
    }

    public function certificates()
    {
        return $this->hasMany(Certificate::class);
    }

    public function claims()
    {
        return $this->hasMany(Claim::class);
    }
}
