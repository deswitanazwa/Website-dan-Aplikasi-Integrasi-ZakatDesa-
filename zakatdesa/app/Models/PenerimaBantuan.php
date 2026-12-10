<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PenerimaBantuan extends Model
{
    protected $table = 'penerima_bantuan';
    protected $guarded = ['id'];
    public $timestamps = false;

    public function warga()
{
    return $this->belongsTo(Warga::class, 'warga_id');
}

public function bantuan()
{
    return $this->belongsTo(Bantuan::class, 'bantuan_id');
}

}
