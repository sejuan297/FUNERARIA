<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Announcement extends Model
{
    use HasFactory;
    protected $fillable = ['title','content','published','published_at'];
    protected $casts = [
        'published' => 'boolean',
        'published_at' => 'datetime',
    ];
}
