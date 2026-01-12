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

    public $celula_id, $data_reuniao, $hora_reuniao, $tema, $anotacoes, $reuniao_id;
    public $isEditing = false;
    
    // Propriedades para modal de presenças
    public $mostrarModalPresencas = false;
    public $reuniaoIdSelecionada = null;
    public $listaPresencas = [];
    public $nomesMembros = [];

    // Filtros
    public $filtroCelulaId = '';
    public $filtroDataInicio = '';
    public $filtroDataFim = '';

    public function updatedFiltroCelulaId()
    {
        $this->resetPage();
    }

    public function updatedFiltroDataInicio()
    {
        $this->resetPage();
    }

    public function updatedFiltroDataFim()
    {
        $this->resetPage();
    }

    protected $rules = [
        'celula_id' => 'required|exists:celulas,id',
        'data_reuniao' => 'required|date',
        'hora_reuniao' => 'nullable|date_format:H:i',
        'tema' => 'required|string|max:255',
        'anotacoes' => 'nullable|string',
    ];

    public function render()
    {
        $user = auth()->user();
        
        if ($user->isLider()) {
            // Líder vê reuniões de suas células
            $query = Reuniao::with(['celula', 'participantes'])
                ->whereHas('celula', function($q) use ($user) {
                    $q->where('id_usuario', $user->id);
                })
                ->when($this->filtroCelulaId && $this->filtroCelulaId !== '', fn($q) => $q->where('celula_id', $this->filtroCelulaId))
                ->when($this->filtroDataInicio, fn($q) => $q->whereDate('data_reuniao', '>=', $this->filtroDataInicio))
                ->when($this->filtroDataFim, fn($q) => $q->whereDate('data_reuniao', '<=', $this->filtroDataFim))
                ->orderByDesc('data_reuniao');
                
            $celulas = Celula::where('id_usuario', $user->id)->get();
        } else {
            // Participante vê reuniões da célula da qual faz parte
            $minhaCelula = $user->minhaCelula();
            if ($minhaCelula) {
                $query = Reuniao::with(['celula', 'participantes'])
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
            'hora_reuniao' => $this->hora_reuniao,
            'tema' => $this->tema,
            'anotacoes' => $this->anotacoes,
        ]);

        $this->reset(['celula_id','data_reuniao','hora_reuniao','tema','anotacoes']);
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
        $this->hora_reuniao = $reuniao->hora_reuniao;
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
            'hora_reuniao' => $this->hora_reuniao,
            'tema' => $this->tema,
            'anotacoes' => $this->anotacoes,
        ]);

        $this->reset(['celula_id','data_reuniao','hora_reuniao','tema','anotacoes','isEditing','reuniao_id']);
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

    public function abrirModalPresencas($reuniaoId)
    {
        $reuniao = Reuniao::with('celula')->findOrFail($reuniaoId);
        $user = auth()->user();
        
        // Verificar permissão
        if (!$user->isLider() || $reuniao->celula->id_usuario !== $user->id) {
            session()->flash('error', 'Você não tem permissão para registrar presenças.');
            return;
        }

        // Buscar membros ativos da célula
        $membrosIds = MembroCelula::where('celula_id', $reuniao->celula_id)
            ->where('status_participacao', 'ativo')
            ->pluck('usuario_id');

        if ($membrosIds->isEmpty()) {
            session()->flash('error', 'Não há membros ativos nesta célula.');
            return;
        }

        // Buscar presenças já registradas
        $presencasExistentes = Presenca::where('reuniao_id', $reuniaoId)
            ->whereIn('usuario_id', $membrosIds)
            ->pluck('presente', 'usuario_id')
            ->toArray();

        // Buscar nomes dos membros
        $this->nomesMembros = User::whereIn('id', $membrosIds)
            ->pluck('name', 'id')
            ->toArray();

        // Preparar lista de presenças
        $this->listaPresencas = [];
        foreach ($membrosIds as $membroId) {
            $this->listaPresencas[$membroId] = isset($presencasExistentes[$membroId]) 
                ? (bool)$presencasExistentes[$membroId] 
                : false;
        }

        $this->reuniaoIdSelecionada = $reuniaoId;
        $this->mostrarModalPresencas = true;
    }

    public function fecharModalPresencas()
    {
        $this->mostrarModalPresencas = false;
        $this->reuniaoIdSelecionada = null;
        $this->listaPresencas = [];
        $this->nomesMembros = [];
    }

    public function salvarPresencas()
    {
        if (!$this->reuniaoIdSelecionada) {
            session()->flash('error', 'Reunião não selecionada.');
            return;
        }

        $reuniao = Reuniao::with('celula')->findOrFail($this->reuniaoIdSelecionada);
        $user = auth()->user();

        // Verificar permissão
        if (!$user->isLider() || $reuniao->celula->id_usuario !== $user->id) {
            session()->flash('error', 'Você não tem permissão para registrar presenças.');
            $this->fecharModalPresencas();
            return;
        }

        // Salvar presenças
        foreach ($this->listaPresencas as $usuarioId => $presente) {
            Presenca::updateOrCreate(
                [
                    'reuniao_id' => $this->reuniaoIdSelecionada,
                    'usuario_id' => $usuarioId,
                ],
                [
                    'presente' => (bool)$presente,
                ]
            );
        }

        session()->flash('message', 'Presenças registradas com sucesso!');
        $this->fecharModalPresencas();
    }
}
