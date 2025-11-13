<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'tipo_usuario',
        'telefone',
        'status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the user's initials
     */
    public function initials(): string
    {
        return Str::of($this->name)
            ->explode(' ')
            ->take(2)
            ->map(fn ($word) => Str::substr($word, 0, 1))
            ->implode('');
    }

    public function celulas()
    {
        return $this->belongsToMany(Celula::class, 'membro_celula', 'usuario_id', 'celula_id')
            ->withPivot(['data_entrada', 'status_participacao']);
    }

    public function reunioes()
    {
        return $this->belongsToMany(Reuniao::class, 'presencas', 'usuario_id', 'reuniao_id')
            ->withPivot(['presente', 'observacoes']);
    }

    /**
     * Células que o usuário lidera (apenas para líderes)
     */
    public function celulasLideradas()
    {
        return $this->hasMany(Celula::class, 'id_usuario');
    }

    /**
     * Verifica se o usuário é líder
     */
    public function isLider(): bool
    {
        return $this->tipo_usuario === 'Lider';
    }

    /**
     * Verifica se o usuário é membro
     */
    public function isMembro(): bool
    {
        return $this->tipo_usuario === 'Membro';
    }

    /**
     * Retorna a célula da qual o membro faz parte
     */
    public function minhaCelula()
    {
        if ($this->isMembro()) {
            return $this->celulas()->first();
        }
        return null;
    }

    /**
     * Participações em campanhas
     */
    public function participacoesCampanhas()
    {
        return $this->hasMany(ParticipacaoCampanha::class, 'usuario_id');
    }

    /**
     * Campanhas das quais o usuário participa
     */
    public function campanhas()
    {
        return $this->belongsToMany(Campanha::class, 'participacao_campanha', 'usuario_id', 'campanha_id')
            ->withPivot(['data_participacao', 'tipo_participacao', 'valor_doado', 'quantidade', 'observacoes']);
    }

    /**
     * Solicitações de entrada em células
     */
    public function solicitacoesEntrada()
    {
        return $this->hasMany(SolicitacaoEntradaCelula::class, 'usuario_id');
    }
}
