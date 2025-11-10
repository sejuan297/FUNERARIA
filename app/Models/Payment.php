<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Payment extends Model
{
    use HasFactory;
    protected $fillable = [
        'user_id','membership_id','reference','paid_at','amount','method','status'
    ];
    protected $casts = [
        'paid_at' => 'date',
    ];
    public function user(){ return $this->belongsTo(User::class); }
    public function membership(){ return $this->belongsTo(Membership::class); }
}
