<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class divisi extends Model
{
    protected $table = 'divisi';

    protected $guarded = ['id'];

    public function rate()
    {
        return $this->hasMany(rate::class, 'divisi_id');
    }

    public function skor()
    {
        return $this->hasMany(skor::class, 'divisi_id');
    }
}
