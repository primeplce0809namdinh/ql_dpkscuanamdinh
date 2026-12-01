<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guest extends Model
{
    /** @use HasFactory<\Database\Factories\GuestFactory> */
    use HasFactory;

    protected $fillable = ['name', 'phone', 'email', 'id_card', 'passport', 'nationality', 'loyalty_tier', 'notes'];

    public function reservations()
    {
        return $this->hasMany(Reservation::class);
    }
}
