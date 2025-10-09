<?php

namespace App\Livewire;

use App\Models\Celula;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
#[Layout('components.layouts.app.sidebar')]
class Celulas extends Component
{
    use WithPagination;

    public $nome, $descricao, $dia_semana, $horario, $localizacao, $status, $celula_id;
    public $isEditing = false;

    protected $rules = [
        'nome' => 'required|string|max:255',
        'descricao' => 'nullable|string',
        'dia_semana' => 'required|string|max:50',
        'horario' => 'required',
        'localizacao' => 'required|string|max:255',
        'status' => 'required|in:ativa,inativa',
    ];

    public function render()
    {
        $user = auth()->user();
        
        if ($user->isLider()) {
            // Líder vê apenas suas próprias células
            $celulas = Celula::where('id_usuario', $user->id)->paginate(10);
        } else {
            // Participante vê apenas a célula da qual faz parte
            $celulas = $user->celulas()->paginate(10);
        }

        return view('livewire.celulas', [
            'celulas' => $celulas,
        ]);
    }

    public function salvar()
    {
        $this->validate();

        // Verificar se o usuário é líder
        if (!auth()->user()->isLider()) {
            session()->flash('error', 'Apenas líderes podem criar células.');
            return;
        }

        Celula::create([
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'id_usuario' => auth()->id(), // Líder da célula é o usuário logado
            'dia_semana' => $this->dia_semana,
            'horario' => $this->horario,
            'localizacao' => $this->localizacao,
            'status' => $this->status,
        ]);

        $this->reset(['nome','descricao','dia_semana','horario','localizacao','status']);
        session()->flash('message', 'Célula criada com sucesso!');
    }

    public function editar($id)
    {
        $celula = Celula::findOrFail($id);
        
        // Verificar se o usuário pode editar esta célula
        if (!auth()->user()->isLider() || $celula->id_usuario !== auth()->id()) {
            session()->flash('error', 'Você não tem permissão para editar esta célula.');
            return;
        }

        $this->celula_id = $celula->id;
        $this->nome = $celula->nome;
        $this->descricao = $celula->descricao;
        $this->dia_semana = $celula->dia_semana;
        $this->horario = $celula->horario;
        $this->localizacao = $celula->localizacao;
        $this->status = $celula->status;
        $this->isEditing = true;
    }

    public function atualizar()
    {
        $this->validate();

        $celula = Celula::findOrFail($this->celula_id);
        
        // Verificar se o usuário pode editar esta célula
        if (!auth()->user()->isLider() || $celula->id_usuario !== auth()->id()) {
            session()->flash('error', 'Você não tem permissão para editar esta célula.');
            return;
        }

        $celula->update([
            'nome' => $this->nome,
            'descricao' => $this->descricao,
            'dia_semana' => $this->dia_semana,
            'horario' => $this->horario,
            'localizacao' => $this->localizacao,
            'status' => $this->status,
        ]);

        $this->reset(['nome','descricao','dia_semana','horario','localizacao','status','isEditing','celula_id']);
        session()->flash('message', 'Célula atualizada com sucesso!');
    }

    public function deletar($id)
    {
        $celula = Celula::findOrFail($id);
        
        // Verificar se o usuário pode deletar esta célula
        if (!auth()->user()->isLider() || $celula->id_usuario !== auth()->id()) {
            session()->flash('error', 'Você não tem permissão para deletar esta célula.');
            return;
        }

        $celula->delete();
        session()->flash('message', 'Célula removida com sucesso!');
    }

    public function cancelar()
    {
        $this->reset(['nome','descricao','dia_semana','horario','localizacao','status','isEditing','celula_id']);
    }
}
