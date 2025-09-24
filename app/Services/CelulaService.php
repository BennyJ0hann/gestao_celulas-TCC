<?php

namespace App\Services;

use App\Models\Celula;
use App\Services\ResponseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class CelulaService
{
    public function __construct(
        protected Celula $celula,
        protected ResponseService $responseService
    ) {}

    /**
     * Cria uma nova célula
     */
    public function criarCelula(array $dados): JsonResponse
    {
        try {
            $dados['id_usuario'] = Auth::id();
            
            $celula = $this->celula->create($dados);
            
            return $this->responseService->response(
                true, 
                201, 
                'Célula criada com sucesso!', 
                $celula
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao criar célula: ' . $e->getMessage()
            );
        }
    }

    /**
     * Atualiza uma célula existente
     */
    public function atualizarCelula(int $id, array $dados): JsonResponse
    {
        try {
            $celula = $this->celula->findOrFail($id);
            
            // Verificar se o usuário pode editar esta célula
            if ($celula->id_usuario !== Auth::id()) {
                return $this->responseService->response(
                    false, 
                    403, 
                    'Você não tem permissão para editar esta célula.'
                );
            }
            
            $celula->update($dados);
            
            return $this->responseService->response(
                true, 
                200, 
                'Célula atualizada com sucesso!', 
                $celula
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao atualizar célula: ' . $e->getMessage()
            );
        }
    }

    /**
     * Remove uma célula
     */
    public function deletarCelula(int $id): JsonResponse
    {
        try {
            $celula = $this->celula->findOrFail($id);
            
            // Verificar se o usuário pode deletar esta célula
            if ($celula->id_usuario !== Auth::id()) {
                return $this->responseService->response(
                    false, 
                    403, 
                    'Você não tem permissão para deletar esta célula.'
                );
            }
            
            $celula->delete();
            
            return $this->responseService->response(
                true, 
                200, 
                'Célula removida com sucesso!'
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao deletar célula: ' . $e->getMessage()
            );
        }
    }

    /**
     * Lista todas as células do usuário
     */
    public function listarCelulas(): JsonResponse
    {
        try {
            $celulas = $this->celula->where('id_usuario', Auth::id())
                ->with('membros')
                ->paginate(10);
            
            return $this->responseService->response(
                true, 
                200, 
                'Células listadas com sucesso!', 
                $celulas
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao listar células: ' . $e->getMessage()
            );
        }
    }

    /**
     * Busca uma célula específica
     */
    public function buscarCelula(int $id): JsonResponse
    {
        try {
            $celula = $this->celula->where('id_usuario', Auth::id())
                ->with('membros')
                ->findOrFail($id);
            
            return $this->responseService->response(
                true, 
                200, 
                'Célula encontrada com sucesso!', 
                $celula
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                404, 
                'Célula não encontrada.'
            );
        }
    }
}
