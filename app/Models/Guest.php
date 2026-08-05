<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'max_guests',
        'phone',
        'rsvp_status',
        'rsvp_at',
        'attendee_count',
        'notes',
    ];

    protected $casts = [
        'rsvp_at' => 'datetime',
    ];

    public function wishes()
    {
        return $this->hasMany(Wish::class);
    }
}
