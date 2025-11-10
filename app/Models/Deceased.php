<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Deceased extends Model
{
    protected $fillable = [
        'client_id',
        'full_name',
        'birth_date',
        'death_date',
        'biography',
        'photo_path',
        'service_type',
        'ceremony_place',
        'ceremony_datetime',
        'service_status',
    ];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function contracts()
    {
        return $this->hasMany(Contract::class);
    }
}
