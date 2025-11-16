<?php

namespace App\Livewire;

use App\Models\Celula;
use App\Models\Presenca;
use App\Models\PresencaCelula;
use App\Models\Reuniao;
use App\Models\MembroCelula;
use App\Models\User;
use Livewire\Attributes\Layout;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

#[Layout('components.layouts.app.sidebar')]
class RelatoriosPresenca extends Component
{
    public $celulaSelecionada = '';
    public $dataInicio;
    public $dataFim;
    public $tipoRelatorio = 'reunioes'; // 'reunioes' ou 'semanal'
    public $periodo = '30'; // 7, 30, 90, 365

    public function mount()
    {
        $this->dataFim = now()->format('Y-m-d');
        $this->dataInicio = now()->subDays(30)->format('Y-m-d');
    }

    public function updatedPeriodo()
    {
        $this->dataInicio = now()->subDays((int)$this->periodo)->format('Y-m-d');
        $this->dataFim = now()->format('Y-m-d');
    }

    public function updatedCelulaSelecionada()
    {
        // Método para garantir que o componente reaja quando a célula mudar
        // O Livewire já atualiza automaticamente com wire:model.live
    }

    public function updatedDataInicio()
    {
        // Método para garantir que o componente reaja quando a data mudar
    }

    public function updatedDataFim()
    {
        // Método para garantir que o componente reaja quando a data mudar
    }

    public function updatedTipoRelatorio()
    {
        // Método para garantir que o componente reaja quando o tipo mudar
    }

    public function render()
    {
        $user = Auth::user();
        
        if (!$user->isLider()) {
            return view('livewire.relatorios-presenca', [
                'error' => 'Apenas líderes podem acessar relatórios de presença.',
            ]);
        }

        $celulas = $user->celulasLideradas;
        $celulasIds = $celulas->pluck('id');

        // Aplicar filtro de célula se selecionada
        // Se celulaSelecionada estiver vazio ou for "Todas as Células", mostrar todas
        $celulasFiltradas = ($this->celulaSelecionada && $this->celulaSelecionada !== '') 
            ? collect([$this->celulaSelecionada])
            : $celulasIds;

        // Dados para gráficos
        $dadosGrafico = $this->obterDadosGrafico($celulasFiltradas);
        
        // Relatório por membro
        $relatorioMembros = $this->obterRelatorioMembros($celulasFiltradas);
        
        // Estatísticas gerais
        $estatisticas = $this->obterEstatisticas($celulasFiltradas);

        return view('livewire.relatorios-presenca', [
            'celulas' => $celulas,
            'dadosGrafico' => $dadosGrafico,
            'relatorioMembros' => $relatorioMembros,
            'estatisticas' => $estatisticas,
        ]);
    }

    private function obterDadosGrafico($celulasIds)
    {
        $dataInicio = Carbon::parse($this->dataInicio);
        $dataFim = Carbon::parse($this->dataFim);
        
        if ($this->tipoRelatorio === 'reunioes') {
            return $this->dadosGraficoReunioes($celulasIds, $dataInicio, $dataFim);
        } else {
            return $this->dadosGraficoSemanal($celulasIds, $dataInicio, $dataFim);
        }
    }

    private function dadosGraficoReunioes($celulasIds, $dataInicio, $dataFim)
    {
        $reunioes = Reuniao::whereIn('celula_id', $celulasIds)
            ->whereBetween('data_reuniao', [$dataInicio, $dataFim])
            ->orderBy('data_reuniao')
            ->get();

        $labels = [];
        $presencas = [];
        $totalMembros = [];

        foreach ($reunioes as $reuniao) {
            $labels[] = Carbon::parse($reuniao->data_reuniao)->format('d/m/Y');
            $presencas[] = $reuniao->totalPresencas();
            $totalMembros[] = $reuniao->celula->membros()->where('status_participacao', 'ativo')->count();
        }

        return [
            'labels' => $labels,
            'presencas' => $presencas,
            'totalMembros' => $totalMembros,
        ];
    }

    private function dadosGraficoSemanal($celulasIds, $dataInicio, $dataFim)
    {
        $presencas = PresencaCelula::whereIn('celula_id', $celulasIds)
            ->whereBetween('data_presenca', [$dataInicio, $dataFim])
            ->select(
                DB::raw('DATE(data_presenca) as data'),
                DB::raw('COUNT(CASE WHEN presente = 1 THEN 1 END) as presentes'),
                DB::raw('COUNT(*) as total')
            )
            ->groupBy('data')
            ->orderBy('data')
            ->get();

        $labels = [];
        $presentes = [];
        $totais = [];

        foreach ($presencas as $presenca) {
            $labels[] = Carbon::parse($presenca->data)->format('d/m/Y');
            $presentes[] = $presenca->presentes;
            $totais[] = $presenca->total;
        }

        return [
            'labels' => $labels,
            'presencas' => $presentes,
            'totalMembros' => $totais,
        ];
    }

    private function obterRelatorioMembros($celulasIds)
    {
        $dataInicio = Carbon::parse($this->dataInicio);
        $dataFim = Carbon::parse($this->dataFim);

        // Obter todos os membros ativos das células
        $membros = MembroCelula::whereIn('celula_id', $celulasIds)
            ->where('status_participacao', 'ativo')
            ->with(['usuario', 'celula'])
            ->get();

        $relatorio = [];

        foreach ($membros as $membro) {
            // Presenças em reuniões
            $reunioes = Reuniao::where('celula_id', $membro->celula_id)
                ->whereBetween('data_reuniao', [$dataInicio, $dataFim])
                ->get();

            $totalReunioes = $reunioes->count();
            $presencasReunioes = Presenca::whereIn('reuniao_id', $reunioes->pluck('id'))
                ->where('usuario_id', $membro->usuario_id)
                ->where('presente', true)
                ->count();

            // Presenças semanais
            $totalSemanais = PresencaCelula::where('celula_id', $membro->celula_id)
                ->where('usuario_id', $membro->usuario_id)
                ->whereBetween('data_presenca', [$dataInicio, $dataFim])
                ->count();

            $presencasSemanais = PresencaCelula::where('celula_id', $membro->celula_id)
                ->where('usuario_id', $membro->usuario_id)
                ->whereBetween('data_presenca', [$dataInicio, $dataFim])
                ->where('presente', true)
                ->count();

            $taxaReunioes = $totalReunioes > 0 ? round(($presencasReunioes / $totalReunioes) * 100, 1) : 0;
            $taxaSemanal = $totalSemanais > 0 ? round(($presencasSemanais / $totalSemanais) * 100, 1) : 0;

            $relatorio[] = [
                'membro' => $membro->usuario,
                'celula' => $membro->celula,
                'totalReunioes' => $totalReunioes,
                'presencasReunioes' => $presencasReunioes,
                'taxaReunioes' => $taxaReunioes,
                'totalSemanais' => $totalSemanais,
                'presencasSemanais' => $presencasSemanais,
                'taxaSemanal' => $taxaSemanal,
            ];
        }

        // Ordenar por taxa de presença
        usort($relatorio, function($a, $b) {
            return ($b['taxaReunioes'] + $b['taxaSemanal']) <=> ($a['taxaReunioes'] + $a['taxaSemanal']);
        });

        return $relatorio;
    }

    private function obterEstatisticas($celulasIds)
    {
        $dataInicio = Carbon::parse($this->dataInicio);
        $dataFim = Carbon::parse($this->dataFim);

        $reunioes = Reuniao::whereIn('celula_id', $celulasIds)
            ->whereBetween('data_reuniao', [$dataInicio, $dataFim])
            ->get();

        $totalReunioes = $reunioes->count();
        $totalPresencasReunioes = Presenca::whereIn('reuniao_id', $reunioes->pluck('id'))
            ->where('presente', true)
            ->count();

        $totalPresencasSemanais = PresencaCelula::whereIn('celula_id', $celulasIds)
            ->whereBetween('data_presenca', [$dataInicio, $dataFim])
            ->where('presente', true)
            ->count();

        $totalMembros = MembroCelula::whereIn('celula_id', $celulasIds)
            ->where('status_participacao', 'ativo')
            ->count();

        $taxaMedia = 0;
        if ($totalReunioes > 0 && $totalMembros > 0) {
            $totalEsperado = $totalReunioes * $totalMembros;
            $taxaMedia = $totalEsperado > 0 ? round(($totalPresencasReunioes / $totalEsperado) * 100, 1) : 0;
        }

        return [
            'totalReunioes' => $totalReunioes,
            'totalPresencasReunioes' => $totalPresencasReunioes,
            'totalPresencasSemanais' => $totalPresencasSemanais,
            'totalMembros' => $totalMembros,
            'taxaMedia' => $taxaMedia,
        ];
    }

}
