<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Trip extends Model
{
    use HasFactory;

    protected $fillable = [
        'destination_id',
        'title',
        'description',
        'price',
        'duration',
        'start_date',
        'end_date',
        'max_participants',
        'image',
        'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'price' => 'decimal:2'
    ];

    // العلاقات
    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }

    public function tripRequests()
    {
        return $this->hasMany(TripRequest::class);
    }

    // فحص إذا كانت الرحلة نشطة
    public function isActive()
    {
        return $this->status === 'active';
    }
}