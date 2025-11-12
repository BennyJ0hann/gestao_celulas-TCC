<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SolicitacaoEntradaCelula extends Model
{
    protected $table = 'solicitacoes_entrada_celula';

    protected $fillable = [
        'usuario_id',
        'celula_id',
        'status',
        'mensagem',
        'data_solicitacao',
        'data_resposta',
    ];

    protected $casts = [
        'data_solicitacao' => 'datetime',
        'data_resposta' => 'datetime',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function celula()
    {
        return $this->belongsTo(Celula::class, 'celula_id');
    }
}
