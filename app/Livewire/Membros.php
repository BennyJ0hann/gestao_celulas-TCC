<?php

namespace App\Livewire;

use App\Models\User;
use App\Models\Celula;
use App\Models\MembroCelula;
use App\Models\Presenca;
use App\Models\PresencaCelula;
use App\Models\Reuniao;
use App\Services\MembroService;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

#[Layout('components.layouts.app.sidebar')]
class Membros extends Component
{
    use WithPagination;

    public $nome, $email, $celula_id;

    protected $rules = [
        'nome' => 'required|string|max:255|min:3',
        'email' => 'required|email',
        'celula_id' => 'required|exists:celulas,id',
    ];

    public function render()
    {
        // Verificar se o usuário é líder
        if (!Auth::user()->isLider()) {
            abort(403, 'Acesso negado. Apenas líderes podem acessar esta página.');
        }

        $user = Auth::user();
        
        // Obter IDs das células que o líder lidera
        $celulasIds = $user->celulasLideradas()->pluck('id');
        
        // Buscar membros sem célula OU membros das células do líder
        $membros = User::where('tipo_usuario', 'Membro')
            ->where(function($query) use ($celulasIds) {
                $query->whereDoesntHave('celulas') // Membros sem célula
                      ->orWhereHas('celulas', function($q) use ($celulasIds) {
                          $q->whereIn('celula_id', $celulasIds); // Membros das células do líder
                      });
            })
            ->with('celulas')
            ->paginate(10);

        return view('livewire.membros', [
            'membros' => $membros,
            'celulas' => $user->celulasLideradas()->where('status', 'ativa')->get(),
        ]);
    }

    public function salvar()
    {
        $user = Auth::user();
        $celulasIds = $user->celulasLideradas()->pluck('id');
        
        $this->validate([
            'nome' => 'required|string|max:255|min:3',
            'email' => 'required|email|unique:users,email',
            'celula_id' => 'required|exists:celulas,id|in:' . $celulasIds->implode(','),
        ]);

        try {
            // Criar usuário
            $user = User::create([
                'name' => $this->nome,
                'email' => $this->email,
                'password' => bcrypt('password123'),
                'tipo_usuario' => 'Membro',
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


    public function deletar($id)
    {
        try {
            $user = Auth::user();
            $celulasIds = $user->celulasLideradas()->pluck('id');
            
            // Verificar se o membro pertence às células do líder
            $membro = User::where('id', $id)
                ->whereHas('celulas', function($q) use ($celulasIds) {
                    $q->whereIn('celula_id', $celulasIds);
                })
                ->first();
                
            if (!$membro) {
                session()->flash('error', 'Você não tem permissão para remover este membro da célula.');
                return;
            }
            
            // Verificar se o membro é líder de alguma célula
            $celulasLideradas = Celula::where('id_usuario', $id)->count();
            
            if ($celulasLideradas > 0) {
                session()->flash('error', 'Não é possível remover um membro que é líder de uma ou mais células.');
                return;
            }

            // Remover apenas das células do líder (não deletar o usuário)
            MembroCelula::where('usuario_id', $id)
                ->whereIn('celula_id', $celulasIds)
                ->delete();
            
            session()->flash('message', 'Membro removido da célula com sucesso!');
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao remover membro: ' . $e->getMessage());
        }
    }


    public function verEstatisticas($id)
    {
        try {
            $membro = User::with('celulas')->findOrFail($id);
            
            // Buscar células do membro
            $celulasIds = $membro->celulas->pluck('id');
            
            // Estatísticas de reuniões
            $reunioes = Reuniao::whereIn('celula_id', $celulasIds)->get();
            $totalReunioes = $reunioes->count();
            $presencasReunioes = Presenca::where('usuario_id', $id)
                ->whereIn('reuniao_id', $reunioes->pluck('id'))
                ->where('presente', true)
                ->count();
            $taxaPresencaReunioes = $totalReunioes > 0 ? round(($presencasReunioes / $totalReunioes) * 100, 1) : 0;
            
            // Estatísticas de presença semanal
            $totalPresencasSemanais = PresencaCelula::where('usuario_id', $id)
                ->whereIn('celula_id', $celulasIds)
                ->count();
            $presencasSemanais = PresencaCelula::where('usuario_id', $id)
                ->whereIn('celula_id', $celulasIds)
                ->where('presente', true)
                ->count();
            $taxaPresencaSemanal = $totalPresencasSemanais > 0 ? round(($presencasSemanais / $totalPresencasSemanais) * 100, 1) : 0;
            
            // Taxa geral de presença (média entre reuniões e semanais)
            $taxaGeral = 0;
            if ($totalReunioes > 0 || $totalPresencasSemanais > 0) {
                $totalGeral = $totalReunioes + $totalPresencasSemanais;
                $presentesGeral = $presencasReunioes + $presencasSemanais;
                $taxaGeral = round(($presentesGeral / $totalGeral) * 100, 1);
            }
            
            $estatisticas = [
                'membro' => [
                    'id' => $membro->id,
                    'name' => $membro->name,
                    'email' => $membro->email,
                ],
                'total_celulas' => $membro->celulas->count(),
                'celulas_ativas' => $membro->celulas->where('pivot.status_participacao', 'ativo')->count(),
                'celulas_nomes' => $membro->celulas->pluck('nome')->toArray(),
                'total_reunioes' => $totalReunioes,
                'reunioes_presente' => $presencasReunioes,
                'taxa_presenca_reunioes' => $taxaPresencaReunioes,
                'total_presencas_semanais' => $totalPresencasSemanais,
                'presencas_semanais' => $presencasSemanais,
                'taxa_presenca_semanal' => $taxaPresencaSemanal,
                'taxa_presenca' => $taxaGeral
            ];
            
            $this->dispatch('mostrar-estatisticas', $estatisticas);
        } catch (\Exception $e) {
            session()->flash('error', 'Erro ao obter estatísticas: ' . $e->getMessage());
        }
    }
}
