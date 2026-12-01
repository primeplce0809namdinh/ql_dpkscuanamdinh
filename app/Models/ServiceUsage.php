<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ServiceUsage extends Model
{
    /** @use HasFactory<\Database\Factories\ServiceUsageFactory> */
    use HasFactory;

    protected $fillable = ['reservation_id', 'room_id', 'service_id', 'quantity', 'price', 'total', 'note'];

    public function reservation()
    {
        return $this->belongsTo(Reservation::class);
    }

    public function room()
    {
        return $this->belongsTo(Room::class);
    }

    public function service()
    {
        return $this->belongsTo(Service::class);
    }
}
