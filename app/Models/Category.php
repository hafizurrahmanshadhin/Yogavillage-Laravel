<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;


class Category extends Model
{
    use HasFactory;

    protected $guarded = [];

    // Define the relationship with the Ad model
    public function ads(): HasMany
    {
        return $this->hasMany(Ad::class);
    }

    protected $casts = [
        'id' => 'integer',
    ];
}
