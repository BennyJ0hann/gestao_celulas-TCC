<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Campanha extends Model
{
    protected $fillable = [
        'titulo',
        'descricao',
        'data_inicio',
        'data_fim',
        'criador_id',
        'tipo_campanha',
        'status',
        'meta_arrecadacao',
    ];

    protected $casts = [
        'data_inicio' => 'datetime',
        'data_fim' => 'datetime',
        'meta_arrecadacao' => 'decimal:2',
    ];

    public function criador()
    {
        return $this->belongsTo(User::class, 'criador_id');
    }

    public function participacoes()
    {
        return $this->hasMany(ParticipacaoCampanha::class, 'campanha_id');
    }

    public function participantes()
    {
        return $this->belongsToMany(User::class, 'participacao_campanha', 'campanha_id', 'usuario_id')
            ->withPivot(['data_participacao', 'tipo_participacao', 'valor_doado', 'quantidade', 'observacoes']);
    }

    public function celulas()
    {
        return $this->belongsToMany(Celula::class, 'campanha_celula', 'campanha_id', 'celula_id')
            ->withPivot('data_associacao');
    }
}
