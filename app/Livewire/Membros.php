<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Celula;
use App\Models\MembroCelula;
use App\Services\MembroService;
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
        'nome' => 'required|string|max:255|min:3',
        'email' => 'required|email',
        'celula_id' => 'required|exists:celulas,id',
    ];

    public function render()
    {
        return view('livewire.membros', [
            'membros' => User::with('celulas')->paginate(10),
            'celulas' => Celula::where('status', 'ativa')->get(),
        ]);
    }

    public function salvar()
    {
        $this->validate([
            'nome' => 'required|string|max:255|min:3',
            'email' => 'required|email|unique:users,email',
            'celula_id' => 'required|exists:celulas,id',
        ]);

        try {
            // Criar usuário
            $user = User::create([
                'name' => $this->nome,
                'email' => $this->email,
                'password' => bcrypt('password123'),
            ]);

            // Associar à célula
            MembroCelula::create([
                'usuario_id' => $user->id,
                'celula_id' => $this->celula_id,
                'data_entrada' => now(),
                'status_participacao' => 'ativo',
            ]);

            $this->reset(['nome', 'email', 'celula_id']);
            session()->flash('message', 'Membro criado com sucesso!');
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao criar membro: ' . $e->getMessage());
        }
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
        $this->validate([
            'nome' => 'required|string|max:255|min:3',
            'email' => 'required|email|unique:users,email,' . $this->membro_id,
            'celula_id' => 'required|exists:celulas,id',
        ]);

        try {
            $membro = User::findOrFail($this->membro_id);
            $membro->update([
                'name' => $this->nome,
                'email' => $this->email,
            ]);

            // Atualizar associação com célula
            MembroCelula::updateOrCreate(
                ['usuario_id' => $membro->id],
                [
                    'celula_id' => $this->celula_id,
                    'data_entrada' => now(),
                    'status_participacao' => 'ativo'
                ]
            );

            $this->reset(['nome', 'email', 'celula_id', 'isEditing', 'membro_id']);
            session()->flash('message', 'Membro atualizado com sucesso!');
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao atualizar membro: ' . $e->getMessage());
        }
    }

    public function deletar($id)
    {
        try {
            // Verificar se o membro é líder de alguma célula
            $celulasLideradas = Celula::where('id_usuario', $id)->count();
            
            if ($celulasLideradas > 0) {
                session()->flash('error', 'Não é possível remover um membro que é líder de uma ou mais células.');
                return;
            }

            // Remover associações com células
            MembroCelula::where('usuario_id', $id)->delete();
            
            // Remover usuário
            User::findOrFail($id)->delete();
            
            session()->flash('message', 'Membro removido com sucesso!');
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao remover membro: ' . $e->getMessage());
        }
    }

    public function cancelar()
    {
        $this->reset(['nome', 'email', 'celula_id', 'isEditing', 'membro_id']);
    }

    public function verEstatisticas($id)
    {
        try {
            $membro = User::with(['celulas', 'reunioes'])->findOrFail($id);
            
            $totalReunioes = $membro->reunioes->count();
            $reunioesPresente = $membro->reunioes->where('pivot.presente', true)->count();
            $taxaPresenca = $totalReunioes > 0 ? round(($reunioesPresente / $totalReunioes) * 100, 2) : 0;
            
            $estatisticas = [
                'membro' => [
                    'id' => $membro->id,
                    'name' => $membro->name,
                    'email' => $membro->email,
                ],
                'total_celulas' => $membro->celulas->count(),
                'celulas_ativas' => $membro->celulas->where('pivot.status_participacao', 'ativo')->count(),
                'total_reunioes' => $totalReunioes,
                'reunioes_presente' => $reunioesPresente,
                'taxa_presenca' => $taxaPresenca
            ];
            
            $this->dispatch('mostrar-estatisticas', $estatisticas);
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao obter estatísticas: ' . $e->getMessage());
        }
    }
}
