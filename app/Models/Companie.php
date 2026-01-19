<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Companie extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'address',
        'is_active',
    ];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

     public function contracts()
    {
        return $this->hasMany(Contract::class, 'company_id'); // <- ici
    }
    // Réclamations via les contrats
    public function claims()
    {
        return $this->hasManyThrough(Claim::class, Contract::class, 'company_id', 'contract_id');
    }
}
