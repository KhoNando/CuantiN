<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    use HasFactory;
    protected $fillable = ['user_id','outlet_id', 'date_time', 'number_of_guests'];

    // Define the relationship with Outlet
    public function user()
    {
        return $this->belongsTo(user::class);
    }

    public function outlet()
    {
        return $this->belongsTo(Outlet::class);
    }
}
