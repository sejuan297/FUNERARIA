<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Membership extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','plan','monthly_fee','active','started_at','canceled_at','cancel_reason'
    ];
    protected $casts = [
        'active' => 'boolean',
        'started_at' => 'date',
        'canceled_at' => 'date',
    ];
    public function user(){ return $this->belongsTo(User::class); }
    public function payments(){ return $this->hasMany(Payment::class); }
}
