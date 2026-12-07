<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'company_or_interest',
        'source',
        'stage',
        'deal_value',
        'assigned_to',
        'next_followup',
        'last_contacted_at',
    ];

    protected $casts = [
        'next_followup' => 'date',
        'last_contacted_at' => 'datetime',
    ];

    public function activities()
    {
        return $this->hasMany(LeadActivity::class)->latest();
    }
}