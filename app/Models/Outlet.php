<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class Outlet extends Model
{
    use HasFactory;

    protected $fillable = ['address', 'city', 'opening_time', 'closing_time'];

    // Define the relationship with Booking
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
