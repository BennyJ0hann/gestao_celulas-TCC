<?php

namespace App\Policies;

use App\Models\Celula;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class CelulaPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return true; // Ambos podem ver células (com filtros aplicados)
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Celula $celula): bool
    {
        // Líder pode ver suas próprias células
        if ($user->tipo_usuario === 'lider' && $celula->id_usuario === $user->id) {
            return true;
        }
        
        // Participante pode ver a célula da qual faz parte
        if ($user->tipo_usuario === 'participante') {
            return $user->celulas()->where('celula_id', $celula->id)->exists();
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
    public function update(User $user, Celula $celula): bool
    {
        return $user->tipo_usuario === 'lider' && $celula->id_usuario === $user->id;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Celula $celula): bool
    {
        return $user->tipo_usuario === 'lider' && $celula->id_usuario === $user->id;
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Celula $celula): bool
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Celula $celula): bool
    {
        return false;
    }
}
