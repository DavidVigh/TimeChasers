<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Car extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = ['user_id', 'name', 'weight', 'gearbox', 'power_hp', 'power_kw', "fuel_type", "drivetrain"];

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function racelaps(){
        return $this->hasMany(Racelap::class);
    }

    public function images(){
        return $this->hasMany(CarImage::class);
    }
}
