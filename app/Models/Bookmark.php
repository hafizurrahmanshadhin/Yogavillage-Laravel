<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Bookmark extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'ad_id'];

    // Define the relationship with the User model
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Define the relationship with the Ad model
    public function ad()
    {
        return $this->belongsTo(Ad::class);
    }

    protected $casts = [
        'id' => 'integer',
        'user_id' => 'integer',
        'ad_id' => 'integer',
    ];
}
