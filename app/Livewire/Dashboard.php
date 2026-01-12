<?php

namespace App\Livewire;

use App\Models\Aviso;
use App\Models\Campanha;
use App\Models\Conteudo;
use App\Models\Reuniao;
use App\Models\Presenca;
use App\Models\PresencaCelula;
use App\Models\MembroCelula;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

#[Layout('components.layouts.app.sidebar')]
class Dashboard extends Component
{
    public function render()
    {
        $user = Auth::user();
        
        // Dados específicos do usuário
        $dados = $this->obterDadosDashboard($user);
        
        return view('livewire.dashboard', $dados);
    }

    private function obterDadosDashboard($user)
    {
        if ($user->isLider()) {
            return $this->dadosLider($user);
        } else {
            return $this->dadosMembro($user);
        }
    }

    private function dadosLider($user)
    {
        // Células lideradas
        $celulas = $user->celulasLideradas;
        $celulasIds = $celulas->pluck('id');
        
        // Avisos recentes das células
        $avisos = Aviso::whereIn('destinatario_id', $celulasIds)
            ->with(['autor', 'destinatario'])
            ->orderBy('data_envio', 'desc')
            ->limit(3)
            ->get();
        
        // Campanhas criadas pelo líder (usar método isAtiva() para status dinâmico)
        $campanhas = Campanha::where('criador_id', $user->id)
            ->where('data_fim', '>', now())
            ->orderBy('created_at', 'desc')
            ->limit(2)
            ->get()
            ->filter(fn($campanha) => $campanha->isAtiva());
        
        // Conteúdos recentes criados pelo líder ou associados às suas células
        $conteudos = Conteudo::where(function($query) use ($user, $celulasIds) {
            $query->where('autor_id', $user->id)
                ->orWhereIn('celula_id', $celulasIds);
        })
        ->orderBy('data_publicacao', 'desc')
        ->limit(2)
        ->get();
        
        // Próxima reunião (ordenar por data e hora)
        $proximaReuniao = Reuniao::whereIn('celula_id', $celulasIds)
            ->where(function($query) {
                $query->where('data_reuniao', '>', now()->format('Y-m-d'))
                    ->orWhere(function($q) {
                        $q->where('data_reuniao', '=', now()->format('Y-m-d'))
                          ->where(function($q2) {
                              $q2->whereNull('hora_reuniao')
                                 ->orWhere('hora_reuniao', '>=', now()->format('H:i:s'));
                          });
                    });
            })
            ->with('celula')
            ->orderBy('data_reuniao', 'asc')
            ->orderBy('hora_reuniao', 'asc')
            ->first();
        
        // Estatísticas de presença
        $estatisticasPresenca = $this->calcularEstatisticasPresencaLider($user, $celulasIds);
        
        return [
            'user' => $user,
            'celulas' => $celulas,
            'avisos' => $avisos,
            'campanhas' => $campanhas,
            'conteudos' => $conteudos,
            'proximaReuniao' => $proximaReuniao,
            'totalMembros' => $user->celulasLideradas()->withCount('membros')->get()->sum('membros_count'),
            'estatisticasPresenca' => $estatisticasPresenca,
        ];
    }

    private function dadosMembro($user)
    {
        // Célula do membro
        $celula = $user->minhaCelula();
        
        // Avisos da célula
        $avisos = $celula ? 
            Aviso::where('destinatario_id', $celula->id)
                ->with(['autor', 'destinatario'])
                ->orderBy('data_envio', 'desc')
                ->limit(3)
                ->get() : 
            collect();
        
        // Campanhas ativas da célula do membro (incluindo as criadas antes de entrar)
        $campanhas = collect();
        if ($celula) {
            $celulaId = $celula->id;
            $liderId = $celula->id_usuario;
            
            // Buscar campanhas associadas à célula OU criadas pelo líder da célula (usar método isAtiva() para status dinâmico)
            $campanhas = Campanha::where('data_fim', '>', now())
                ->where(function($query) use ($celulaId, $liderId) {
                    $query->whereHas('celulas', function($q) use ($celulaId) {
                        $q->where('celulas.id', $celulaId);
                    })
                    ->orWhere('criador_id', $liderId);
                })
                ->orderBy('created_at', 'desc')
                ->limit(2)
                ->get()
                ->filter(fn($campanha) => $campanha->isAtiva());
        }
        
        // Conteúdos recentes da célula do membro (incluindo os criados antes de entrar)
        $conteudos = collect();
        if ($celula) {
            $celulaId = $celula->id;
            $liderId = $celula->id_usuario;
            
            // Buscar conteúdos associados à célula OU criados pelo líder da célula
            $conteudos = Conteudo::where(function($query) use ($celulaId, $liderId) {
                $query->where('celula_id', $celulaId)
                    ->orWhere('autor_id', $liderId);
            })
            ->orderBy('data_publicacao', 'desc')
            ->limit(2)
            ->get();
        }
        
        // Próxima reunião da célula (ordenar por data e hora)
        $proximaReuniao = $celula ? 
            Reuniao::where('celula_id', $celula->id)
                ->where(function($query) {
                    $query->where('data_reuniao', '>', now()->format('Y-m-d'))
                        ->orWhere(function($q) {
                            $q->where('data_reuniao', '=', now()->format('Y-m-d'))
                              ->where(function($q2) {
                                  $q2->whereNull('hora_reuniao')
                                     ->orWhere('hora_reuniao', '>=', now()->format('H:i:s'));
                              });
                        });
                })
                ->with('celula')
                ->orderBy('data_reuniao', 'asc')
                ->orderBy('hora_reuniao', 'asc')
                ->first() : 
            null;
        
        // Estatísticas de presença do membro
        $estatisticasPresenca = $this->calcularEstatisticasPresencaMembro($user, $celula);
        
        return [
            'user' => $user,
            'celula' => $celula,
            'avisos' => $avisos,
            'campanhas' => $campanhas,
            'conteudos' => $conteudos,
            'proximaReuniao' => $proximaReuniao,
            'estatisticasPresenca' => $estatisticasPresenca,
        ];
    }

    private function calcularEstatisticasPresencaLider($user, $celulasIds)
    {
        // Últimos 30 dias
        $dataInicio = Carbon::now()->subDays(30);
        
        // Presenças em reuniões
        $reunioes = Reuniao::whereIn('celula_id', $celulasIds)
            ->where('data_reuniao', '>=', $dataInicio)
            ->get();
        
        $totalReunioes = $reunioes->count();
        $totalPresencasReunioes = Presenca::whereIn('reuniao_id', $reunioes->pluck('id'))
            ->where('presente', true)
            ->count();
        
        // Presenças semanais em células
        $totalPresencasSemanais = PresencaCelula::whereIn('celula_id', $celulasIds)
            ->where('data_presenca', '>=', $dataInicio)
            ->where('presente', true)
            ->count();
        
        $totalRegistrosSemanais = PresencaCelula::whereIn('celula_id', $celulasIds)
            ->where('data_presenca', '>=', $dataInicio)
            ->count();
        
        // Taxa de presença média
        $taxaPresenca = 0;
        if ($totalReunioes > 0) {
            $totalMembros = MembroCelula::whereIn('celula_id', $celulasIds)
                ->where('status_participacao', 'ativo')
                ->count();
            if ($totalMembros > 0) {
                $totalEsperado = $totalReunioes * $totalMembros;
                $taxaPresenca = $totalEsperado > 0 ? round(($totalPresencasReunioes / $totalEsperado) * 100, 1) : 0;
            }
        }
        
        return [
            'totalReunioes' => $totalReunioes,
            'totalPresencasReunioes' => $totalPresencasReunioes,
            'totalPresencasSemanais' => $totalPresencasSemanais,
            'totalRegistrosSemanais' => $totalRegistrosSemanais,
            'taxaPresenca' => $taxaPresenca,
        ];
    }

    private function calcularEstatisticasPresencaMembro($user, $celula)
    {
        if (!$celula) {
            return [
                'totalReunioes' => 0,
                'minhasPresencas' => 0,
                'taxaPresenca' => 0,
                'totalPresencasSemanais' => 0,
            ];
        }
        
        // Últimos 30 dias
        $dataInicio = Carbon::now()->subDays(30);
        
        // Presenças em reuniões
        $reunioes = Reuniao::where('celula_id', $celula->id)
            ->where('data_reuniao', '>=', $dataInicio)
            ->get();
        
        $totalReunioes = $reunioes->count();
        $minhasPresencas = Presenca::whereIn('reuniao_id', $reunioes->pluck('id'))
            ->where('usuario_id', $user->id)
            ->where('presente', true)
            ->count();
        
        // Presenças semanais
        $totalPresencasSemanais = PresencaCelula::where('celula_id', $celula->id)
            ->where('usuario_id', $user->id)
            ->where('data_presenca', '>=', $dataInicio)
            ->where('presente', true)
            ->count();
        
        $taxaPresenca = $totalReunioes > 0 ? round(($minhasPresencas / $totalReunioes) * 100, 1) : 0;
        
        return [
            'totalReunioes' => $totalReunioes,
            'minhasPresencas' => $minhasPresencas,
            'taxaPresenca' => $taxaPresenca,
            'totalPresencasSemanais' => $totalPresencasSemanais,
        ];
    }
}
