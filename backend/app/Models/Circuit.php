<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Circuit extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['name', 'length', 'country', 'opening_date'];

    public function racelaps(){
        return $this->hasMany(Racelap::class);
    }
}
