<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'description', 'location',
        'event_date', 'total_seats', 'available_seats', 'created_by',
    ];

    protected function casts(): array
    {
        return ['event_date' => 'datetime'];
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function scopeLocation($query, $location)
    {
        return $query->where('location', 'like', "%{$location}%");
    }

    public function scopeDate($query, $date)
    {
        return $query->whereDate('event_date', $date);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('event_date', '>=', now());
    }
}
