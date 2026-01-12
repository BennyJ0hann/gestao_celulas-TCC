<div>
    <!-- Mensagens de Feedback -->
    @if (session()->has('message'))
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded-lg mb-6">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    <!-- Filtros -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 mb-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <i class="fas fa-filter text-white" style="font-size: 1.25rem;"></i>
            </div>
            <h3 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Filtros</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Filtrar por Célula</label>
                <select wire:model.live="filtroCelulaId" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                    <option value="">Todas as Células</option>
                    @foreach($celulas as $celula)
                        <option value="{{ $celula->id }}">{{ $celula->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Data Início</label>
                <input type="date" wire:model.live="filtroDataInicio" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Data Fim</label>
                <input type="date" wire:model.live="filtroDataFim" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
            </div>
        </div>
    </div>

    <!-- Formulário de Nova Reunião (apenas para líderes) -->
    @if(auth()->user()->isLider())
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 mb-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <i class="fas fa-calendar-check text-white" style="font-size: 1.25rem;"></i>
            </div>
            <h3 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">{{ $isEditing ? 'Editar Reunião' : 'Nova Reunião' }}</h3>
        </div>
        <form wire:submit.prevent="{{ $isEditing ? 'atualizar' : 'salvar' }}" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Célula</label>
                    <select wire:model="celula_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                        <option value="">Selecione a Célula</option>
                        @foreach($celulas as $celula)
                            <option value="{{ $celula->id }}">{{ $celula->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Data da Reunião</label>
                    <input type="date" wire:model="data_reuniao" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Hora da Reunião</label>
                    <input type="time" wire:model="hora_reuniao" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Tema</label>
                <input type="text" wire:model="tema" placeholder="Tema da reunião" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Anotações</label>
                <textarea wire:model="anotacoes" placeholder="Anotações da reunião" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;"></textarea>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-8 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-lg font-semibold" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important; color: white !important; border: none !important;">
                    {{ $isEditing ? 'Atualizar' : 'Salvar' }}
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Lista de Reuniões -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
        <div class="px-8 py-6 border-b border-gray-200/50 bg-gradient-to-r from-gray-50 to-gray-100">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Reuniões</h3>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Célula</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Data</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Tema</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Presença</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Anotações</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($reunioes as $reuniao)
                        <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-gray-100 transition-all duration-200">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-blue-600 rounded-full mr-3"></div>
                                    <span class="text-sm font-semibold text-gray-900" style="color: #111827 !important;">{{ $reuniao->celula->nome ?? '---' }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium text-gray-700 bg-gray-100 px-3 py-1 rounded-full mb-1" style="color: #1f2937 !important; background-color: #e5e7eb !important;">
                                        {{ \Carbon\Carbon::parse($reuniao->data_reuniao)->format('d/m/Y') }}
                                    </span>
                                    @if($reuniao->hora_reuniao)
                                        <span class="text-xs font-semibold text-blue-600 bg-blue-100 px-2 py-1 rounded-full" style="color: #2563eb !important; background-color: #dbeafe !important;">
                                            {{ \Carbon\Carbon::parse($reuniao->hora_reuniao)->format('H:i') }}
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <span class="text-sm font-semibold text-gray-900" style="color: #111827 !important;">{{ $reuniao->tema }}</span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                @php
                                    $totalPresencas = $reuniao->totalPresencas();
                                    $totalMembros = $reuniao->celula->membros()->where('status_participacao', 'ativo')->count();
                                @endphp
                                @if($totalMembros > 0)
                                    <div class="flex items-center space-x-2">
                                        <span class="text-sm font-semibold {{ $totalPresencas > 0 ? 'text-blue-600' : 'text-gray-400' }}" style="color: {{ $totalPresencas > 0 ? '#2563eb' : '#9ca3af' }} !important;">
                                            {{ $totalPresencas }}/{{ $totalMembros }}
                                        </span>
                                        @if($totalPresencas > 0)
                                            <span class="text-xs px-2 py-1 rounded-full bg-blue-100 text-blue-800 font-semibold">
                                                {{ round(($totalPresencas / $totalMembros) * 100) }}%
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-sm text-gray-600" style="color: #4b5563 !important;">{{ Str::limit($reuniao->anotacoes, 50) }}</span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-sm font-medium">
                                @if(auth()->user()->isLider())
                                <div class="flex space-x-3">
                                    <button wire:click="editar({{ $reuniao->id }})" class="px-3 py-1 rounded-lg transition-all duration-200" style="color: #d97706 !important; background-color: #fef3c7 !important; border: 1px solid #fcd34d;">
                                        Editar
                                    </button>
                                    <button 
                                        type="button"
                                        wire:click="abrirModalPresencas({{ $reuniao->id }})" 
                                        class="px-3 py-1 rounded-lg transition-all duration-200 hover:opacity-90" 
                                        style="color: #1d4ed8 !important; background-color: #dbeafe !important; border: 1px solid #93c5fd !important;">
                                        Presenças
                                    </button>
                                    <button wire:click="deletar({{ $reuniao->id }})" class="px-3 py-1 rounded-lg transition-all duration-200" style="color: #dc2626 !important; background-color: #fee2e2 !important; border: 1px solid #fca5a5;">
                                        Excluir
                                    </button>
                                </div>
                                @else
                                <span class="text-sm text-gray-500">Apenas visualização</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-8 py-6 border-t border-gray-200/50 bg-gradient-to-r from-gray-50 to-gray-100">
            {{ $reunioes->links() }}
        </div>
    </div>

    <!-- Modal de Presenças -->
    @if($mostrarModalPresencas)
    <div class="fixed inset-0 z-50 overflow-y-auto" style="display: block;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="fecharModalPresencas"></div>

            <!-- Modal -->
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full relative z-10" wire:click.stop>
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center shadow-lg mr-4">
                                <i class="fas fa-check-circle text-white" style="font-size: 1.25rem;"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white">Registrar Presenças</h3>
                        </div>
                        <button wire:click="fecharModalPresencas" class="text-white hover:text-gray-200 transition-colors">
                            <i class="fas fa-times" style="font-size: 1.25rem;"></i>
                        </button>
                    </div>
                </div>

                <!-- Content -->
                <form wire:submit.prevent="salvarPresencas">
                    <div class="px-6 py-4 max-h-96 overflow-y-auto">
                        @if(!empty($listaPresencas))
                            <div class="space-y-3">
                                @foreach($listaPresencas as $usuarioId => $presente)
                                    <div class="flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-all">
                                        <div class="flex items-center space-x-3 flex-1">
                                            <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                                                <span class="text-white font-bold text-sm">
                                                    {{ strtoupper(substr($nomesMembros[$usuarioId] ?? '?', 0, 1)) }}
                                                </span>
                                            </div>
                                            <span class="text-sm font-semibold" style="color: #111827 !important;">
                                                {{ $nomesMembros[$usuarioId] ?? 'Usuário #' . $usuarioId }}
                                            </span>
                                        </div>
                                        <label class="flex items-center cursor-pointer">
                                            <input 
                                                type="checkbox" 
                                                wire:model.live="listaPresencas.{{ $usuarioId }}" 
                                                class="h-5 w-5 rounded cursor-pointer"
                                                style="accent-color: #2563eb !important;">
                                            <span class="ml-2 text-sm font-medium">
                                                @if($presente)
                                                    <span style="color: #059669 !important;">Presente</span>
                                                @else
                                                    <span style="color: #6b7280 !important;">Ausente</span>
                                                @endif
                                            </span>
                                        </label>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="text-center py-8">
                                <p class="text-gray-500">Nenhum membro encontrado para esta reunião.</p>
                            </div>
                        @endif
                    </div>

                    <!-- Footer -->
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3">
                        <button 
                            type="button" 
                            wire:click="fecharModalPresencas" 
                            class="px-6 py-2 text-sm font-semibold rounded-lg transition-all"
                            style="color: #374151 !important; background-color: #f3f4f6 !important; border: 1px solid #d1d5db !important;">
                            Cancelar
                        </button>
                        <button 
                            type="submit" 
                            wire:loading.attr="disabled"
                            class="px-6 py-2 text-sm font-semibold rounded-lg transition-all shadow-lg disabled:opacity-50"
                            style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important; color: white !important; border: none !important;">
                            <span wire:loading.remove>Salvar Presenças</span>
                            <span wire:loading>Salvando...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    @endif
</div>

