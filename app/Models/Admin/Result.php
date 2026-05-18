<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Result extends Model
{
    use HasFactory;
    protected $connection = 'mysql';
    protected $table = 'results';
    protected $fillable = ['category_id', 'result','created_at','updated_at'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
    
    public function getResultAttribute($value)
    {
        if ($value != null && $value < 10 && strpos($value, '0') !== 0 && $value !=='Na') {
            if($value == 'Wait'){
                return $value;
            }
            
            if($value == '**'){
                return $value;
            }
            return '0' . $value;
        }
        
        return $value;
    }
}
