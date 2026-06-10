<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Bmw extends Model
{
    protected $table = 'bmw'; // Sesuai nama tabel di Heidi
    protected $guarded = [];
    public $timestamps = false;
}