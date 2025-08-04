<?php
namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'email',
        'phone',
        'surname',
        'next_of_kin_phone',
        'next_of_kin_name',
        'address',
        'state_of_origin',
        'reg_no',
        'department',
        'campus',
        'gender',
        'passport',
        'password',
        'role',
        'allocated_room_id',
        'allocated_space_id',
        'allocation_start_date',
        'allocation_end_date',
        'payment_status',
        'paystack_reference',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at'     => 'datetime',
        'allocation_start_date' => 'date',
        'allocation_end_date'   => 'date',
    ];

    public function booking()
    {
        return $this->hasOne(Booking::class);
    }

    public function allocatedRoom()
    {
        return $this->belongsTo(Room::class, 'allocated_room_id');
    }

    public function allocatedSpace()
    {
        return $this->belongsTo(Space::class, 'allocated_space_id');
    }

    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isStudent()
    {
        return $this->role === 'student';
    }

    public function hasActiveBooking()
    {
        return $this->booking && $this->booking->status === 'confirmed';
    }

    public function isAllocated()
    {
        return $this->allocated_room_id && $this->payment_status === 'paid';
    }
}
