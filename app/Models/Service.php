<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Contract; // Added the missing import statement

class Service extends Model
{
    protected $fillable = [
        'contract_id',
        'type',
        'details',
        'scheduled_at',
        'status',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
    ];

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }
}
