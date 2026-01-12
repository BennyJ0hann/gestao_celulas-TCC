<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reuniao extends Model
{
    use HasFactory;

    protected $table = 'reunioes';

    protected $fillable = [
        'celula_id',
        'data_reuniao',
        'hora_reuniao',
        'tema',
        'anotacoes'
    ];

    // Relações
    public function celula()
    {
        return $this->belongsTo(Celula::class, 'celula_id');
    }

    public function participantes()
    {
        return $this->belongsToMany(User::class, 'presencas', 'reuniao_id', 'usuario_id')
            ->withPivot(['presente', 'observacoes']);
    }

    public function presencas()
    {
        return $this->hasMany(Presenca::class, 'reuniao_id');
    }

    public function presencasConfirmadas()
    {
        return $this->presencas()->where('presente', true);
    }

    public function totalPresencas()
    {
        return $this->presencas()->where('presente', true)->count();
    }
}
