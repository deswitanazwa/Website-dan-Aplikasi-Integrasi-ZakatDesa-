<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bantuan extends Model
{
    protected $table = 'bantuan';
    protected $guarded = [];
    public $timestamps = false;

    public function sumberBantuan()
    {
        return $this->belongsTo(SumberBantuan::class, 'sumber_bantuan_id');
    }
}
