<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class InsuranceCompany extends Model
{
    protected $fillable = ['name', 'logo'];

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }
}
