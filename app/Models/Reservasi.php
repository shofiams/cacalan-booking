<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{

    use HasFactory;
    protected $table = 'reservasis';
    protected $guarded = ['id'];
    public $timestamp = true;

    public function tempatReservasis(){
        return $this->belongsTo(TempatReservasis::class, 'tempat_reservasi_id');
    }
}
