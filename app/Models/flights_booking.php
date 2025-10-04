<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class flights_booking extends Model
{
    protected $table ='flights_booking';
    protected $fillable=['traveler_name','created_at','flight_id'] ;
}


