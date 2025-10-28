<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class rate extends Model
{
    protected $table = 'rate';

    protected $guarded = ['id'];

    public function category()
    {
        return $this->belongsTo(category::class, 'category_id');
    }

    public function divisi()
    {
        return $this->belongsTo(divisi::class, 'divisi_id');
    }

    public function skor()
    {
        return $this->hasMany(skor::class, 'rate_id');
    }
}
