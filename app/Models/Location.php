<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;   

class Location extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'type', 'description'];

    public function items()
    {
        return $this->hasMany(Item::class);
    }

    // Local scope untuk filter
    public function scopeFilter(Builder $query, array $filters)
    {
        return $query->when($filters['search'] ?? false, function ($query, $search) {
            $query->where('name', 'like', '%' . $search . '%');
        });
    }
}
