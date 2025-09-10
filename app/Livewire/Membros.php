<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Celula;
use App\Models\MembroCelula;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
#[Layout('components.layouts.app.sidebar')]

class Membros extends Component
{
    use WithPagination;

    public $nome, $email, $celula_id, $membro_id;
    public $isEditing = false;

    protected $rules = [
        'nome' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'celula_id' => 'required|exists:celulas,id',
    ];

    public function render()
    {
        return view('livewire.membros', [
            'membros' => User::with('celulas')->paginate(10),
            'celulas' => Celula::all(),
        ]);
    }

    public function salvar()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->nome,
            'email' => $this->email,
            'password' => bcrypt('password123'), // Senha padrão
        ]);

        // Adicionar à célula
        MembroCelula::create([
            'usuario_id' => $user->id,
            'celula_id' => $this->celula_id,
            'data_entrada' => now(),
            'status_participacao' => 'ativo',
        ]);

        $this->reset(['nome', 'email', 'celula_id']);
    }

    public function editar($id)
    {
        $membro = User::findOrFail($id);
        $this->membro_id = $membro->id;
        $this->nome = $membro->name;
        $this->email = $membro->email;
        $this->celula_id = $membro->celulas->first()?->id ?? '';
        $this->isEditing = true;
    }

    public function atualizar()
    {
        $this->validate();

        $membro = User::findOrFail($this->membro_id);
        $membro->update([
            'name' => $this->nome,
            'email' => $this->email,
        ]);

        // Atualizar célula
        if ($this->celula_id) {
            MembroCelula::updateOrCreate(
                ['usuario_id' => $membro->id],
                ['celula_id' => $this->celula_id]
            );
        }

        $this->reset(['nome', 'email', 'celula_id', 'isEditing', 'membro_id']);
    }

    public function deletar($id)
    {
        User::findOrFail($id)->delete();
    }
}
