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

    <!-- Formulário de Novo Membro -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 mb-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gradient">{{ $isEditing ? 'Editar Membro' : 'Novo Membro' }}</h3>
        </div>
        <form wire:submit.prevent="{{ $isEditing ? 'atualizar' : 'salvar' }}" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Nome Completo</label>
                    <input type="text" wire:model="nome" placeholder="Nome do membro" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 text-gray-900" style="background-color: white !important;">
                    @error('nome') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3">Email</label>
                    <input type="email" wire:model="email" placeholder="Email do membro" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 text-gray-900" style="background-color: white !important;">
                    @error('email') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3">Célula</label>
                @if($celulas->count() > 0)
                    <select wire:model="celula_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent transition-all duration-200 text-gray-900" style="background-color: white !important;">
                        <option value="">Selecione uma célula</option>
                        @foreach($celulas as $celula)
                            <option value="{{ $celula->id }}">{{ $celula->nome }}</option>
                        @endforeach
                    </select>
                @else
                    <div class="w-full px-4 py-3 border border-red-300 rounded-xl bg-red-50 text-red-600">
                        Nenhuma célula disponível. Crie uma célula primeiro.
                    </div>
                @endif
                @error('celula_id') <span class="text-red-500 text-sm mt-1">{{ $message }}</span> @enderror
            </div>
            <div class="flex justify-end space-x-4">
                @if($isEditing)
                    <button type="button" wire:click="cancelar" class="px-8 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 shadow-lg font-semibold" style="background-color: #6b7280 !important; color: white !important; border: none !important;">
                        Cancelar
                    </button>
                @endif
                <button type="submit" 
                        class="px-8 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 shadow-lg font-semibold"
                        style="background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important; color: white !important; border: none !important;">
                    {{ $isEditing ? 'Atualizar' : 'Salvar' }}
                </button>
            </div>
        </form>
    </div>

    <!-- Lista de Membros -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
        <div class="px-8 py-6 border-b border-gray-200/50 bg-gradient-to-r from-gray-50 to-gray-100">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-r from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h3 class="text-2xl font-bold text-gradient">Membros</h3>
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-gray-200">
                <thead class="bg-gradient-to-r from-gray-50 to-gray-100">
                    <tr>
                        <th class="px-8 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #1f2937 !important;">Nome</th>
                        <th class="px-8 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #1f2937 !important;">Email</th>
                        <th class="px-8 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #1f2937 !important;">Célula</th>
                        <th class="px-8 py-4 text-left text-xs font-bold uppercase tracking-wider" style="color: #1f2937 !important;">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($membros as $membro)
                        <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-gray-100 transition-all duration-200">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-10 h-10 bg-gradient-to-r from-purple-500 to-purple-600 rounded-full flex items-center justify-center mr-4">
                                        <span class="text-white font-bold text-sm">{{ substr($membro->name, 0, 1) }}</span>
                                    </div>
                                    <span class="text-sm font-bold" style="color: #111827 !important;">{{ $membro->name }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <span class="text-sm font-semibold" style="color: #1f2937 !important;">{{ $membro->email }}</span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <span class="text-sm font-semibold px-3 py-1 rounded-full" style="color: #1f2937 !important; background-color: #e5e7eb !important;">
                                    {{ $membro->celulas->first()?->nome ?? 'Sem célula' }}
                                </span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap text-sm font-medium">
                                <div class="flex space-x-2">
                                    <button wire:click="verEstatisticas({{ $membro->id }})" class="px-3 py-1 rounded-lg transition-all duration-200 text-xs font-semibold" style="color: #1d4ed8 !important; background-color: #dbeafe !important; border: 1px solid #93c5fd;">
                                        📊 Stats
                                    </button>
                                    <button wire:click="editar({{ $membro->id }})" class="px-3 py-1 rounded-lg transition-all duration-200 text-xs font-semibold" style="color: #d97706 !important; background-color: #fef3c7 !important; border: 1px solid #fcd34d;">
                                        ✏️ Editar
                                    </button>
                                    <button wire:click="deletar({{ $membro->id }})" class="px-3 py-1 rounded-lg transition-all duration-200 text-xs font-semibold" style="color: #dc2626 !important; background-color: #fee2e2 !important; border: 1px solid #fca5a5;">
                                        🗑️ Excluir
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="px-8 py-6 border-t border-gray-200/50 bg-gradient-to-r from-gray-50 to-gray-100">
            {{ $membros->links() }}
        </div>
    </div>

    <!-- Modal de Estatísticas -->
    <x-modal-estatisticas />
</div>

