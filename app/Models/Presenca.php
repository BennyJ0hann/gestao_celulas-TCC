<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Presenca extends Model
{
    use HasFactory;

    protected $table = 'presencas';

    public $timestamps = false;

    protected $fillable = [
        'reuniao_id',
        'usuario_id',
        'presente',
        'observacoes',
    ];

    public function reuniao()
    {
        return $this->belongsTo(Reuniao::class, 'reuniao_id');
    }

    public function usuario()
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}


