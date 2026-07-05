<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Recommendation extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'content',
        'destination_id',
        'image',
        'status'
    ];

    // العلاقات
    public function destination()
    {
        return $this->belongsTo(Destination::class);
    }
}