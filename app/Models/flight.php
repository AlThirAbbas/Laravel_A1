<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class flight extends Model
{
    use HasFactory;
    use SoftDeletes;
    protected $table ='flights';
    protected $fillable=['name','created_at'] ;


    //نعرف دالة ربط علاقة واحد في واحد
   //One To One Relationship
    public function destenation(){
    return $this->hasOne(flights_destination::class);
}
// One To Many Relationship
 public function booking(){
    return $this->hasMany(flights_booking::class,'flight_id');
}
}
