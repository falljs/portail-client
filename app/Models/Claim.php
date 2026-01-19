<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//réclamations
class Claim extends Model
{
    protected $fillable = [
        'company_id',
        'contract_id',
        'reference',
        'type',
        'description',
        'incident_date',
        'status',
    ];

    protected $casts = [
        'incident_date' => 'date',
    ];

    protected static function booted()
    {
        static::creating(function ($claim) {
            $claim->reference = 'SIN-' . now()->year . '-' . str_pad(
                Claim::count() + 1,
                5,
                '0',
                STR_PAD_LEFT
            );
        });
    }

    public function company()
    {
        return $this->belongsTo(Companie::class, 'company_id');
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class, 'contract_id');
    }

    public function documents()
    {
        return $this->hasMany(ClaimDocument::class);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }
}
