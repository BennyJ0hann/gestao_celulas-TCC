<div class="grid grid-cols-1 md:grid-cols-2 gap-8">
    <!-- Card de Boas-vindas -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <i class="fas fa-heart text-white" style="font-size: 1.25rem;"></i>
            </div>
            <h2 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Bem-vindo, {{ $user->name }}</h2>
        </div>
        <div class="space-y-4 text-gray-700">
            @if($user->isLider())
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                    <p style="color: #374151 !important;">Você lidera <span class="font-bold text-gradient" style="color: #111827 !important;">{{ $celulas->count() }} célula(s)</span></p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                    <p style="color: #374151 !important;">Total de membros: <span class="font-bold text-gray-900" style="color: #111827 !important;">{{ $totalMembros ?? 0 }}</span></p>
                </div>
            @else
                @if($celula)
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                        <p style="color: #374151 !important;">Sua célula é <span class="font-bold text-gradient" style="color: #111827 !important;">{{ $celula->nome }}</span></p>
                    </div>
                @endif
            @endif
            
            @if($proximaReuniao)
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                    <p style="color: #374151 !important;">Próximo encontro: <span class="font-bold text-gray-900" style="color: #111827 !important;">{{ \Carbon\Carbon::parse($proximaReuniao->data_reuniao)->format('d/m/Y') }}</span></p>
                </div>
                @if($proximaReuniao->hora_reuniao)
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                        <p style="color: #374151 !important;">Horário: <span class="font-bold text-gray-900" style="color: #111827 !important;">{{ \Carbon\Carbon::parse($proximaReuniao->hora_reuniao)->format('H:i') }}</span></p>
                    </div>
                @endif
                @if($proximaReuniao->celula && $proximaReuniao->celula->localizacao)
                    <div class="flex items-center space-x-3">
                        <div class="w-2 h-2 bg-blue-600 rounded-full"></div>
                        <p style="color: #374151 !important;">Local: <span class="font-bold text-gray-900" style="color: #111827 !important;">{{ $proximaReuniao->celula->localizacao }}</span></p>
                    </div>
                @endif
            @endif
        </div>
    </div>

    <!-- Card de Avisos -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Avisos Recentes</h2>
        </div>
        <div class="space-y-6">
            @forelse($avisos as $aviso)
                <div class="bg-gradient-to-r {{ $aviso->prioridade === 'urgente' ? 'from-red-50 to-red-100 border-l-4 border-red-500' : ($aviso->prioridade === 'oracao' ? 'from-blue-50 to-blue-100 border-l-4 border-blue-500' : 'from-gray-50 to-gray-100 border-l-4 border-gray-500') }} rounded-xl p-5">
                    <h3 class="font-bold text-gray-900 text-lg mb-2" style="color: #111827 !important;">{{ $aviso->titulo }}</h3>
                    <p class="text-gray-700 mb-3" style="color: #374151 !important;">{{ Str::limit($aviso->mensagem, 100) }}</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500" style="color: #6b7280 !important;">{{ $aviso->autor->name }}</span>
                        <span class="text-xs px-2 py-1 rounded-full font-semibold {{ $aviso->prioridade === 'urgente' ? 'bg-red-200 text-red-800' : ($aviso->prioridade === 'oracao' ? 'bg-blue-200 text-blue-800' : 'bg-gray-200 text-gray-800') }}">{{ ucfirst($aviso->prioridade) }}</span>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center">Nenhum aviso recente</p>
            @endforelse
        </div>
    </div>

    <!-- Card de Temas de Estudo -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <i class="fas fa-book text-white" style="font-size: 1.25rem;"></i>
            </div>
            <h2 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Temas de Estudo</h2>
        </div>
        <div class="space-y-4">
            @forelse($conteudos as $conteudo)
                <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl p-6 border border-purple-200">
                    <div class="flex justify-between items-start mb-3">
                        <span class="text-sm font-bold text-purple-800 bg-purple-200 px-3 py-1 rounded-full" style="color: #6b21a8 !important; background-color: #e9d5ff !important;">{{ ucfirst($conteudo->tipo) }}</span>
                        <span class="text-xs text-purple-600 font-semibold" style="color: #7c3aed !important;">{{ \Carbon\Carbon::parse($conteudo->data_publicacao)->format('d/m/Y') }}</span>
                    </div>
                    <p class="text-sm text-purple-700 mb-3 font-medium" style="color: #7c3aed !important;">Autor: {{ $conteudo->autor->name }}</p>
                    <p class="text-gray-700 text-sm leading-relaxed" style="color: #374151 !important;">{{ Str::limit($conteudo->descricao ?? $conteudo->titulo, 100) }}</p>
                    @if($conteudo->versiculo_biblico)
                        <p class="text-sm text-purple-600 mt-2 font-semibold" style="color: #7c3aed !important;">{{ $conteudo->versiculo_biblico }}</p>
                    @endif
                </div>
            @empty
                <p class="text-gray-500 text-center">Nenhum tema de estudo recente</p>
            @endforelse
        </div>
    </div>

    <!-- Card de Estatísticas de Presença -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <i class="fas fa-chart-bar text-white" style="font-size: 1.25rem;"></i>
            </div>
            <h2 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Estatísticas de Presença</h2>
        </div>
        <div class="space-y-4">
            @if($user->isLider())
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200">
                        <p class="text-sm text-gray-600 mb-1" style="color: #4b5563 !important;">Reuniões (30 dias)</p>
                        <p class="text-2xl font-bold text-blue-600" style="color: #2563eb !important;">{{ $estatisticasPresenca['totalReunioes'] ?? 0 }}</p>
                    </div>
                    <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-4 border border-green-200">
                        <p class="text-sm text-gray-600 mb-1" style="color: #4b5563 !important;">Presenças Registradas</p>
                        <p class="text-2xl font-bold text-green-600" style="color: #16a34a !important;">{{ $estatisticasPresenca['totalPresencasReunioes'] ?? 0 }}</p>
                    </div>
                    <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl p-4 border border-purple-200">
                        <p class="text-sm text-gray-600 mb-1" style="color: #4b5563 !important;">Presenças Semanais</p>
                        <p class="text-2xl font-bold text-purple-600" style="color: #9333ea !important;">{{ $estatisticasPresenca['totalPresencasSemanais'] ?? 0 }}</p>
                    </div>
                    <div class="bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl p-4 border border-orange-200">
                        <p class="text-sm text-gray-600 mb-1" style="color: #4b5563 !important;">Taxa de Presença</p>
                        <p class="text-2xl font-bold text-orange-600" style="color: #ea580c !important;">{{ $estatisticasPresenca['taxaPresenca'] ?? 0 }}%</p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('relatorios.presenca') }}" class="block text-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                        Ver Relatórios Completos →
                    </a>
                </div>
            @else
                <div class="grid grid-cols-2 gap-4">
                    <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-4 border border-blue-200">
                        <p class="text-sm text-gray-600 mb-1" style="color: #4b5563 !important;">Reuniões (30 dias)</p>
                        <p class="text-2xl font-bold text-blue-600" style="color: #2563eb !important;">{{ $estatisticasPresenca['totalReunioes'] ?? 0 }}</p>
                    </div>
                    <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-4 border border-green-200">
                        <p class="text-sm text-gray-600 mb-1" style="color: #4b5563 !important;">Minhas Presenças</p>
                        <p class="text-2xl font-bold text-green-600" style="color: #16a34a !important;">{{ $estatisticasPresenca['minhasPresencas'] ?? 0 }}</p>
                    </div>
                    <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl p-4 border border-purple-200">
                        <p class="text-sm text-gray-600 mb-1" style="color: #4b5563 !important;">Presenças Semanais</p>
                        <p class="text-2xl font-bold text-purple-600" style="color: #9333ea !important;">{{ $estatisticasPresenca['totalPresencasSemanais'] ?? 0 }}</p>
                    </div>
                    <div class="bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl p-4 border border-orange-200">
                        <p class="text-sm text-gray-600 mb-1" style="color: #4b5563 !important;">Minha Frequência</p>
                        <p class="text-2xl font-bold text-orange-600" style="color: #ea580c !important;">{{ $estatisticasPresenca['taxaPresenca'] ?? 0 }}%</p>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Card de Campanhas -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
            </div>
            <h2 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Campanhas</h2>
        </div>
        <div class="space-y-6">
            @forelse($campanhas as $campanha)
                <div class="bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl p-6 border border-orange-200">
                    <h3 class="font-bold text-gray-900 text-lg mb-3" style="color: #111827 !important;">{{ $campanha->titulo }}</h3>
                    @if($campanha->meta_arrecadacao)
                        <div class="w-full bg-gray-200 rounded-full h-3 mb-3">
                            @php
                                $tipoCampanha = $campanha->tipo_campanha;
                                $isFinanceiro = ($tipoCampanha === 'financeiro' || $tipoCampanha === 'financeira');
                                if ($isFinanceiro) {
                                    $totalArrecadado = $campanha->participacoes()->where('status', 'aprovada')->sum('valor_doado') ?? 0;
                                } else {
                                    $totalArrecadado = $campanha->participacoes()->where('status', 'aprovada')->sum('quantidade') ?? 0;
                                }
                                $progresso = $campanha->meta_arrecadacao > 0 ? min(100, ($totalArrecadado / $campanha->meta_arrecadacao) * 100) : 0;
                            @endphp
                            <div class="bg-gradient-to-r from-orange-500 to-orange-600 h-3 rounded-full transition-all duration-500" style="width: {{ $progresso }}%"></div>
                        </div>
                        <div class="flex justify-between items-center mb-4">
                            @if($isFinanceiro)
                                <p class="text-sm text-gray-600 font-medium" style="color: #4b5563 !important;">R$ {{ number_format($totalArrecadado, 2, ',', '.') }} / R$ {{ number_format($campanha->meta_arrecadacao, 2, ',', '.') }}</p>
                            @else
                                <p class="text-sm text-gray-600 font-medium" style="color: #4b5563 !important;">{{ number_format($totalArrecadado, 0, ',', '.') }} / {{ number_format($campanha->meta_arrecadacao, 0, ',', '.') }} unidades</p>
                            @endif
                            <span class="text-sm font-bold text-orange-600" style="color: #ea580c !important;">{{ number_format($progresso, 1) }}%</span>
                        </div>
                    @endif
                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>Termina em: {{ \Carbon\Carbon::parse($campanha->data_fim)->format('d/m/Y') }}</span>
                        <span class="text-xs bg-orange-200 text-orange-800 px-2 py-1 rounded-full font-bold" style="color: #ea580c !important; background-color: #fed7aa !important;">{{ ucfirst($campanha->tipo_campanha) }}</span>
                    </div>
                </div>
            @empty
                <p class="text-gray-500 text-center">Nenhuma campanha ativa</p>
            @endforelse
        </div>
    </div>
</div>
