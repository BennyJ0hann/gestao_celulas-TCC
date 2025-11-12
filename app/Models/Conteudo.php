<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Conteudo extends Model
{
    protected $fillable = [
        'titulo',
        'descricao',
        'tipo',
        'url',
        'autor_id',
        'celula_id',
        'data_publicacao',
        'versiculo_biblico',
        'tema_estudo',
    ];

    protected $casts = [
        'data_publicacao' => 'datetime',
    ];

    public function autor()
    {
        return $this->belongsTo(User::class, 'autor_id');
    }

    public function celula()
    {
        return $this->belongsTo(Celula::class, 'celula_id');
    }
}
