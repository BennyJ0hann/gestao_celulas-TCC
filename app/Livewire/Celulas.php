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
        return view('livewire.celulas', [
            'celulas' => Celula::paginate(10),
        ]);
    }

    public function salvar()
    {
        $this->validate();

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
        Celula::findOrFail($id)->delete();
        session()->flash('message', 'Célula removida com sucesso!');
    }

    public function cancelar()
    {
        $this->reset(['nome','descricao','dia_semana','horario','localizacao','status','isEditing','celula_id']);
    }
}
