<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservation extends Model
{
    use HasFactory;

    protected $fillable = [
        'table_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'number_of_guests',
        'reservation_time',
        'special_requests',
        'status',
    ];

    protected $casts = [
        'reservation_time' => 'datetime',
        'number_of_guests' => 'integer',
    ];

    public function table()
    {
        return $this->belongsTo(Table::class);
    }
}