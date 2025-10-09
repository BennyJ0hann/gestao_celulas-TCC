<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ParticipacaoCampanha extends Model
{
    protected $table = 'participacao_campanha';
    
    public $timestamps = false;

    protected $fillable = [
        'usuario_id',
        'campanha_id',
        'data_participacao',
        'tipo_participacao',
        'valor_doado',
        'quantidade',
        'observacoes',
    ];

    protected $casts = [
        'data_participacao' => 'date',
        'valor_doado' => 'decimal:2',
    ];

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function campanha()
    {
        return $this->belongsTo(Campanha::class, 'campanha_id');
    }
}
