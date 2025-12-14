<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FoodItem extends Model
{
    use HasFactory;
    protected $table = 'food_items';

    // Specify the fillable fields for mass assignment
    protected $fillable = [
        'type',
        'name',
        'description',
        'image',
    ];

    // Define any relationships (if applicable)
    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }
}
