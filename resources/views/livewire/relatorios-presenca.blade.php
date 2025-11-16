<div class="space-y-8">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Relatórios de Presença</h1>
    </div>

    @if(isset($error))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
            {{ $error }}
        </div>
    @else
        <!-- Filtros -->
        <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-6">
            <h3 class="text-lg font-semibold mb-4" style="color: #111827 !important;">Filtros</h3>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Célula</label>
                    <select wire:model.live="celulaSelecionada" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" style="background-color: white !important; color: #111827 !important;">
                        <option value="">Todas as Células</option>
                        @foreach($celulas ?? [] as $celula)
                            <option value="{{ $celula->id }}">{{ $celula->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Período Rápido</label>
                    <select wire:model.live="periodo" wire:change="updatedPeriodo" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" style="background-color: white !important; color: #111827 !important;">
                        <option value="7">Últimos 7 dias</option>
                        <option value="30">Últimos 30 dias</option>
                        <option value="90">Últimos 90 dias</option>
                        <option value="365">Último ano</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Data Início</label>
                    <input type="date" wire:model.live="dataInicio" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" style="background-color: white !important; color: #111827 !important;">
                </div>
<div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">Data Fim</label>
                    <input type="date" wire:model.live="dataFim" class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" style="background-color: white !important; color: #111827 !important;">
                </div>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-2" style="color: #374151 !important;">Tipo de Relatório</label>
                <div class="flex space-x-4">
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" wire:model.live="tipoRelatorio" value="reunioes" class="mr-2 h-4 w-4 focus:ring-blue-500 border-gray-300" style="accent-color: #2563eb !important; background-color: #ffffff !important; border: 2px solid #d1d5db !important;">
                        <span style="color: #374151 !important;">Reuniões</span>
                    </label>
                    <label class="flex items-center cursor-pointer">
                        <input type="radio" wire:model.live="tipoRelatorio" value="semanal" class="mr-2 h-4 w-4 focus:ring-blue-500 border-gray-300" style="accent-color: #2563eb !important; background-color: #ffffff !important; border: 2px solid #d1d5db !important;">
                        <span style="color: #374151 !important;">Presença Semanal</span>
                    </label>
                </div>
            </div>
        </div>

        <!-- Estatísticas Gerais -->
        @if(isset($estatisticas))
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                    <p class="text-sm text-gray-600 mb-1" style="color: #4b5563 !important;">Total de Reuniões</p>
                    <p class="text-3xl font-bold text-blue-600" style="color: #2563eb !important;">{{ $estatisticas['totalReunioes'] }}</p>
                </div>
                <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                    <p class="text-sm text-gray-600 mb-1" style="color: #4b5563 !important;">Presenças em Reuniões</p>
                    <p class="text-3xl font-bold text-green-600" style="color: #16a34a !important;">{{ $estatisticas['totalPresencasReunioes'] }}</p>
                </div>
                <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                    <p class="text-sm text-gray-600 mb-1" style="color: #4b5563 !important;">Presenças Semanais</p>
                    <p class="text-3xl font-bold text-purple-600" style="color: #9333ea !important;">{{ $estatisticas['totalPresencasSemanais'] }}</p>
                </div>
                <div class="bg-white rounded-xl p-6 border border-gray-200 shadow-sm">
                    <p class="text-sm text-gray-600 mb-1" style="color: #4b5563 !important;">Taxa Média</p>
                    <p class="text-3xl font-bold text-orange-600" style="color: #ea580c !important;">{{ $estatisticas['taxaMedia'] }}%</p>
                </div>
            </div>
        @endif

        <!-- Gráfico -->
        <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold" style="color: #111827 !important;">Gráfico de Presença</h3>
                <button onclick="if(typeof window.exportarCSV === 'function') { window.exportarCSV(); } else { alert('Função de exportar não disponível. Recarregue a página.'); }" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors text-sm font-semibold" style="background-color: #2563eb !important; color: white !important;">
                    📥 Exportar CSV
                </button>
            </div>
            <div id="chartContainer" style="min-height: 400px; position: relative; width: 100%; padding: 20px;">
                <canvas id="presencaChart"></canvas>
            </div>
            <!-- Dados do gráfico para JavaScript - sem wire:ignore para atualizar quando filtros mudarem -->
            <div id="dadosGraficoJson" style="display: none;">@json($dadosGrafico ?? [])</div>
        </div>

        <!-- Relatório por Membro -->
        <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 overflow-hidden">
            <div class="px-6 py-4 border-b border-gray-200 bg-gradient-to-r from-gray-50 to-gray-100">
                <h3 class="text-lg font-semibold" style="color: #111827 !important;">Relatório por Membro</h3>
            </div>
            <div class="overflow-x-auto">
                <table id="tabelaRelatorioMembros" class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Membro</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Célula</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Reuniões</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Presenças</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taxa</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Semanal</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Taxa Semanal</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($relatorioMembros ?? [] as $item)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="flex items-center">
                                        <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-blue-700 rounded-full flex items-center justify-center mr-3">
                                            <span class="text-white font-bold text-sm">{{ substr($item['membro']->name, 0, 1) }}</span>
                                        </div>
                                        <span class="text-sm font-medium text-gray-900">{{ $item['membro']->name }}</span>
                                    </div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">{{ $item['celula']->nome }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['totalReunioes'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['presencasReunioes'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full font-semibold {{ $item['taxaReunioes'] >= 80 ? 'bg-green-100 text-green-800' : ($item['taxaReunioes'] >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $item['taxaReunioes'] }}%
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">{{ $item['presencasSemanais'] }}/{{ $item['totalSemanais'] }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="px-2 py-1 text-xs rounded-full font-semibold {{ $item['taxaSemanal'] >= 80 ? 'bg-green-100 text-green-800' : ($item['taxaSemanal'] >= 50 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $item['taxaSemanal'] }}%
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-4 text-center text-gray-500">Nenhum dado disponível</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
let chartInstance = null;

function obterDadosGrafico() {
    const dadosElement = document.getElementById('dadosGraficoJson');
    if (!dadosElement) {
        return null;
    }
    try {
        return JSON.parse(dadosElement.textContent || '{}');
    } catch (e) {
        console.error('Erro ao parsear dados do gráfico:', e);
        return null;
    }
}

function criarGrafico() {
    console.log('Tentando criar gráfico...');
    const container = document.getElementById('chartContainer');
    if (!container) {
        console.error('Container não encontrado');
        return;
    }

    if (typeof Chart === 'undefined') {
        console.error('Chart.js não foi carregado');
        container.innerHTML = '<p class="text-center text-red-500 py-8" style="color: #ef4444 !important;">Chart.js não foi carregado. Por favor, recarregue a página.</p>';
        return;
    }

    // Restaurar canvas se foi removido
    let canvas = document.getElementById('presencaChart');
    if (!canvas) {
        container.innerHTML = '<canvas id="presencaChart"></canvas>';
        canvas = document.getElementById('presencaChart');
    }

    if (!canvas) {
        console.error('Canvas não encontrado após criação');
        return;
    }

    // Destruir gráfico anterior se existir
    if (chartInstance) {
        try {
            chartInstance.destroy();
        } catch(e) {
            console.warn('Erro ao destruir gráfico anterior:', e);
        }
        chartInstance = null;
    }

    // Obter dados atualizados do elemento
    const dadosGrafico = obterDadosGrafico();
    
    console.log('Dados do gráfico recebidos:', dadosGrafico);
    
    if (!dadosGrafico || !dadosGrafico.labels || dadosGrafico.labels.length === 0) {
        container.innerHTML = '<p class="text-center text-gray-500 py-8" style="color: #6b7280 !important;">Nenhum dado disponível para o período selecionado.</p>';
        return;
    }

    try {
        chartInstance = new Chart(canvas, {
            type: 'line',
            data: {
                labels: dadosGrafico.labels,
                datasets: [
                    {
                        label: 'Presenças',
                        data: dadosGrafico.presencas,
                        borderColor: 'rgb(37, 99, 235)',
                        backgroundColor: 'rgba(37, 99, 235, 0.1)',
                        tension: 0.4,
                        fill: true,
                        pointRadius: 4,
                        pointHoverRadius: 6
                    },
                    {
                        label: 'Total de Membros',
                        data: dadosGrafico.totalMembros,
                        borderColor: 'rgb(156, 163, 175)',
                        backgroundColor: 'rgba(156, 163, 175, 0.1)',
                        tension: 0.4,
                        fill: true,
                        borderDash: [5, 5],
                        pointRadius: 4,
                        pointHoverRadius: 6
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                aspectRatio: 2.5,
                layout: {
                    padding: {
                        top: 10,
                        bottom: 10,
                        left: 10,
                        right: 10
                    }
                },
                plugins: {
                    legend: {
                        display: true,
                        position: 'top',
                        labels: {
                            color: '#374151',
                            font: {
                                size: 12,
                                weight: '500'
                            },
                            padding: 15,
                            usePointStyle: true
                        }
                    },
                    tooltip: {
                        mode: 'index',
                        intersect: false,
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleColor: '#fff',
                        bodyColor: '#fff',
                        borderColor: 'rgba(255, 255, 255, 0.1)',
                        borderWidth: 1
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            color: '#6b7280',
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            color: '#6b7280',
                            font: {
                                size: 11
                            }
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    }
                }
            }
        });
    } catch (error) {
        console.error('Erro ao criar gráfico:', error);
        container.innerHTML = '<p class="text-center text-red-500 py-8" style="color: #ef4444 !important;">Erro ao carregar gráfico: ' + error.message + '</p>';
    }
}

// Função para inicializar o gráfico
function inicializarGrafico() {
    // Aguardar Chart.js carregar
    if (typeof Chart === 'undefined') {
        console.log('Aguardando Chart.js carregar...');
        setTimeout(inicializarGrafico, 100);
        return;
    }
    
    console.log('Chart.js carregado, criando gráfico...');
    setTimeout(() => {
        criarGrafico();
    }, 500);
}

// Inicializar quando DOM estiver pronto
document.addEventListener('DOMContentLoaded', function() {
    console.log('DOM carregado');
    inicializarGrafico();
});

// Se DOM já estiver carregado
if (document.readyState === 'complete' || document.readyState === 'interactive') {
    setTimeout(inicializarGrafico, 1000);
}

// Observer para detectar mudanças no elemento de dados
let observerDados = null;

function iniciarObserverDados() {
    const dadosElement = document.getElementById('dadosGraficoJson');
    if (!dadosElement) {
        setTimeout(iniciarObserverDados, 100);
        return;
    }

    // Criar observer para detectar mudanças no conteúdo do elemento
    observerDados = new MutationObserver(function(mutations) {
        mutations.forEach(function(mutation) {
            if (mutation.type === 'childList' || mutation.type === 'characterData') {
                console.log('Dados do gráfico atualizados - recriando gráfico');
                setTimeout(() => {
                    criarGrafico();
                }, 100);
            }
        });
    });

    observerDados.observe(dadosElement, {
        childList: true,
        characterData: true,
        subtree: true
    });
}

// Recarregar gráfico quando Livewire atualizar
document.addEventListener('livewire:init', function() {
    console.log('Livewire inicializado');
    
    // Iniciar observer de dados
    iniciarObserverDados();
    
    // Hook para quando o componente é atualizado
    Livewire.hook('morph.updated', ({ el, component }) => {
        console.log('Livewire morph.updated - atualizando gráfico');
        setTimeout(() => {
            criarGrafico();
        }, 200);
    });
    
    // Hook para quando uma mensagem é processada
    Livewire.hook('message.processed', (message, component) => {
        console.log('Livewire message.processed - atualizando gráfico');
        setTimeout(() => {
            criarGrafico();
        }, 200);
    });
    
    // Hook para quando o componente é atualizado (versão mais recente)
    Livewire.hook('component.updated', ({ component }) => {
        console.log('Livewire component.updated - atualizando gráfico');
        setTimeout(() => {
            criarGrafico();
        }, 200);
    });
});

// Escutar atualizações do Livewire (versão antiga)
document.addEventListener('livewire:update', function() {
    console.log('Livewire update - atualizando gráfico');
    setTimeout(() => {
        criarGrafico();
    }, 200);
});

// Escutar quando propriedades são atualizadas
document.addEventListener('livewire:updated', function() {
    console.log('Livewire updated - atualizando gráfico');
    setTimeout(() => {
        criarGrafico();
    }, 200);
});

// Iniciar observer quando DOM estiver pronto
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', iniciarObserverDados);
} else {
    iniciarObserverDados();
}

// Função para exportar CSV - garantir que está no escopo global
if (typeof window.exportarCSV === 'undefined') {
    window.exportarCSV = function() {
        try {
            console.log('Iniciando exportação CSV...');
            
            // Obter dados da tabela diretamente do DOM
            const tabela = document.getElementById('tabelaRelatorioMembros');
            if (!tabela) {
                console.error('Tabela não encontrada');
                alert('Nenhuma tabela encontrada para exportar');
                return;
            }
            
            const linhas = tabela.querySelectorAll('tbody tr');
            console.log('Linhas encontradas:', linhas.length);
            
            if (linhas.length === 0) {
                alert('Nenhum dado para exportar');
                return;
            }
            
            let csv = "\xEF\xBB\xBF"; // BOM para UTF-8
            csv += "Membro;Célula;Reuniões (Total);Presenças em Reuniões;Taxa Reuniões (%);Presenças Semanais;Taxa Semanal (%)\n";
            
            linhas.forEach(linha => {
                const celulas = linha.querySelectorAll('td');
                if (celulas.length >= 7) {
                    // Extrair texto de cada célula, removendo espaços e caracteres especiais
                    const membro = (celulas[0].textContent || '').trim().replace(/;/g, ',').replace(/\n/g, ' ').replace(/\s+/g, ' ');
                    const celula = (celulas[1].textContent || '').trim().replace(/;/g, ',').replace(/\n/g, ' ').replace(/\s+/g, ' ');
                    const totalReunioes = (celulas[2].textContent || '').trim();
                    const presencasReunioes = (celulas[3].textContent || '').trim();
                    const taxaReunioes = (celulas[4].textContent || '').trim().replace('%', '').replace(/\s+/g, '');
                    const presencasSemanais = (celulas[5].textContent || '').trim().replace(/\s+/g, ' ');
                    const taxaSemanal = (celulas[6].textContent || '').trim().replace('%', '').replace(/\s+/g, '');
                    
                    csv += `"${membro}";"${celula}";${totalReunioes};${presencasReunioes};${taxaReunioes};"${presencasSemanais}";${taxaSemanal}\n`;
                }
            });
            
            console.log('CSV gerado:', csv.substring(0, 200));
            
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const link = document.createElement('a');
            const url = URL.createObjectURL(blob);
            link.href = url;
            const dataAtual = new Date().toISOString().slice(0,19).replace(/:/g, '-');
            link.download = 'relatorio_presenca_' + dataAtual + '.csv';
            link.style.display = 'none';
            document.body.appendChild(link);
            link.click();
            
            setTimeout(() => {
                document.body.removeChild(link);
                URL.revokeObjectURL(url);
            }, 200);
            
            console.log('CSV exportado com sucesso');
        } catch (error) {
            console.error('Erro ao exportar CSV:', error);
            alert('Erro ao exportar CSV: ' + error.message);
        }
    };
}
</script>
@endpush
