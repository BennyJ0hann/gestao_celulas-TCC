<?php

namespace App\Services;

use App\Models\Reuniao;
use App\Models\Celula;
use App\Models\Presenca;
use App\Services\ResponseService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;

class ReuniaoService
{
    public function __construct(
        protected Reuniao $reuniao,
        protected Celula $celula,
        protected Presenca $presenca,
        protected ResponseService $responseService
    ) {}

    /**
     * Cria uma nova reunião
     */
    public function criarReuniao(array $dados): JsonResponse
    {
        try {
            // Verificar se a célula existe e pertence ao usuário
            $celula = $this->celula->where('id_usuario', Auth::id())
                ->findOrFail($dados['celula_id']);

            $reuniao = $this->reuniao->create($dados);
            
            return $this->responseService->response(
                true, 
                201, 
                'Reunião criada com sucesso!', 
                $reuniao->load('celula')
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao criar reunião: ' . $e->getMessage()
            );
        }
    }

    /**
     * Atualiza uma reunião existente
     */
    public function atualizarReuniao(int $id, array $dados): JsonResponse
    {
        try {
            $reuniao = $this->reuniao->findOrFail($id);
            
            // Verificar se a célula da reunião pertence ao usuário
            if ($reuniao->celula->id_usuario !== Auth::id()) {
                return $this->responseService->response(
                    false, 
                    403, 
                    'Você não tem permissão para editar esta reunião.'
                );
            }
            
            $reuniao->update($dados);
            
            return $this->responseService->response(
                true, 
                200, 
                'Reunião atualizada com sucesso!', 
                $reuniao->load('celula')
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao atualizar reunião: ' . $e->getMessage()
            );
        }
    }

    /**
     * Remove uma reunião
     */
    public function deletarReuniao(int $id): JsonResponse
    {
        try {
            $reuniao = $this->reuniao->findOrFail($id);
            
            // Verificar se a célula da reunião pertence ao usuário
            if ($reuniao->celula->id_usuario !== Auth::id()) {
                return $this->responseService->response(
                    false, 
                    403, 
                    'Você não tem permissão para deletar esta reunião.'
                );
            }
            
            $reuniao->delete();
            
            return $this->responseService->response(
                true, 
                200, 
                'Reunião removida com sucesso!'
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao deletar reunião: ' . $e->getMessage()
            );
        }
    }

    /**
     * Lista todas as reuniões
     */
    public function listarReunioes(array $filtros = []): JsonResponse
    {
        try {
            $query = $this->reuniao->with('celula')
                ->whereHas('celula', function($q) {
                    $q->where('id_usuario', Auth::id());
                });

            // Aplicar filtros
            if (isset($filtros['celula_id']) && $filtros['celula_id']) {
                $query->where('celula_id', $filtros['celula_id']);
            }

            if (isset($filtros['data_inicio']) && $filtros['data_inicio']) {
                $query->where('data_reuniao', '>=', $filtros['data_inicio']);
            }

            if (isset($filtros['data_fim']) && $filtros['data_fim']) {
                $query->where('data_reuniao', '<=', $filtros['data_fim']);
            }

            $reunioes = $query->paginate(10);
            
            return $this->responseService->response(
                true, 
                200, 
                'Reuniões listadas com sucesso!', 
                $reunioes
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao listar reuniões: ' . $e->getMessage()
            );
        }
    }

    /**
     * Registra presenças em uma reunião
     */
    public function registrarPresencas(int $reuniaoId, array $presencas): JsonResponse
    {
        try {
            $reuniao = $this->reuniao->findOrFail($reuniaoId);
            
            // Verificar se a célula da reunião pertence ao usuário
            if ($reuniao->celula->id_usuario !== Auth::id()) {
                return $this->responseService->response(
                    false, 
                    403, 
                    'Você não tem permissão para registrar presenças nesta reunião.'
                );
            }

            // Remover presenças existentes
            $this->presenca->where('reuniao_id', $reuniaoId)->delete();

            // Registrar novas presenças
            foreach ($presencas as $userId => $presente) {
                if ($presente) {
                    $this->presenca->create([
                        'reuniao_id' => $reuniaoId,
                        'usuario_id' => $userId,
                        'presente' => true,
                    ]);
                }
            }
            
            return $this->responseService->response(
                true, 
                200, 
                'Presenças registradas com sucesso!'
            );
        } catch (\Exception $e) {
            return $this->responseService->response(
                false, 
                500, 
                'Erro ao registrar presenças: ' . $e->getMessage()
            );
        }
    }
}
