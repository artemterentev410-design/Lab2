<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Car extends Model
{
    protected $fillable = ['name', 'price'];

    protected $casts = ['price' => 'decimal:2'];

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'car_order')
            ->withPivot('price')
            ->withTimestamps();
    }
}
