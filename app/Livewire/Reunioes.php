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
        $user = auth()->user();
        
        if ($user->isLider()) {
            // Líder vê reuniões de suas células
            $query = Reuniao::with('celula')
                ->whereHas('celula', function($q) use ($user) {
                    $q->where('id_usuario', $user->id);
                })
                ->when($this->filtroCelulaId, fn($q) => $q->where('celula_id', $this->filtroCelulaId))
                ->when($this->filtroDataInicio, fn($q) => $q->whereDate('data_reuniao', '>=', $this->filtroDataInicio))
                ->when($this->filtroDataFim, fn($q) => $q->whereDate('data_reuniao', '<=', $this->filtroDataFim))
                ->orderByDesc('data_reuniao');
                
            $celulas = Celula::where('id_usuario', $user->id)->get();
        } else {
            // Participante vê reuniões da célula da qual faz parte
            $minhaCelula = $user->minhaCelula();
            if ($minhaCelula) {
                $query = Reuniao::with('celula')
                    ->where('celula_id', $minhaCelula->id)
                    ->when($this->filtroDataInicio, fn($q) => $q->whereDate('data_reuniao', '>=', $this->filtroDataInicio))
                    ->when($this->filtroDataFim, fn($q) => $q->whereDate('data_reuniao', '<=', $this->filtroDataFim))
                    ->orderByDesc('data_reuniao');
                    
                $celulas = collect([$minhaCelula]);
            } else {
                $query = Reuniao::whereRaw('1 = 0'); // Query vazia
                $celulas = collect();
            }
        }

        return view('livewire.reunioes', [
            'reunioes' => $query->paginate(10),
            'celulas' => $celulas,
        ]);
    }

    public function salvar()
    {
        $this->validate();

        // Verificar se o usuário é líder
        if (!auth()->user()->isLider()) {
            session()->flash('error', 'Apenas líderes podem criar reuniões.');
            return;
        }

        // Verificar se a célula pertence ao líder
        $celula = Celula::findOrFail($this->celula_id);
        if ($celula->id_usuario !== auth()->id()) {
            session()->flash('error', 'Você não tem permissão para criar reuniões nesta célula.');
            return;
        }

        Reuniao::create([
            'celula_id' => $this->celula_id,
            'data_reuniao' => $this->data_reuniao,
            'tema' => $this->tema,
            'anotacoes' => $this->anotacoes,
        ]);

        $this->reset(['celula_id','data_reuniao','tema','anotacoes']);
        session()->flash('message', 'Reunião criada com sucesso!');
    }

    public function editar($id)
    {
        $reuniao = Reuniao::findOrFail($id);
        
        // Verificar se o usuário pode editar esta reunião
        if (!auth()->user()->isLider() || $reuniao->celula->id_usuario !== auth()->id()) {
            session()->flash('error', 'Você não tem permissão para editar esta reunião.');
            return;
        }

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
        
        // Verificar se o usuário pode editar esta reunião
        if (!auth()->user()->isLider() || $reuniao->celula->id_usuario !== auth()->id()) {
            session()->flash('error', 'Você não tem permissão para editar esta reunião.');
            return;
        }

        $reuniao->update([
            'celula_id' => $this->celula_id,
            'data_reuniao' => $this->data_reuniao,
            'tema' => $this->tema,
            'anotacoes' => $this->anotacoes,
        ]);

        $this->reset(['celula_id','data_reuniao','tema','anotacoes','isEditing','reuniao_id']);
        session()->flash('message', 'Reunião atualizada com sucesso!');
    }

    public function deletar($id)
    {
        $reuniao = Reuniao::findOrFail($id);
        
        // Verificar se o usuário pode deletar esta reunião
        if (!auth()->user()->isLider() || $reuniao->celula->id_usuario !== auth()->id()) {
            session()->flash('error', 'Você não tem permissão para deletar esta reunião.');
            return;
        }

        $reuniao->delete();
        session()->flash('message', 'Reunião removida com sucesso!');
    }

    public function presencas($reuniaoId)
    {
        $reuniao = Reuniao::with('celula')->findOrFail($reuniaoId);
        
        // Verificar se o usuário pode registrar presenças nesta reunião
        if (!auth()->user()->isLider() || $reuniao->celula->id_usuario !== auth()->id()) {
            session()->flash('error', 'Você não tem permissão para registrar presenças nesta reunião.');
            return;
        }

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
