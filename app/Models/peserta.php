<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class peserta extends Model
{
    protected $table = 'peserta';

    protected $guarded = ['id'];

    public function skor()
    {
        return $this->hasMany(skor::class, 'peserta_id');
    }
}
