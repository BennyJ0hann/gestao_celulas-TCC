<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Aviso extends Model
{
    protected $fillable = [
        'titulo',
        'mensagem',
        'destinatario_id',
        'data_envio',
        'usuario_id',
        'prioridade',
    ];

    protected $casts = [
        'data_envio' => 'datetime',
    ];

    public function autor()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function destinatario()
    {
        return $this->belongsTo(Celula::class, 'destinatario_id');
    }
}
