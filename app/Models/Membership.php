<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Membership extends Model
{
    use HasFactory;

    // The attributes that are mass assignable.
    protected $fillable = ['user_id', 'name', 'timeline', 'price', 'status'];

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
    ];

    /**
     * Get the user that owns the membership.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
