<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PresencaCelula extends Model
{
    use HasFactory;

    protected $table = 'presenca_celula';

    protected $fillable = [
        'celula_id',
        'usuario_id',
        'data_presenca',
        'presente',
        'observacoes',
    ];

    protected $casts = [
        'data_presenca' => 'date',
        'presente' => 'boolean',
    ];

    // Relações
    public function celula()
    {
        return $this->belongsTo(Celula::class, 'celula_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
