<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class category extends Model
{
    protected $table = 'category';

    protected $guarded = ['id'];

    public function rate()
    {
        return $this->hasMany(rate::class, 'category_id');
    }

    public function skor()
    {
        return $this->hasMany(skor::class, 'category_id');
    }
}
