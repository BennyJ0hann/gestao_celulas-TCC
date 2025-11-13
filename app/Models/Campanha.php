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

    /**
     * Verifica se a campanha está ativa (baseado na data)
     * Status dinâmico: se a data de término já passou, retorna false
     */
    public function isAtiva(): bool
    {
        if (!$this->data_fim) {
            return false;
        }
        return $this->data_fim->isFuture();
    }

    /**
     * Retorna o status atual da campanha (dinâmico baseado na data)
     */
    public function getStatusAtualAttribute(): string
    {
        return $this->isAtiva() ? 'ativa' : 'inativa';
    }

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
