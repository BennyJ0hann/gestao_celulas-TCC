<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CelulaRequest;
use App\Services\CelulaService;
use App\Services\ResponseService;
use Illuminate\Http\JsonResponse;

class CelulaController extends Controller
{
    public function __construct(
        protected CelulaService $celulaService,
        protected ResponseService $responseService
    ) {}

    /**
     * Lista todas as células do usuário
     */
    public function index(): JsonResponse
    {
        return $this->celulaService->listarCelulas();
    }

    /**
     * Cria uma nova célula
     */
    public function store(CelulaRequest $request): JsonResponse
    {
        return $this->celulaService->criarCelula($request->validated());
    }

    /**
     * Busca uma célula específica
     */
    public function show(int $id): JsonResponse
    {
        return $this->celulaService->buscarCelula($id);
    }

    /**
     * Atualiza uma célula
     */
    public function update(CelulaRequest $request, int $id): JsonResponse
    {
        return $this->celulaService->atualizarCelula($id, $request->validated());
    }

    /**
     * Remove uma célula
     */
    public function destroy(int $id): JsonResponse
    {
        return $this->celulaService->deletarCelula($id);
    }
}
