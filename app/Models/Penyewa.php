<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Penyewa extends Model
{
    public function kamar()
{
    return $this->belongsTo(Kamar::class);
}
}
