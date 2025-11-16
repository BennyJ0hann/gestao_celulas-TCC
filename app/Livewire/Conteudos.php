<?php

namespace App\Livewire;

use App\Models\Conteudo;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

#[Layout('components.layouts.app.sidebar')]
class Conteudos extends Component
{
    use WithPagination;

    public $titulo, $descricao, $tipo = 'estudo', $url, $versiculo_biblico, $tema_estudo, $conteudo_id, $celula_id;
    public $isEditing = false;
    public $showForm = false;

    protected $rules = [
        'titulo' => 'required|string|max:255',
        'descricao' => 'nullable|string',
        'tipo' => 'required|in:video,artigo,estudo,outro',
        'url' => 'nullable|url',
        'versiculo_biblico' => 'nullable|string|max:255',
        'tema_estudo' => 'nullable|string|max:255',
        'celula_id' => 'required|exists:celulas,id',
    ];

    public function render()
    {
        $user = Auth::user();
        
        if ($user->isLider()) {
            // Líder vê todos os conteúdos que criou
            $conteudos = Conteudo::where('autor_id', $user->id)
                ->with(['autor', 'celula'])
                ->orderBy('data_publicacao', 'desc')
                ->paginate(10);
        } else {
            // Membro vê conteúdos da sua célula (incluindo os criados antes de entrar)
            $celula = $user->minhaCelula();
            if ($celula) {
                $celulaId = $celula->id;
                $liderId = $celula->id_usuario;
                
                // Buscar conteúdos associados à célula OU criados pelo líder da célula
                // Isso garante que membros vejam todos os conteúdos do líder, mesmo que não tenham celula_id definido
                $conteudos = Conteudo::where(function($query) use ($celulaId, $liderId) {
                    $query->where('celula_id', $celulaId)
                        ->orWhere('autor_id', $liderId);
                })
                ->with(['autor', 'celula'])
                ->orderBy('data_publicacao', 'desc')
                ->paginate(10);
            } else {
                // Retorna um paginator vazio para membros sem célula
                $conteudos = Conteudo::whereRaw('1 = 0')->paginate(10);
            }
        }

        return view('livewire.conteudos', [
            'conteudos' => $conteudos,
            'celulas' => $user && $user->isLider() ? $user->celulasLideradas()->where('status', 'ativa')->get() : collect(),
        ]);
    }

    public function criar()
    {
        $this->validate();
        
        Conteudo::create([
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'tipo' => $this->tipo,
            'url' => $this->url,
            'versiculo_biblico' => $this->versiculo_biblico,
            'tema_estudo' => $this->tema_estudo,
            'celula_id' => $this->celula_id,
            'autor_id' => Auth::id(),
            'data_publicacao' => now(),
        ]);

        $this->reset(['titulo', 'descricao', 'tipo', 'url', 'versiculo_biblico', 'tema_estudo', 'celula_id']);
        $this->showForm = false;
        session()->flash('message', 'Conteúdo criado com sucesso!');
    }

    public function editar($id)
    {
        $conteudo = Conteudo::findOrFail($id);
        $this->conteudo_id = $id;
        $this->titulo = $conteudo->titulo;
        $this->descricao = $conteudo->descricao;
        $this->tipo = $conteudo->tipo;
        $this->url = $conteudo->url;
        $this->versiculo_biblico = $conteudo->versiculo_biblico;
        $this->tema_estudo = $conteudo->tema_estudo;
        $this->celula_id = $conteudo->celula_id;
        $this->isEditing = true;
        $this->showForm = true;
    }

    public function atualizar()
    {
        $this->validate();
        
        $conteudo = Conteudo::findOrFail($this->conteudo_id);
        $conteudo->update([
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'tipo' => $this->tipo,
            'url' => $this->url,
            'versiculo_biblico' => $this->versiculo_biblico,
            'tema_estudo' => $this->tema_estudo,
            'celula_id' => $this->celula_id,
        ]);

        $this->reset(['titulo', 'descricao', 'tipo', 'url', 'versiculo_biblico', 'tema_estudo', 'conteudo_id', 'celula_id']);
        $this->isEditing = false;
        $this->showForm = false;
        session()->flash('message', 'Conteúdo atualizado com sucesso!');
    }

    public function excluir($id)
    {
        Conteudo::findOrFail($id)->delete();
        session()->flash('message', 'Conteúdo excluído com sucesso!');
    }

    public function cancelar()
    {
        $this->reset(['titulo', 'descricao', 'tipo', 'url', 'versiculo_biblico', 'tema_estudo', 'conteudo_id', 'celula_id']);
        $this->isEditing = false;
        $this->showForm = false;
    }
}
