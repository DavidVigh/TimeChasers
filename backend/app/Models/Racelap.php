<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Racelap extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['user_id', 'circuit_id','car_id', 'time', 'date', 'video', 'status'];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function circuit(){
        return $this->belongsTo(Circuit::class);
    }

    public function car(){
        return $this->belongsTo(Car::class);
    }

    public function racelapWeather(){
        return $this->hasOne(RacelapWeather::class);
    }

    public function comments(){
        return $this->hasMany(Comment::class);
    }

    public function image(){
        return $this->hasOne(RacelapProofImage::class);
    }
}
