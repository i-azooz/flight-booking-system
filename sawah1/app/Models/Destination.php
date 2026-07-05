<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Destination extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'country',
        'city',
        'image',
        'rating'
    ];

    // العلاقات
    public function trips()
    {
        return $this->hasMany(Trip::class);
    }

    public function recommendations()
    {
        return $this->hasMany(Recommendation::class);
    }
}