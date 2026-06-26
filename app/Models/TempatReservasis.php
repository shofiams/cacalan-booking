<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TempatReservasis extends Model
{
    use HasFactory;

    protected $table = 'tempat_reservases';
    protected $guarded = ['id'];

    public $timestamps = true;

    public function reservasi(){
        return $this->belongsTo(Reservasi::class);

    }
}
