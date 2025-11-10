<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contract extends Model
{
    protected $fillable = [
        'client_id',
        'deceased_id',
        'plan',
        'service_type',
        'base_cost',
        'additional_cost',
        'status',
        'signed_at',
    ];

    protected $casts = [
        'signed_at' => 'date',
        'base_cost' => 'decimal:2',
        'additional_cost' => 'decimal:2',
    ];

    public function client(){ return $this->belongsTo(Client::class); }
    public function deceased(){ return $this->belongsTo(Deceased::class); }
    public function services(){ return $this->hasMany(Service::class); }
}
