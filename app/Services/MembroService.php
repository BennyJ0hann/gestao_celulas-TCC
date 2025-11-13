<?php

namespace App\Services;

use App\Models\User;
use App\Models\Celula;
use App\Models\MembroCelula;
use App\Services\ResponseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class MembroService
{
    public function __construct(
        protected User $user,
        protected Celula $celula,
        protected MembroCelula $membroCelula,
        protected ResponseService $responseService
    ) {}

    /**
     * Cria um novo membro
     */
    public function criarMembro(array $dados): JsonResponse
    {
        try {
            // Verificar se a célula existe e pertence ao usuário
            $celula = $this->celula->where('id_usuario', Auth::id())
                ->findOrFail($dados['celula_id']);

            // Criar ou buscar usuário
            $user = $this->user->firstOrCreate(
                ['email' => $dados['email']],
                [
                    'name' => $dados['name'],
                    'email' => $dados['email'],
                    'password' => bcrypt('password123'), // Senha padrão
                ]
            );

            // Verificar se já é membro desta célula
            $membroExistente = $this->membroCelula->where('user_id', $user->id)
                ->where('celula_id', $dados['celula_id'])
                ->first();

            if ($membroExistente) {
                return $this->responseService->response(
                    false, 
                    409, 
                    'Este usuário já é membro desta célula.'
                );
            }

            // Adicionar membro à célula
            $membroCelula = $this->membroCelula->create([
                'user_id' => $user->id,
                'celula_id' => $dados['celula_id'],
                'data_ingresso' => now(),
            ]);

            return $this->responseService->response(
                true, 
                201, 
                'Membro adicionado com sucesso!', 
                $membroCelula->load('user')
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao adicionar membro: ' . $e->getMessage()
            );
        }
    }

    /**
     * Atualiza um membro
     */
    public function atualizarMembro(int $id, array $dados): JsonResponse
    {
        try {
            $membro = $this->membroCelula->findOrFail($id);
            
            // Verificar se a célula pertence ao usuário
            if ($membro->celula->id_usuario !== Auth::id()) {
                return $this->responseService->response(
                    false, 
                    403, 
                    'Você não tem permissão para editar este membro.'
                );
            }

            // Atualizar dados do usuário
            $membro->user->update([
                'name' => $dados['name'],
                'email' => $dados['email'],
            ]);

            return $this->responseService->response(
                true, 
                200, 
                'Membro atualizado com sucesso!', 
                $membro->load('user')
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao atualizar membro: ' . $e->getMessage()
            );
        }
    }

    /**
     * Remove um membro
     */
    public function deletarMembro(int $id): JsonResponse
    {
        try {
            $membro = $this->membroCelula->findOrFail($id);
            
            // Verificar se a célula pertence ao usuário
            if ($membro->celula->id_usuario !== Auth::id()) {
                return $this->responseService->response(
                    false, 
                    403, 
                    'Você não tem permissão para remover este membro.'
                );
            }

            $membro->delete();
            
            return $this->responseService->response(
                true, 
                200, 
                'Membro removido com sucesso!'
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao remover membro: ' . $e->getMessage()
            );
        }
    }

    /**
     * Lista todos os membros
     */
    public function listarMembros(): JsonResponse
    {
        try {
            $membros = $this->user->with(['celulas' => function($query) {
                $query->where('id_usuario', Auth::id());
            }])->paginate(10);
            
            return $this->responseService->response(
                true, 
                200, 
                'Membros listados com sucesso!', 
                $membros
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao listar membros: ' . $e->getMessage()
            );
        }
    }

    /**
     * Busca estatísticas de um membro
     */
    public function buscarEstatisticas(int $id): JsonResponse
    {
        try {
            $membro = $this->user->with(['celulas', 'reunioes'])->findOrFail($id);
            
            $estatisticas = [
                'nome' => $membro->name,
                'email' => $membro->email,
                'celulas' => $membro->celulas->count(),
                'reunioes_participadas' => $membro->reunioes->count(),
                'data_cadastro' => $membro->created_at,
            ];
            
            return $this->responseService->response(
                true, 
                200, 
                'Estatísticas encontradas com sucesso!', 
                $estatisticas
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                404, 
                'Membro não encontrado.'
            );
        }
    }
}