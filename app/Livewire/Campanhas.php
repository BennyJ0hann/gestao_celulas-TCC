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
        'data_fim' => 'required|date|after_or_equal:today',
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
                
                // Buscar campanhas associadas à célula OU criadas pelo líder da célula (status dinâmico baseado na data)
                $campanhas = Campanha::where('data_fim', '>', now())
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
        try {
            $this->validate();
            
            // Converter tipo_campanha para o formato do banco se necessário
            $tipoCampanha = $this->tipo_campanha;
            if ($tipoCampanha === 'financeiro') {
                $tipoCampanha = 'financeira';
            } elseif ($tipoCampanha === 'material') {
                $tipoCampanha = 'doacao';
            }
            
            // Determinar status baseado na data
            $dataFim = \Carbon\Carbon::parse($this->data_fim);
            $status = $dataFim->isFuture() ? 'ativa' : 'inativa';
            
            $campanha = Campanha::create([
                'titulo' => $this->titulo,
                'descricao' => $this->descricao,
                'tipo_campanha' => $tipoCampanha,
                'meta_arrecadacao' => $this->meta_arrecadacao,
                'data_inicio' => now(),
                'data_fim' => $this->data_fim,
                'criador_id' => Auth::id(),
                'status' => $status,
            ]);

            // Associar campanha às células do líder (se houver células)
            $user = Auth::user();
            if ($user->isLider()) {
                $celulasIds = $user->celulasLideradas()->pluck('id');
                if ($celulasIds->isNotEmpty()) {
                    $campanha->celulas()->attach($celulasIds, ['data_associacao' => now()]);
                }
            }

            $this->reset(['titulo', 'descricao', 'tipo_campanha', 'meta_arrecadacao', 'data_fim']);
            $this->showForm = false;
            session()->flash('message', 'Campanha criada com sucesso!');
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao criar campanha: ' . $e->getMessage());
            \Log::error('Erro ao criar campanha: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
        }
    }

    public function editar($id)
    {
        $campanha = Campanha::findOrFail($id);
        $this->campanha_id = $id;
        $this->titulo = $campanha->titulo;
        $this->descricao = $campanha->descricao;
        
        // Converter tipo_campanha do banco para o formato do formulário
        $tipoCampanha = $campanha->tipo_campanha;
        if ($tipoCampanha === 'financeira') {
            $tipoCampanha = 'financeiro';
        } elseif ($tipoCampanha === 'doacao') {
            $tipoCampanha = 'material';
        }
        $this->tipo_campanha = $tipoCampanha;
        
        $this->meta_arrecadacao = $campanha->meta_arrecadacao;
        $this->data_fim = $campanha->data_fim->format('Y-m-d');
        $this->isEditing = true;
        $this->showForm = true;
    }

    public function atualizar()
    {
        try {
            $this->validate();
            
            $campanha = Campanha::findOrFail($this->campanha_id);
            
            // Converter tipo_campanha para o formato do banco se necessário
            $tipoCampanha = $this->tipo_campanha;
            if ($tipoCampanha === 'financeiro') {
                $tipoCampanha = 'financeira';
            } elseif ($tipoCampanha === 'material') {
                $tipoCampanha = 'doacao';
            }
            
            // Determinar status baseado na data
            $dataFim = \Carbon\Carbon::parse($this->data_fim);
            $status = $dataFim->isFuture() ? 'ativa' : 'inativa';
            
            $campanha->update([
                'titulo' => $this->titulo,
                'descricao' => $this->descricao,
                'tipo_campanha' => $tipoCampanha,
                'meta_arrecadacao' => $this->meta_arrecadacao,
                'data_fim' => $this->data_fim,
                'status' => $status,
            ]);

            $this->reset(['titulo', 'descricao', 'tipo_campanha', 'meta_arrecadacao', 'data_fim', 'campanha_id']);
            $this->isEditing = false;
            $this->showForm = false;
            session()->flash('message', 'Campanha atualizada com sucesso!');
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao atualizar campanha: ' . $e->getMessage());
            \Log::error('Erro ao atualizar campanha: ' . $e->getMessage());
        }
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
            $tipoCampanha = $campanha->tipo_campanha;
            $isFinanceiro = ($tipoCampanha === 'financeiro' || $tipoCampanha === 'financeira');
            
            if ($isFinanceiro) {
                $this->validate([
                    'participacao_valor' => 'required|numeric|min:0.01',
                    'participacao_observacoes' => 'nullable|string',
                ], [
                    'participacao_valor.required' => 'O valor doado é obrigatório.',
                    'participacao_valor.numeric' => 'O valor deve ser um número.',
                    'participacao_valor.min' => 'O valor mínimo é R$ 0,01.',
                ]);
                $this->participacao_quantidade = null;
            } elseif ($tipoCampanha === 'material' || $tipoCampanha === 'doacao') {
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
            $tipoCampanha = $campanha->tipo_campanha;
            if ($tipoCampanha === 'financeiro' || $tipoCampanha === 'financeira') {
                $tipoParticipacao = 'financeira';
            } elseif ($tipoCampanha === 'material' || $tipoCampanha === 'doacao') {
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
        
        // Recarregar participações para garantir dados atualizados
        $campanha->refresh();
        $campanha->load('participacoes');
        
        // Verificar tipo de campanha (pode ser 'financeira' ou 'financeiro')
        $tipoCampanha = $campanha->tipo_campanha;
        $isFinanceiro = ($tipoCampanha === 'financeiro' || $tipoCampanha === 'financeira');
        
        // Soma apenas participações aprovadas
        if ($isFinanceiro) {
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

            // Atualizar status usando DB diretamente devido à chave primária composta
            DB::table('participacao_campanha')
                ->where('usuario_id', $usuarioId)
                ->where('campanha_id', $campanhaId)
                ->update(['status' => 'aprovada']);

            // Limpar cache do relacionamento para forçar recálculo
            $campanha->refresh();
            $campanha->unsetRelation('participacoes');
            $campanha->load('participacoes');
            
            // Forçar re-renderização do componente Livewire
            $this->resetPage();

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

            // Atualizar status usando DB diretamente devido à chave primária composta
            DB::table('participacao_campanha')
                ->where('usuario_id', $usuarioId)
                ->where('campanha_id', $campanhaId)
                ->update(['status' => 'rejeitada']);

            // Limpar cache do relacionamento para forçar recálculo
            $campanha->refresh();
            $campanha->unsetRelation('participacoes');
            $campanha->load('participacoes');

            session()->flash('message', 'Doação rejeitada.');
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao rejeitar doação: ' . $e->getMessage());
        }
    }
}
