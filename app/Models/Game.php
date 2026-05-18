<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $connection = 'mysql2';
    protected $table = 'satta_list';

    public function results(): HasMany
    {
        return $this->hasMany(ResultApi::class, 'game_id', 'id');
    }
}
