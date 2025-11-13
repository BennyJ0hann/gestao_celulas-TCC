<div class="space-y-8">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Temas de Estudo</h1>
        @php
            $isLider = auth()->check() && auth()->user() && auth()->user()->isLider();
        @endphp
        
        @if($isLider)
            <button wire:click="$set('showForm', true)" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors" style="background-color: #9333ea !important; color: white !important;">
                Novo Conteúdo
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
            <h3 class="text-lg font-semibold mb-4">{{ $isEditing ? 'Editar Conteúdo' : 'Novo Conteúdo' }}</h3>
            
            <form wire:submit.prevent="{{ $isEditing ? 'atualizar' : 'criar' }}">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Título</label>
                        <input type="text" wire:model="titulo" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-purple-500" style="background-color: white !important; color: #111827 !important;">
                        @error('titulo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipo</label>
                        <select wire:model="tipo" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-purple-500" style="background-color: white !important; color: #111827 !important;">
                            <option value="estudo">Estudo</option>
                            <option value="video">Vídeo</option>
                            <option value="artigo">Artigo</option>
                            <option value="outro">Outro</option>
                        </select>
                        @error('tipo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Célula</label>
                    <select wire:model="celula_id" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-purple-500" style="background-color: white !important; color: #111827 !important;">
                        <option value="">Selecione uma célula</option>
                        @foreach($celulas as $celula)
                            <option value="{{ $celula->id }}">{{ $celula->nome }}</option>
                        @endforeach
                    </select>
                    @error('celula_id') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Descrição</label>
                    <textarea wire:model="descricao" rows="3" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Descreva o conteúdo..." style="background-color: white !important; color: #111827 !important;"></textarea>
                    @error('descricao') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Versículo Bíblico</label>
                        <input type="text" wire:model="versiculo_biblico" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Ex: João 3:16" style="background-color: white !important; color: #111827 !important;">
                        @error('versiculo_biblico') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tema do Estudo</label>
                        <input type="text" wire:model="tema_estudo" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="Ex: Salvação" style="background-color: white !important; color: #111827 !important;">
                        @error('tema_estudo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">URL (opcional)</label>
                    <input type="url" wire:model="url" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-purple-500" placeholder="https://exemplo.com" style="background-color: white !important; color: #111827 !important;">
                    @error('url') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end space-x-2 mt-4">
                    <button type="button" wire:click="cancelar" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors" style="background-color: #6b7280 !important; color: white !important;">
                        Cancelar
                    </button>
                    <button type="submit" class="px-4 py-2 bg-purple-600 text-white rounded-lg hover:bg-purple-700 transition-colors" style="background-color: #9333ea !important; color: white !important;">
                        {{ $isEditing ? 'Atualizar' : 'Criar' }}
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Lista de Conteúdos -->
    <div class="space-y-6">
        @forelse($conteudos as $conteudo)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                <div class="px-6 py-4 {{ $conteudo->tipo === 'estudo' ? 'bg-purple-50 border-l-4 border-purple-500' : ($conteudo->tipo === 'video' ? 'bg-blue-50 border-l-4 border-blue-500' : 'bg-gray-50 border-l-4 border-gray-500') }}">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $conteudo->titulo }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $conteudo->autor->name }} • {{ ucfirst($conteudo->tipo) }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <span class="px-2 py-1 text-xs rounded-full {{ $conteudo->tipo === 'estudo' ? 'bg-purple-200 text-purple-800' : ($conteudo->tipo === 'video' ? 'bg-blue-200 text-blue-800' : 'bg-gray-200 text-gray-800') }}">
                                {{ ucfirst($conteudo->tipo) }}
                            </span>
                            @if(auth()->user()->isLider())
                                <button wire:click="editar({{ $conteudo->id }})" class="text-blue-600 hover:text-blue-800">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button wire:click="excluir({{ $conteudo->id }})" wire:confirm="Tem certeza que deseja excluir este conteúdo?" class="text-red-600 hover:text-red-800">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4">
                    @if($conteudo->descricao)
                        <p class="text-gray-700 leading-relaxed mb-4">{{ $conteudo->descricao }}</p>
                    @endif

                    @if($conteudo->versiculo_biblico || $conteudo->tema_estudo)
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                            @if($conteudo->versiculo_biblico)
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <span class="text-sm font-medium text-gray-700">Versículo:</span>
                                    <p class="text-sm text-gray-900 font-semibold">{{ $conteudo->versiculo_biblico }}</p>
                                </div>
                            @endif
                            @if($conteudo->tema_estudo)
                                <div class="bg-gray-50 rounded-lg p-3">
                                    <span class="text-sm font-medium text-gray-700">Tema:</span>
                                    <p class="text-sm text-gray-900 font-semibold">{{ $conteudo->tema_estudo }}</p>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if($conteudo->url)
                        <div class="mb-4">
                            <a href="{{ $conteudo->url }}" target="_blank" class="inline-flex items-center text-blue-600 hover:text-blue-800">
                                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                Acessar Link
                            </a>
                        </div>
                    @endif

                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>{{ $conteudo->data_publicacao->format('d/m/Y H:i') }}</span>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhum conteúdo encontrado</h3>
                <p class="mt-1 text-sm text-gray-500">Não há conteúdos para exibir no momento.</p>
            </div>
        @endforelse
    </div>

    <!-- Paginação -->
    <div class="mt-6">
        {{ $conteudos->links() }}
    </div>
</div>
