<?php

namespace App\Livewire;

use App\Models\Celula;
use App\Models\Reuniao;
use App\Models\Presenca;
use App\Models\MembroCelula;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
#[Layout('components.layouts.app.sidebar')]

class Reunioes extends Component
{
    use WithPagination;

    public $celula_id, $data_reuniao, $tema, $anotacoes, $reuniao_id;
    public $isEditing = false;
    public $showAttendance = false;
    public $reuniaoSelecionadaId = null;
    public $presencas = []; // [usuario_id => bool]
    public $usuarios = []; // [usuario_id => name]

    // Filtros
    public $filtroCelulaId = '';
    public $filtroDataInicio = '';
    public $filtroDataFim = '';

    protected $rules = [
        'celula_id' => 'required|exists:celulas,id',
        'data_reuniao' => 'required|date',
        'tema' => 'required|string|max:255',
        'anotacoes' => 'nullable|string',
    ];

    public function render()
    {
        $query = Reuniao::with('celula')
            ->when($this->filtroCelulaId, fn($q) => $q->where('celula_id', $this->filtroCelulaId))
            ->when($this->filtroDataInicio, fn($q) => $q->whereDate('data_reuniao', '>=', $this->filtroDataInicio))
            ->when($this->filtroDataFim, fn($q) => $q->whereDate('data_reuniao', '<=', $this->filtroDataFim))
            ->orderByDesc('data_reuniao');

        return view('livewire.reunioes', [
            'reunioes' => $query->paginate(10),
            'celulas' => Celula::all(),
        ]);
    }

    public function salvar()
    {
        $this->validate();

        Reuniao::create([
            'celula_id' => $this->celula_id,
            'data_reuniao' => $this->data_reuniao,
            'tema' => $this->tema,
            'anotacoes' => $this->anotacoes,
        ]);

        $this->reset(['celula_id','data_reuniao','tema','anotacoes']);
    }

    public function editar($id)
    {
        $reuniao = Reuniao::findOrFail($id);
        $this->reuniao_id = $reuniao->id;
        $this->celula_id = $reuniao->celula_id;
        $this->data_reuniao = $reuniao->data_reuniao;
        $this->tema = $reuniao->tema;
        $this->anotacoes = $reuniao->anotacoes;
        $this->isEditing = true;
    }

    public function atualizar()
    {
        $this->validate();

        $reuniao = Reuniao::findOrFail($this->reuniao_id);
        $reuniao->update([
            'celula_id' => $this->celula_id,
            'data_reuniao' => $this->data_reuniao,
            'tema' => $this->tema,
            'anotacoes' => $this->anotacoes,
        ]);

        $this->reset(['celula_id','data_reuniao','tema','anotacoes','isEditing','reuniao_id']);
    }

    public function deletar($id)
    {
        Reuniao::findOrFail($id)->delete();
    }

    public function presencas($reuniaoId)
    {
        $reuniao = Reuniao::with('celula')->findOrFail($reuniaoId);

        // Carrega membros ativos da célula
        $membrosAtivos = MembroCelula::where('celula_id', $reuniao->celula_id)
            ->where('status_participacao', 'ativo')
            ->pluck('usuario_id')
            ->all();

        // Carrega presenças existentes
        $existentes = Presenca::where('reuniao_id', $reuniaoId)
            ->pluck('presente', 'usuario_id')
            ->toArray();

        // Preenche mapa de presenças
        $map = [];
        foreach ($membrosAtivos as $usuarioId) {
            $map[$usuarioId] = (bool)($existentes[$usuarioId] ?? false);
        }

        // Carrega nomes dos usuários
        $this->usuarios = User::whereIn('id', $membrosAtivos)
            ->pluck('name', 'id')
            ->toArray();

        $this->presencas = $map;
        $this->reuniaoSelecionadaId = $reuniaoId;
        $this->showAttendance = true;
    }

    public function salvarPresencas()
    {
        if (!$this->reuniaoSelecionadaId) {
            return;
        }

        foreach ($this->presencas as $usuarioId => $presente) {
            Presenca::updateOrCreate(
                [
                    'reuniao_id' => $this->reuniaoSelecionadaId,
                    'usuario_id' => $usuarioId,
                ],
                [
                    'presente' => (bool)$presente,
                ]
            );
        }

        $this->showAttendance = false;
        $this->reuniaoSelecionadaId = null;
        $this->presencas = [];
    }
}
