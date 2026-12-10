<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyaluran extends Model
{
    protected $table = 'penyaluran';
    protected $guarded = [];
    public $timestamps = false;

    public function penerima()
    {
        return $this->belongsTo(PenerimaBantuan::class, 'penerima_id');
    }

    public function bantuan()
    {
        return $this->belongsTo(Bantuan::class, 'bantuan_id');
    }
}
