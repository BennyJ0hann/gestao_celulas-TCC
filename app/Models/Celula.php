<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Celula extends Model
{
    use HasFactory;

    protected $table = 'celulas';

    protected $fillable = [
        'nome',
        'descricao',
        'id_usuario',   // líder da célula
        'dia_semana',
        'horario',
        'localizacao',
        'status'
    ];

    // Relações
    public function lider()
    {
        return $this->belongsTo(User::class, 'id_usuario');
    }

    public function reunioes()
    {
        return $this->hasMany(Reuniao::class, 'celula_id');
    }

    public function membros()
    {
        return $this->hasMany(MembroCelula::class, 'celula_id');
    }

    public function participantes()
    {
        return $this->belongsToMany(User::class, 'membro_celula', 'celula_id', 'usuario_id')
            ->withPivot(['data_entrada', 'status_participacao']);
    }

    public function solicitacoes()
    {
        return $this->hasMany(SolicitacaoEntradaCelula::class, 'celula_id');
    }

    public function solicitacoesPendentes()
    {
        return $this->hasMany(SolicitacaoEntradaCelula::class, 'celula_id')->where('status', 'pendente');
    }

    public function presencas()
    {
        return $this->hasMany(PresencaCelula::class, 'celula_id');
    }

    public function presencasPorData($data)
    {
        return $this->hasMany(PresencaCelula::class, 'celula_id')
            ->whereDate('data_presenca', $data);
    }
}
