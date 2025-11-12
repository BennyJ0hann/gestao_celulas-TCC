<?php

namespace App\Livewire;

use App\Models\Campanha;
use App\Models\ParticipacaoCampanha;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.app.sidebar')]
class Campanhas extends Component
{
    use WithPagination;

    public $titulo, $descricao, $tipo_campanha = 'material', $meta_arrecadacao, $data_fim, $campanha_id;
    public $isEditing = false;
    public $showForm = false;
    public $participacao_valor, $participacao_quantidade, $participacao_observacoes;

    protected $rules = [
        'titulo' => 'required|string|max:255',
        'descricao' => 'nullable|string',
        'tipo_campanha' => 'required|in:financeiro,material,outra',
        'meta_arrecadacao' => 'nullable|numeric|min:0',
        'data_fim' => 'required|date|after:today',
    ];

    public function render()
    {
        $user = Auth::user();
        
        if ($user->isLider()) {
            // Líder vê campanhas que criou
            $campanhas = Campanha::where('criador_id', $user->id)
                ->with(['criador', 'participacoes.usuario'])
                ->orderBy('created_at', 'desc')
                ->paginate(10);
            
            // Buscar participações pendentes das campanhas do líder
            $participacoesPendentes = ParticipacaoCampanha::whereHas('campanha', function($query) use ($user) {
                $query->where('criador_id', $user->id);
            })
            ->where('status', 'pendente')
            ->with(['usuario', 'campanha'])
            ->orderBy('data_participacao', 'desc')
            ->get();
        } else {
            // Membro vê campanhas da sua célula (incluindo as criadas antes de entrar)
            $celula = $user->minhaCelula();
            if ($celula) {
                $celulaId = $celula->id;
                $liderId = $celula->id_usuario;
                
                // Buscar campanhas associadas à célula OU criadas pelo líder da célula
                $campanhas = Campanha::where('status', 'ativa')
                    ->where('data_fim', '>', now())
                    ->where(function($query) use ($celulaId, $liderId) {
                        $query->whereHas('celulas', function($q) use ($celulaId) {
                            $q->where('celulas.id', $celulaId);
                        })
                        ->orWhere('criador_id', $liderId);
                    })
                    ->with(['criador', 'participacoes'])
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);
            } else {
                // Retorna um paginator vazio para membros sem célula
                $campanhas = Campanha::whereRaw('1 = 0')->paginate(10);
            }
            $participacoesPendentes = collect();
        }

        return view('livewire.campanhas', [
            'campanhas' => $campanhas,
            'participacoesPendentes' => $participacoesPendentes,
        ]);
    }

    public function criar()
    {
        $this->validate();
        
        $campanha = Campanha::create([
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'tipo_campanha' => $this->tipo_campanha,
            'meta_arrecadacao' => $this->meta_arrecadacao,
            'data_inicio' => now(),
            'data_fim' => $this->data_fim,
            'criador_id' => Auth::id(),
            'status' => 'ativa',
        ]);

        // Associar campanha às células do líder
        $user = Auth::user();
        if ($user->isLider()) {
            $celulasIds = $user->celulasLideradas()->pluck('id');
            $campanha->celulas()->attach($celulasIds, ['data_associacao' => now()]);
        }

        $this->reset(['titulo', 'descricao', 'tipo_campanha', 'meta_arrecadacao', 'data_fim']);
        $this->showForm = false;
        session()->flash('message', 'Campanha criada com sucesso!');
    }

    public function editar($id)
    {
        $campanha = Campanha::findOrFail($id);
        $this->campanha_id = $id;
        $this->titulo = $campanha->titulo;
        $this->descricao = $campanha->descricao;
        $this->tipo_campanha = $campanha->tipo_campanha;
        $this->meta_arrecadacao = $campanha->meta_arrecadacao;
        $this->data_fim = $campanha->data_fim->format('Y-m-d');
        $this->isEditing = true;
        $this->showForm = true;
    }

    public function atualizar()
    {
        $this->validate();
        
        $campanha = Campanha::findOrFail($this->campanha_id);
        $campanha->update([
            'titulo' => $this->titulo,
            'descricao' => $this->descricao,
            'tipo_campanha' => $this->tipo_campanha,
            'meta_arrecadacao' => $this->meta_arrecadacao,
            'data_fim' => $this->data_fim,
        ]);

        $this->reset(['titulo', 'descricao', 'tipo_campanha', 'meta_arrecadacao', 'data_fim', 'campanha_id']);
        $this->isEditing = false;
        $this->showForm = false;
        session()->flash('message', 'Campanha atualizada com sucesso!');
    }

    public function excluir($id)
    {
        Campanha::findOrFail($id)->delete();
        session()->flash('message', 'Campanha excluída com sucesso!');
    }

    public function participar($id)
    {
        $this->campanha_id = $id;
        $this->showForm = true;
    }

    public function salvarParticipacao()
    {
        try {
            if (!$this->campanha_id) {
                session()->flash('error', 'Campanha não selecionada.');
                return;
            }

            $campanha = Campanha::findOrFail($this->campanha_id);
            
            // Validação baseada no tipo de campanha
            if ($campanha->tipo_campanha === 'financeiro') {
                $this->validate([
                    'participacao_valor' => 'required|numeric|min:0.01',
                    'participacao_observacoes' => 'nullable|string',
                ], [
                    'participacao_valor.required' => 'O valor doado é obrigatório.',
                    'participacao_valor.numeric' => 'O valor deve ser um número.',
                    'participacao_valor.min' => 'O valor mínimo é R$ 0,01.',
                ]);
                $this->participacao_quantidade = null;
            } elseif ($campanha->tipo_campanha === 'material') {
                $this->validate([
                    'participacao_quantidade' => 'required|integer|min:1',
                    'participacao_observacoes' => 'nullable|string',
                ], [
                    'participacao_quantidade.required' => 'A quantidade é obrigatória.',
                    'participacao_quantidade.integer' => 'A quantidade deve ser um número inteiro.',
                    'participacao_quantidade.min' => 'A quantidade mínima é 1.',
                ]);
                $this->participacao_valor = null;
            } else {
                $this->validate([
                    'participacao_valor' => 'nullable|numeric|min:0',
                    'participacao_quantidade' => 'nullable|integer|min:1',
                    'participacao_observacoes' => 'nullable|string',
                ]);
            }

            // Verificar se já existe uma participação pendente ou aprovada
            $participacaoExistente = ParticipacaoCampanha::where('usuario_id', Auth::id())
                ->where('campanha_id', $this->campanha_id)
                ->whereIn('status', ['pendente', 'aprovada'])
                ->first();

            if ($participacaoExistente) {
                session()->flash('error', 'Você já possui uma participação nesta campanha.');
                return;
            }

            // Determinar tipo de participação baseado no tipo de campanha
            $tipoParticipacao = 'outro';
            if ($campanha->tipo_campanha === 'financeiro') {
                $tipoParticipacao = 'financeira';
            } elseif ($campanha->tipo_campanha === 'material') {
                $tipoParticipacao = 'voluntario';
            }

            ParticipacaoCampanha::create([
                'usuario_id' => Auth::id(),
                'campanha_id' => $this->campanha_id,
                'data_participacao' => now(),
                'tipo_participacao' => $tipoParticipacao,
                'valor_doado' => $this->participacao_valor,
                'quantidade' => $this->participacao_quantidade,
                'observacoes' => $this->participacao_observacoes,
                'status' => 'pendente',
            ]);

            $this->reset(['participacao_valor', 'participacao_quantidade', 'participacao_observacoes', 'campanha_id']);
            $this->showForm = false;
            session()->flash('message', 'Solicitação de participação enviada! Aguarde a aprovação do líder.');
        } catch (\Illuminate\Validation\ValidationException $e) {
            // Erros de validação são automaticamente exibidos pelo Livewire
            throw $e;
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao salvar participação: ' . $e->getMessage());
        }
    }

    public function cancelar()
    {
        $this->reset(['titulo', 'descricao', 'tipo_campanha', 'meta_arrecadacao', 'data_fim', 'campanha_id', 'participacao_valor', 'participacao_quantidade', 'participacao_observacoes']);
        $this->isEditing = false;
        $this->showForm = false;
    }

    public function calcularProgresso($campanha)
    {
        if (!$campanha->meta_arrecadacao) return 0;
        
        // Soma apenas participações aprovadas
        if ($campanha->tipo_campanha === 'financeiro') {
            $totalArrecadado = $campanha->participacoes()
                ->where('status', 'aprovada')
                ->sum('valor_doado') ?? 0;
        } else {
            $totalArrecadado = $campanha->participacoes()
                ->where('status', 'aprovada')
                ->sum('quantidade') ?? 0;
        }
        return min(100, ($totalArrecadado / $campanha->meta_arrecadacao) * 100);
    }

    public function aprovarDoacao($usuarioId, $campanhaId)
    {
        try {
            $participacao = ParticipacaoCampanha::where('usuario_id', $usuarioId)
                ->where('campanha_id', $campanhaId)
                ->first();
                
            if (!$participacao) {
                session()->flash('error', 'Participação não encontrada.');
                return;
            }
            
            $user = Auth::user();
            $campanha = Campanha::findOrFail($campanhaId);

            // Verificar se o usuário é o líder que criou a campanha
            if ($campanha->criador_id !== $user->id) {
                session()->flash('error', 'Você não tem permissão para aprovar esta doação.');
                return;
            }

            // Aprovar participação usando DB diretamente devido à chave primária composta
            DB::table('participacao_campanha')
                ->where('usuario_id', $usuarioId)
                ->where('campanha_id', $campanhaId)
                ->update(['status' => 'aprovada']);

            session()->flash('message', 'Doação aprovada com sucesso!');
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao aprovar doação: ' . $e->getMessage());
        }
    }

    public function rejeitarDoacao($usuarioId, $campanhaId)
    {
        try {
            $participacao = ParticipacaoCampanha::where('usuario_id', $usuarioId)
                ->where('campanha_id', $campanhaId)
                ->first();
                
            if (!$participacao) {
                session()->flash('error', 'Participação não encontrada.');
                return;
            }
            
            $user = Auth::user();
            $campanha = Campanha::findOrFail($campanhaId);

            // Verificar se o usuário é o líder que criou a campanha
            if ($campanha->criador_id !== $user->id) {
                session()->flash('error', 'Você não tem permissão para rejeitar esta doação.');
                return;
            }

            // Rejeitar participação usando DB diretamente devido à chave primária composta
            DB::table('participacao_campanha')
                ->where('usuario_id', $usuarioId)
                ->where('campanha_id', $campanhaId)
                ->update(['status' => 'rejeitada']);

            session()->flash('message', 'Doação rejeitada.');
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao rejeitar doação: ' . $e->getMessage());
        }
    }
}
