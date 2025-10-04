<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class flights_destination extends Model
{
    protected $table ='flights_destination';
    protected $fillable=['destination','created_at','flight_id'] ;
}
