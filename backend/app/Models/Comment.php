<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Comment extends Model
{
    use HasFactory, SoftDeletes;
    protected $fillable = ['racelap_id','user_id', 'text'];

    public function racelap(){
        return $this->belongsTo(Racelap::class);
    }

    public function user(){
        return $this->belongsTo(User::class);
    }

    public function likes()
    {
        return $this->belongsToMany(User::class, 'comment_reactions')
                    ->wherePivot('reaction', '=', 'like');
    }
    public function dislikes(){
        return $this->belongsToMany(User::class, 'comment_reactions')
                    ->wherePivot('reaction', 'dislike');
    }

    public function reactions(){
        return $this->belongsToMany(User::class, 'comment_reactions')->withPivot('reaction');
    }
}
