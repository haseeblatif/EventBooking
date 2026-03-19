<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'event_id', 'seats_booked', 'status', 'booking_date',
    ];

    protected function casts(): array
    {
        return ['booking_date' => 'datetime'];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    public function isBooked(): bool
    {
        return $this->status === 'booked';
    }
}
