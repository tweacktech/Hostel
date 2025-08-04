<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Room extends Model
{
    use HasFactory;

    protected $fillable = [
        'floor_id',
        'num',
        'price',
        'room_type',
        'location',
        'gender',
        'is_available'
    ];

    protected $casts = [
        'is_available' => 'boolean',
    ];

    public function spaces()
    {
        return $this->hasMany(Space::class);
    }

    public function floor()
    {
        return $this->belongsTo(Floor::class);
    }

    public function hostel()
    {
        return $this->hasOneThrough(Hostel::class, Floor::class, 'id', 'id', 'floor_id', 'hostel_id');
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    public function allocatedUsers()
    {
        return $this->hasMany(User::class, 'allocated_room_id');
    }

    public function getFullRoomNumberAttribute()
    {
        $hostelName = $this->hostel ? $this->hostel->name : 'Unknown Hostel';
        $floorNum = $this->floor ? $this->floor->num : 'Unknown Floor';
        return $hostelName . ' - Floor ' . $floorNum . ' - Room ' . $this->num;
    }

    public function getRoomTypeTextAttribute()
    {
        return ucfirst($this->room_type);
    }

    public function getLocationTextAttribute()
    {
        return ucfirst($this->location);
    }

    public function getGenderTextAttribute()
    {
        return ucfirst($this->gender);
    }
}
