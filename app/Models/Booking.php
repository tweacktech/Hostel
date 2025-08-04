<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'room_id',
        'space_id',
        'ref',
        'type',
        'pop',
        'status',
        'amount',
        'paystack_reference',
        'booking_start_date',
        'booking_end_date',
        'confirmed'
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'booking_start_date' => 'date',
        'booking_end_date' => 'date',
        'confirmed' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function space()
    {
        return $this->belongsTo(Space::class);
    }

    public function getStatusTextAttribute()
    {
        return ucfirst($this->status);
    }

    public function getTypeTextAttribute()
    {
        return ucfirst($this->type);
    }

    public function isConfirmed()
    {
        return $this->status === 'confirmed';
    }

    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isExpired()
    {
        return $this->status === 'expired';
    }
}
