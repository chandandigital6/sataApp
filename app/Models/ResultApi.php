<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ResultApi extends Model
{
    protected $connection = 'mysql2';
    protected $table = 'satta_result';
    use HasFactory;

    public function games(): BelongsTo
    {
        return $this->belongsTo(Game::class, 'game_id', 'id');
    }
    
    // public function getResultAttribute($value){
    //     if($value < 10){
    //         return '0' . $value;
    //     }
        
    //     return $value;
    // }
   
}
