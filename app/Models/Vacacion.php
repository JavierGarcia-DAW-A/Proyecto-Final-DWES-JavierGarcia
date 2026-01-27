<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Vacacion extends Model
{
    use HasFactory;

    protected $fillable = [
        'titulo',
        'descripcion',
        'precio',
        'tipo_id',
        'pais',
    ];

    public function tipo()
    {
        return $this->belongsTo(Tipo::class);
    }

    public function fotos()
    {
        return $this->hasMany(Foto::class);
    }

    public function reservas()
    {
        return $this->hasMany(Reserva::class);
    }

    public function comentarios()
    {
        return $this->hasMany(Comentario::class);
    }
}
