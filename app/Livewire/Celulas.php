<?php

namespace App\Livewire;

use App\Models\Celula;
use App\Models\SolicitacaoEntradaCelula;
use App\Models\PresencaCelula;
use App\Models\MembroCelula;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
#[Layout('components.layouts.app.sidebar')]
class Celulas extends Component
{
    use WithPagination;

    public $nome, $descricao, $dia_semana, $horario, $localizacao, $status, $celula_id;
    public $isEditing = false;
    public $showSolicitacoes = false;
    public $mensagem_solicitacao;
    public $showSolicitacaoModal = false;
    
    // Presença semanal
    public $mostrarModalPresencaSemanal = false;
    public $celulaIdSelecionada = null;
    public $dataPresenca;
    public $listaPresencasSemanais = []; // [usuario_id => bool]
    public $nomesMembrosPresenca = []; // [usuario_id => name]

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
            $solicitacoesPendentes = SolicitacaoEntradaCelula::whereHas('celula', function($query) use ($user) {
                $query->where('id_usuario', $user->id);
            })->where('status', 'pendente')
              ->with(['usuario', 'celula'])
              ->orderBy('data_solicitacao', 'desc')
              ->get();
        } else {
            // Membro vê todas as células ativas (para poder solicitar entrada)
            $celulas = Celula::where('status', 'ativa')->paginate(10);
            $solicitacoesPendentes = collect();
        }

        return view('livewire.celulas', [
            'celulas' => $celulas,
            'solicitacoesPendentes' => $solicitacoesPendentes,
            'minhaCelula' => $user->isMembro() ? $user->minhaCelula() : null,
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

    public function solicitarEntrada($celulaId)
    {
        $user = auth()->user();
        
        // Verificar se já está vinculado a uma célula
        if ($user->minhaCelula()) {
            session()->flash('error', 'Você já está vinculado a uma célula.');
            return;
        }

        // Verificar se já existe uma solicitação pendente
        $solicitacaoExistente = SolicitacaoEntradaCelula::where('usuario_id', $user->id)
            ->where('celula_id', $celulaId)
            ->where('status', 'pendente')
            ->first();

        if ($solicitacaoExistente) {
            session()->flash('error', 'Você já possui uma solicitação pendente para esta célula.');
            return;
        }

        SolicitacaoEntradaCelula::create([
            'usuario_id' => $user->id,
            'celula_id' => $celulaId,
            'status' => 'pendente',
            'mensagem' => $this->mensagem_solicitacao,
            'data_solicitacao' => now(),
        ]);

        $this->reset(['mensagem_solicitacao', 'showSolicitacaoModal']);
        session()->flash('message', 'Solicitação de entrada enviada com sucesso!');
    }

    public function aprovarSolicitacao($solicitacaoId)
    {
        $solicitacao = SolicitacaoEntradaCelula::findOrFail($solicitacaoId);
        $user = auth()->user();

        // Verificar se o líder tem permissão
        if ($solicitacao->celula->id_usuario !== $user->id) {
            session()->flash('error', 'Você não tem permissão para aprovar esta solicitação.');
            return;
        }

        // Aprovar solicitação
        $solicitacao->update([
            'status' => 'aprovada',
            'data_resposta' => now(),
        ]);

        // Adicionar membro à célula
        DB::table('membro_celula')->insert([
            'usuario_id' => $solicitacao->usuario_id,
            'celula_id' => $solicitacao->celula_id,
            'data_entrada' => now(),
            'status_participacao' => 'ativo',
        ]);

        session()->flash('message', 'Solicitação aprovada e membro adicionado à célula!');
    }

    public function rejeitarSolicitacao($solicitacaoId)
    {
        $solicitacao = SolicitacaoEntradaCelula::findOrFail($solicitacaoId);
        $user = auth()->user();

        // Verificar se o líder tem permissão
        if ($solicitacao->celula->id_usuario !== $user->id) {
            session()->flash('error', 'Você não tem permissão para rejeitar esta solicitação.');
            return;
        }

        // Rejeitar solicitação
        $solicitacao->update([
            'status' => 'rejeitada',
            'data_resposta' => now(),
        ]);

        session()->flash('message', 'Solicitação rejeitada.');
    }

    // ========== MÉTODOS DE PRESENÇA SEMANAL ==========
    
    public function abrirPresenca($celulaId)
    {
        $celula = Celula::findOrFail($celulaId);
        $user = auth()->user();

        // Verificar permissão
        if (!$user->isLider() || $celula->id_usuario !== $user->id) {
            session()->flash('error', 'Você não tem permissão para registrar presenças nesta célula.');
            return;
        }

        // Definir data padrão como hoje
        $this->dataPresenca = now()->format('Y-m-d');
        $this->celulaIdSelecionada = $celulaId;

        // Carregar membros ativos da célula
        $membrosIds = MembroCelula::where('celula_id', $celulaId)
            ->where('status_participacao', 'ativo')
            ->pluck('usuario_id');

        if ($membrosIds->isEmpty()) {
            // Permitir abrir o modal mesmo sem membros, mas mostrar mensagem
            $this->listaPresencasSemanais = [];
            $this->nomesMembrosPresenca = [];
            $this->mostrarModalPresencaSemanal = true;
            session()->flash('warning', 'Esta célula ainda não possui membros ativos. Adicione membros antes de registrar presenças.');
            return;
        }

        // Carregar presenças existentes para a data selecionada
        $presencasExistentes = PresencaCelula::where('celula_id', $celulaId)
            ->whereDate('data_presenca', $this->dataPresenca)
            ->whereIn('usuario_id', $membrosIds)
            ->pluck('presente', 'usuario_id')
            ->toArray();

        // Buscar nomes dos membros
        $this->nomesMembrosPresenca = User::whereIn('id', $membrosIds)
            ->pluck('name', 'id')
            ->toArray();

        // Preparar lista de presenças
        $this->listaPresencasSemanais = [];
        foreach ($membrosIds as $membroId) {
            $this->listaPresencasSemanais[$membroId] = isset($presencasExistentes[$membroId]) 
                ? (bool)$presencasExistentes[$membroId] 
                : false;
        }

        $this->mostrarModalPresencaSemanal = true;
    }

    public function atualizarPresencasPorData()
    {
        if (!$this->celulaIdSelecionada || !$this->dataPresenca) {
            return;
        }

        $celula = Celula::findOrFail($this->celulaIdSelecionada);
        $user = auth()->user();

        // Verificar permissão
        if (!$user->isLider() || $celula->id_usuario !== $user->id) {
            session()->flash('error', 'Você não tem permissão para registrar presenças nesta célula.');
            return;
        }

        // Carregar membros ativos
        $membrosIds = MembroCelula::where('celula_id', $this->celulaIdSelecionada)
            ->where('status_participacao', 'ativo')
            ->pluck('usuario_id');

        // Carregar presenças existentes para a nova data
        $presencasExistentes = PresencaCelula::where('celula_id', $this->celulaIdSelecionada)
            ->whereDate('data_presenca', $this->dataPresenca)
            ->whereIn('usuario_id', $membrosIds)
            ->pluck('presente', 'usuario_id')
            ->toArray();

        // Atualizar lista de presenças
        $this->listaPresencasSemanais = [];
        foreach ($membrosIds as $membroId) {
            $this->listaPresencasSemanais[$membroId] = isset($presencasExistentes[$membroId]) 
                ? (bool)$presencasExistentes[$membroId] 
                : false;
        }
    }

    public function fecharModalPresencaSemanal()
    {
        $this->mostrarModalPresencaSemanal = false;
        $this->celulaIdSelecionada = null;
        $this->dataPresenca = null;
        $this->listaPresencasSemanais = [];
        $this->nomesMembrosPresenca = [];
    }

    public function salvarPresencasSemanais()
    {
        if (!$this->celulaIdSelecionada || !$this->dataPresenca) {
            session()->flash('error', 'Dados incompletos para salvar presenças.');
            return;
        }

        $celula = Celula::findOrFail($this->celulaIdSelecionada);
        $user = auth()->user();

        // Verificar permissão
        if (!$user->isLider() || $celula->id_usuario !== $user->id) {
            session()->flash('error', 'Você não tem permissão para registrar presenças nesta célula.');
            $this->fecharModalPresencaSemanal();
            return;
        }

        // Salvar/atualizar presenças
        foreach ($this->listaPresencasSemanais as $usuarioId => $presente) {
            PresencaCelula::updateOrCreate(
                [
                    'celula_id' => $this->celulaIdSelecionada,
                    'usuario_id' => $usuarioId,
                    'data_presenca' => $this->dataPresenca,
                ],
                [
                    'presente' => (bool)$presente,
                ]
            );
        }

        session()->flash('message', 'Presenças registradas com sucesso!');
        $this->fecharModalPresencaSemanal();
    }
}
