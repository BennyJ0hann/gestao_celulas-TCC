<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ReuniaoRequest;
use App\Services\ReuniaoService;
use App\Services\ResponseService;
use Illuminate\Http\JsonResponse;

class ReuniaoController extends Controller
{
    public function __construct(
        protected ReuniaoService $reuniaoService,
        protected ResponseService $responseService
    ) {}

    public function index(): JsonResponse
    {
        return $this->reuniaoService->listarReunioes(request()->only(['celula_id', 'data_inicio', 'data_fim']));
    }

    public function store(ReuniaoRequest $request): JsonResponse
    {
        return $this->reuniaoService->criarReuniao($request->validated());
    }

    public function show(int $id): JsonResponse
    {
        return $this->responseService->response(
            true,
            200,
            'Reunião carregada com sucesso!',
            \App\Models\Reuniao::with('celula', 'participantes')->findOrFail($id)
        );
    }

    public function update(ReuniaoRequest $request, int $id): JsonResponse
    {
        return $this->reuniaoService->atualizarReuniao($id, $request->validated());
    }

    public function destroy(int $id): JsonResponse
    {
        return $this->reuniaoService->deletarReuniao($id);
    }

    public function registrarPresencas(int $id): JsonResponse
    {
        $presencas = (array) request('presencas', []);
        return $this->reuniaoService->registrarPresencas($id, $presencas);
    }

    public function events(): JsonResponse
    {
        $reunioes = \App\Models\Reuniao::with('celula')
            ->orderBy('data_reuniao', 'asc')
            ->get()
            ->map(function ($r) {
                return [
                    'id' => $r->id,
                    'title' => ($r->celula->nome ?? 'Célula') . ' - ' . ($r->tema ?? 'Reunião'),
                    'start' => $r->data_reuniao,
                    'extendedProps' => [
                        'celula' => $r->celula->nome ?? null,
                        'tema' => $r->tema,
                    ],
                ];
            });

        return $this->responseService->response(true, 200, 'Eventos carregados', $reunioes);
    }
}


