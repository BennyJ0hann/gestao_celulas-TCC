<?php

namespace App\Policies;

use App\Models\Reuniao;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class ReuniaoPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Ambos podem ver reuniões (com filtros aplicados)
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Reuniao $reuniao): bool
    {
        // Líder pode ver reuniões de suas células
        if ($user->tipo_usuario === 'lider' && $reuniao->celula->id_usuario === $user->id) {
            return true;
        }
        
        // Participante pode ver reuniões da célula da qual faz parte
        if ($user->tipo_usuario === 'participante') {
            return $user->celulas()->where('celula_id', $reuniao->celula_id)->exists();
        }
        
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->tipo_usuario === 'lider';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Reuniao $reuniao): bool
    {
        return $user->tipo_usuario === 'lider' && $reuniao->celula->id_usuario === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Reuniao $reuniao): bool
    {
        return $user->tipo_usuario === 'lider' && $reuniao->celula->id_usuario === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Reuniao $reuniao): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Reuniao $reuniao): bool
    {
        return false;
    }
}
