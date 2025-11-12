<div class="space-y-8">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Avisos</h1>
        @php
            $isLider = auth()->check() && auth()->user() && auth()->user()->isLider();
        @endphp
        
        @if($isLider)
            <button wire:click="$set('showForm', true)" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-semibold" style="background-color: #2563eb !important; color: white !important;">
                Novo Aviso
            </button>
        @endif
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded">
            {{ session('message') }}
        </div>
    @endif

    <!-- Formulário de Criação/Edição -->
    @if($showForm)
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4" style="color: #111827 !important;">{{ $isEditing ? 'Editar Aviso' : 'Novo Aviso' }}</h3>
            
            <form wire:submit.prevent="{{ $isEditing ? 'atualizar' : 'criar' }}">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Título</label>
                        <input type="text" wire:model="titulo" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500" style="background-color: white !important; color: #111827 !important;">
                        @error('titulo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Prioridade</label>
                        <select wire:model="prioridade" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500" style="background-color: white !important; color: #111827 !important;">
                            <option value="normal">Normal</option>
                            <option value="urgente">Urgente</option>
                            <option value="oracao">Oração</option>
                        </select>
                        @error('prioridade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Célula Destinatária</label>
                    <select wire:model="destinatario_id" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500" style="background-color: white !important; color: #111827 !important;">
                        <option value="">Selecione uma célula</option>
                        @foreach($celulas as $celula)
                            <option value="{{ $celula->id }}">{{ $celula->nome }}</option>
                        @endforeach
                    </select>
                    @error('destinatario_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Mensagem</label>
                    <textarea wire:model="mensagem" rows="4" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Digite sua mensagem..." style="background-color: white !important; color: #111827 !important;"></textarea>
                    @error('mensagem') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end space-x-2 mt-4">
                    <button type="button" wire:click="cancelar" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors" style="background-color: #6b7280 !important; color: white !important;">
                        Cancelar
                    </button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors" style="background-color: #2563eb !important; color: white !important;">
                        {{ $isEditing ? 'Atualizar' : 'Criar' }}
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Lista de Avisos -->
    <div class="space-y-6">
        @forelse($avisos as $aviso)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                <div class="px-6 py-4 {{ $aviso->prioridade === 'urgente' ? 'bg-red-50 border-l-4 border-red-500' : ($aviso->prioridade === 'oracao' ? 'bg-blue-50 border-l-4 border-blue-500' : 'bg-gray-50 border-l-4 border-gray-500') }}">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $aviso->titulo }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $aviso->autor->name }} • {{ $aviso->destinatario->nome }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-1 text-xs rounded-full {{ $aviso->prioridade === 'urgente' ? 'bg-red-200 text-red-800' : ($aviso->prioridade === 'oracao' ? 'bg-blue-200 text-blue-800' : 'bg-gray-200 text-gray-800') }}">
                                {{ ucfirst($aviso->prioridade) }}
                            </span>
                            @if(auth()->user()->isLider())
                                <button wire:click="editar({{ $aviso->id }})" class="text-blue-600 hover:text-blue-800">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button wire:click="excluir({{ $aviso->id }})" wire:confirm="Tem certeza que deseja excluir este aviso?" class="text-red-600 hover:text-red-800">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4">
                    <p class="text-gray-700 leading-relaxed">{{ $aviso->mensagem }}</p>
                    <div class="mt-4 flex justify-between items-center text-sm text-gray-500">
                        <span>{{ $aviso->data_envio->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4.828 7l2.586 2.586a2 2 0 002.828 0L12.828 7H4.828z"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhum aviso encontrado</h3>
                <p class="mt-1 text-sm text-gray-500">Não há avisos para exibir no momento.</p>
            </div>
        @endforelse
    </div>

    <!-- Paginação -->
    <div class="mt-6">
        {{ $avisos->links() }}
    </div>
</div>
