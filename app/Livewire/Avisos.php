<?php

namespace App\Livewire;

use App\Models\Aviso;
use App\Models\Celula;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

#[Layout('components.layouts.app.sidebar')]
class Avisos extends Component
{
    use WithPagination;

    public $titulo, $mensagem, $prioridade = 'normal', $destinatario_id, $aviso_id;
    public $isEditing = false;
    public $showForm = false;

    protected $rules = [
        'titulo' => 'required|string|max:255',
        'mensagem' => 'required|string',
        'prioridade' => 'required|in:normal,urgente,oracao',
        'destinatario_id' => 'required|exists:celulas,id',
    ];

    public function render()
    {
        $user = Auth::user();
        
        
        if ($user && $user->isLider()) {
            // Líder vê avisos das suas células
            $celulasIds = $user->celulasLideradas()->pluck('id');
            $avisos = Aviso::whereIn('destinatario_id', $celulasIds)
                ->with(['autor', 'destinatario'])
                ->orderBy('data_envio', 'desc')
                ->paginate(10);
        } else {
            // Membro vê avisos da sua célula
            $celula = $user ? $user->minhaCelula() : null;
            if ($celula) {
                $celulaId = $celula->id;
                // Buscar avisos da célula do membro OU criados pelo líder da célula
                $liderId = $celula->id_usuario;
                $avisos = Aviso::where(function($query) use ($celulaId, $liderId) {
                    $query->where('destinatario_id', $celulaId)
                        ->orWhere(function($q) use ($liderId) {
                            $q->where('usuario_id', $liderId);
                        });
                })
                ->with(['autor', 'destinatario'])
                ->orderBy('data_envio', 'desc')
                ->paginate(10);
            } else {
                // Retorna um paginator vazio para membros sem célula
                $avisos = Aviso::whereRaw('1 = 0')->paginate(10);
            }
        }

        return view('livewire.avisos', [
            'avisos' => $avisos,
            'celulas' => $user && $user->isLider() ? $user->celulasLideradas()->where('status', 'ativa')->get() : collect(),
        ]);
    }

    public function criar()
    {
        $this->validate();
        
        Aviso::create([
            'titulo' => $this->titulo,
            'mensagem' => $this->mensagem,
            'prioridade' => $this->prioridade,
            'destinatario_id' => $this->destinatario_id,
            'usuario_id' => Auth::id(),
            'data_envio' => now(),
        ]);

        $this->reset(['titulo', 'mensagem', 'prioridade', 'destinatario_id']);
        $this->showForm = false;
        session()->flash('message', 'Aviso criado com sucesso!');
    }

    public function editar($id)
    {
        $aviso = Aviso::findOrFail($id);
        $this->aviso_id = $id;
        $this->titulo = $aviso->titulo;
        $this->mensagem = $aviso->mensagem;
        $this->prioridade = $aviso->prioridade;
        $this->destinatario_id = $aviso->destinatario_id;
        $this->isEditing = true;
        $this->showForm = true;
    }

    public function atualizar()
    {
        $this->validate();
        
        $aviso = Aviso::findOrFail($this->aviso_id);
        $aviso->update([
            'titulo' => $this->titulo,
            'mensagem' => $this->mensagem,
            'prioridade' => $this->prioridade,
            'destinatario_id' => $this->destinatario_id,
        ]);

        $this->reset(['titulo', 'mensagem', 'prioridade', 'destinatario_id', 'aviso_id']);
        $this->isEditing = false;
        $this->showForm = false;
        session()->flash('message', 'Aviso atualizado com sucesso!');
    }

    public function excluir($id)
    {
        Aviso::findOrFail($id)->delete();
        session()->flash('message', 'Aviso excluído com sucesso!');
    }

    public function cancelar()
    {
        $this->reset(['titulo', 'mensagem', 'prioridade', 'destinatario_id', 'aviso_id']);
        $this->isEditing = false;
        $this->showForm = false;
    }
}
