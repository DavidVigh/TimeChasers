<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RacelapProofImage extends Model
{
    use HasFactory;

    protected $fillable = ['racelap_id', 'name', 'type', 'image'];
    protected $table = 'racelap_proof_images';

    public function racelap() {
        return $this->belongsTo(Racelap::class);
    }
}
