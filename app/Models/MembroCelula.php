<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MembroCelula extends Model
{
    use HasFactory;

    protected $table = 'membro_celula';

    protected $fillable = [
        'usuario_id',
        'celula_id',
        'data_entrada',
        'status_participacao'
    ];

    public $timestamps = false;

    // Relações
    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function celula()
    {
        return $this->belongsTo(Celula::class, 'celula_id');
    }
}
