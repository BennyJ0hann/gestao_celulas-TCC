<div>
    <!-- Filtros -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 mb-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gradient">Filtros</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">Filtrar por Célula</label>
                <select wire:model="filtroCelulaId" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
                    <option value="">Todas as Células</option>
                    @foreach($celulas as $celula)
                        <option value="{{ $celula->id }}">{{ $celula->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">Data Início</label>
                <input type="date" wire:model="filtroDataInicio" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">Data Fim</label>
                <input type="date" wire:model="filtroDataFim" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200">
            </div>
        </div>
    </div>

    <!-- Formulário de Nova Reunião -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 mb-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gradient">{{ $isEditing ? 'Editar Reunião' : 'Nova Reunião' }}</h3>
        </div>
        <form wire:submit.prevent="{{ $isEditing ? 'atualizar' : 'salvar' }}" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Célula</label>
                    <select wire:model="celula_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 text-gray-900">
                        <option value="">Selecione a Célula</option>
                        @foreach($celulas as $celula)
                            <option value="{{ $celula->id }}">{{ $celula->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Data da Reunião</label>
                    <input type="date" wire:model="data_reuniao" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 text-gray-900">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">Tema</label>
                <input type="text" wire:model="tema" placeholder="Tema da reunião" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 text-gray-900">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">Anotações</label>
                <textarea wire:model="anotacoes" placeholder="Anotações da reunião" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200 text-gray-900"></textarea>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="bg-gradient-to-r from-green-500 to-green-600 text-white px-8 py-3 rounded-xl hover:from-green-600 hover:to-green-700 focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 shadow-lg font-semibold">
                    {{ $isEditing ? 'Atualizar' : 'Salvar' }}
                </button>
            </div>
        </form>
    </div>

    <!-- Lista de Reuniões -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
        <div class="px-8 py-6 border-b border-gray-200/50 bg-gradient-to-r from-gray-50 to-gray-100">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gradient">Reuniões</h3>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Célula</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Data</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Tema</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Anotações</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($reunioes as $reuniao)
                        <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-gray-100 transition-all duration-200">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                    <span class="text-sm font-semibold text-gray-900">{{ $reuniao->celula->nome ?? '---' }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-700 bg-gray-100 px-3 py-1 rounded-full">
                                    {{ \Carbon\Carbon::parse($reuniao->data_reuniao)->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <span class="text-sm font-semibold text-gray-900">{{ $reuniao->tema }}</span>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-sm text-gray-600">{{ Str::limit($reuniao->anotacoes, 50) }}</span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-3">
                                    <button wire:click="editar({{ $reuniao->id }})" class="text-yellow-600 hover:text-yellow-800 bg-yellow-50 hover:bg-yellow-100 px-3 py-1 rounded-lg transition-all duration-200">
                                        Editar
                                    </button>
                                    <button wire:click="presencas({{ $reuniao->id }})" class="text-blue-600 hover:text-blue-800 bg-blue-50 hover:bg-blue-100 px-3 py-1 rounded-lg transition-all duration-200">
                                        Presenças
                                    </button>
                                    <button wire:click="deletar({{ $reuniao->id }})" class="text-red-600 hover:text-red-800 bg-red-50 hover:bg-red-100 px-3 py-1 rounded-lg transition-all duration-200">
                                        Excluir
                                    </button>
                                </div>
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
    @if($showAttendance)
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm overflow-y-auto h-full w-full z-50">
            <div class="relative top-20 mx-auto p-5 border w-11/12 md:w-3/4 lg:w-1/2 shadow-2xl rounded-2xl bg-white">
                <div class="mt-3">
                    <div class="flex items-center mb-6">
                        <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <h3 class="text-2xl font-bold text-gradient">Registrar Presenças</h3>
                    </div>
                    <form wire:submit.prevent="salvarPresencas">
                        <div class="space-y-4 max-h-96 overflow-y-auto">
                            @foreach($presencas as $usuarioId => $checked)
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-all duration-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold text-sm">{{ substr($usuarios[$usuarioId] ?? ('#'.$usuarioId), 0, 1) }}</span>
                                        </div>
                                        <span class="text-sm font-semibold text-gray-900">
                                            {{ $usuarios[$usuarioId] ?? ('#'.$usuarioId) }}
                                        </span>
                                    </div>
                                    <input type="checkbox" wire:model="presencas.{{ $usuarioId }}" class="h-5 w-5 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                                </div>
                            @endforeach
                        </div>
                        <div class="flex justify-end space-x-4 mt-8">
                            <button type="button" wire:click="$set('showAttendance', false)" class="px-6 py-3 text-sm font-semibold text-gray-700 bg-gray-100 rounded-xl hover:bg-gray-200 transition-all duration-200">
                                Cancelar
                            </button>
                            <button type="submit" class="px-6 py-3 text-sm font-semibold text-white bg-gradient-to-r from-green-500 to-green-600 rounded-xl hover:from-green-600 hover:to-green-700 transition-all duration-200 shadow-lg">
                                Salvar Presenças
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>
