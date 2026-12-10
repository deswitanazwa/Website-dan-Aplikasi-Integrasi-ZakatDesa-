<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Warga extends Model
{
    protected $table = 'warga';
    protected $guarded = [];
    public $timestamps = false; // Karena di migrasimu hanya pakai created_at manual
}