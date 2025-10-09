<div>
    <!-- Mensagens de Feedback -->
    @if (session()->has('message'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    <!-- Formulário de Nova Célula (apenas para líderes) -->
    @if(auth()->user()->isLider())
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 mb-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">{{ $isEditing ? 'Editar Célula' : 'Nova Célula' }}</h3>
        </div>
        <form wire:submit.prevent="{{ $isEditing ? 'atualizar' : 'salvar' }}" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Nome da Célula</label>
                    <input type="text" wire:model="nome" placeholder="Nome da célula" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Dia da Semana</label>
                    <select wire:model="dia_semana" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                        <option value="">Selecione o dia</option>
                        <option value="segunda">Segunda-feira</option>
                        <option value="terca">Terça-feira</option>
                        <option value="quarta">Quarta-feira</option>
                        <option value="quinta">Quinta-feira</option>
                        <option value="sexta">Sexta-feira</option>
                        <option value="sabado">Sábado</option>
                        <option value="domingo">Domingo</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Horário</label>
                    <input type="time" wire:model="horario" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Status</label>
                    <select wire:model="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                        <option value="">Selecione o status</option>
                        <option value="ativa">Ativa</option>
                        <option value="inativa">Inativa</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Localização</label>
                <input type="text" wire:model="localizacao" placeholder="Endereço da célula" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Descrição</label>
                <textarea wire:model="descricao" placeholder="Descrição da célula" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;"></textarea>
            </div>
            <div class="flex justify-end space-x-4">
                @if($isEditing)
                    <button type="button" wire:click="cancelar" class="px-8 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 shadow-lg font-semibold" style="background-color: #6b7280 !important; color: white !important; border: none !important;">
                        Cancelar
                    </button>
                @endif
                <button type="submit" class="px-8 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 shadow-lg font-semibold" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important; color: white !important; border: none !important;">
                    {{ $isEditing ? 'Atualizar' : 'Salvar' }}
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Lista de Células -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
        <div class="px-8 py-6 border-b border-gray-200/50 bg-gradient-to-r from-gray-50 to-gray-100">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Células</h3>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Nome</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Dia</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Horário</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Localização</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Status</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($celulas as $celula)
                        <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-gray-100 transition-all duration-200">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                    <span class="text-sm font-semibold text-gray-900" style="color: #111827 !important;">{{ $celula->nome }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-700 bg-gray-100 px-3 py-1 rounded-full" style="color: #1f2937 !important; background-color: #e5e7eb !important;">
                                    {{ ucfirst($celula->dia_semana) }}
                                </span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <span class="text-sm font-semibold text-gray-900" style="color: #111827 !important;">{{ $celula->horario }}</span>
                            </td>
                            <td class="px-8 py-6">
                                <span class="text-sm text-gray-600" style="color: #4b5563 !important;">{{ Str::limit($celula->localizacao, 30) }}</span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <span class="text-xs px-3 py-1 rounded-full font-semibold {{ $celula->status === 'ativa' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($celula->status) }}
                                </span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-sm font-medium">
                                @if(auth()->user()->isLider())
                                <div class="flex space-x-3">
                                    <button wire:click="editar({{ $celula->id }})" class="px-3 py-1 rounded-lg transition-all duration-200" style="color: #d97706 !important; background-color: #fef3c7 !important; border: 1px solid #fcd34d;">
                                        Editar
                                    </button>
                                    <button wire:click="deletar({{ $celula->id }})" class="px-3 py-1 rounded-lg transition-all duration-200" style="color: #dc2626 !important; background-color: #fee2e2 !important; border: 1px solid #fca5a5;">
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
            {{ $celulas->links() }}
        </div>
    </div>
</div>
