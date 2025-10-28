<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class skor extends Model
{
    protected $table = 'skor';

    protected $guarded = ['id'];

    public function category()
    {
        return $this->belongsTo(category::class, 'category_id');
    }

    public function peserta()
    {
        return $this->belongsTo(peserta::class, 'peserta_id');
    }

    public function rate()
    {
        return $this->belongsTo(rate::class, 'rate_id');
    }

    public function divisi()
    {
        return $this->belongsTo(divisi::class, 'divisi_id');
    }
}
