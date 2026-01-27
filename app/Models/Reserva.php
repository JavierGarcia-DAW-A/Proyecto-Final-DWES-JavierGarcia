<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reserva extends Model
{
    use HasFactory;

    protected $fillable = ['user_id', 'vacacion_id'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function vacacion()
    {
        return $this->belongsTo(Vacacion::class);
    }
}
