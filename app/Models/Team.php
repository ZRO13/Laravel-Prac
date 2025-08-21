<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Team extends Model
{
use HasFactory;
    protected $table = 'team';

 public function games():HasMany{
        return $this->hasMany(Games::class);
    }
     public function latestGame():HasOne{
        return $this->hasOne(Games::class)->latestOfMany();
    }

    public function players():BelongsToMany{
        return $this->belongsToMany(Player::class, 'team_player');
    }
}
