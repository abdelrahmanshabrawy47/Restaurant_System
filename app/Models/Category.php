<?php

namespace App\Models;
use App\Models\Meal;
use Illuminate\Database\Eloquent\Model;

class Category extends Model
{
    protected $fillable = [
        'name'
    ];

    public function meals(){
        return $this->hasMany(Meal::class);
    }
}
