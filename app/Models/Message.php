<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = [
        'company_id',
        'user_id',
        'claim_id',
        'subject',
        'message',
        'attachment_path',
    ];

    public function company()
    {
        return $this->belongsTo(Companie::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function claim()
    {
        return $this->belongsTo(Claim::class);
    }
}
