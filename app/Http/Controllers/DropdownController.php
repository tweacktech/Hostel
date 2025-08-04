<?php

namespace App\Http\Controllers;

use App\Models\Floor;
use App\Models\Hostel;
use App\Models\Room;
use Illuminate\Http\Request;

class DropdownController extends Controller
{
    public function hostel(Hostel $hostel)
    {
        return ['hostel' => $hostel, 'floors' => $hostel->floors];
    }

    public function floor(Floor $floor)
    {
        return $floor->rooms()->select('id', 'num', 'price', 'room_type', 'location', 'gender', 'is_available')->get();
    }

    public function room(Room $room)
    {
        return [
            'id' => $room->id,
            'num' => $room->num,
            'price' => $room->price,
            'room_type' => $room->room_type,
            'location' => $room->location,
            'gender' => $room->gender,
            'is_available' => $room->is_available,
            'floor_num' => $room->floor ? $room->floor->num : null,
            'hostel_name' => $room->hostel ? $room->hostel->name : null
        ];
    }
}
