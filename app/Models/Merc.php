<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Merc extends Model
{
    protected $table = 'merc'; // Sesuai nama tabel di Heidi
    protected $guarded = [];
    public $timestamps = false;
}
