<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RacelapWeather extends Model
{
    use HasFactory;
    protected $fillable = [
        "racelap_id",
        "daytime",
        "wind_speed",
        "humidity",
        "precipitation"
    ];

    public function racelap(){
        return $this->belongsTo(Racelap::class);
    }
}
