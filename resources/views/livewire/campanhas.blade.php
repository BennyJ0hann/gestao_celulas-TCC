<div class="space-y-8">
    <!-- Header -->
    <div class="flex justify-between items-center">
        <h1 class="text-3xl font-bold text-gray-900">Campanhas</h1>
        @php
            $isLider = auth()->check() && auth()->user() && auth()->user()->isLider();
        @endphp
        
        @if($isLider)
            <button wire:click="$set('showForm', true)" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors" style="background-color: #ea580c !important; color: white !important;">
                Nova Campanha
            </button>
        @endif
    </div>

    <!-- Flash Messages -->
    @if (session()->has('message'))
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
            {{ session('error') }}
        </div>
    @endif

    @if (session()->has('warning'))
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded mb-4">
            {{ session('warning') }}
        </div>
    @endif

    <!-- Formulário de Criação/Edição -->
    @if($showForm && !$campanha_id && ($isLider || $isEditing))
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4" style="color: #111827 !important;">{{ $isEditing ? 'Editar Campanha' : 'Nova Campanha' }}</h3>
            
            <form wire:submit.prevent="{{ $isEditing ? 'atualizar' : 'criar' }}">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Título</label>
                        <input type="text" wire:model="titulo" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-orange-500" style="background-color: white !important; color: #111827 !important;">
                        @error('titulo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Campanha</label>
                        <select 
                            wire:model="tipo_campanha" 
                            class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-orange-500" 
                            style="background-color: white !important; color: #111827 !important;">
                            <option value="material">Material</option>
                            <option value="financeiro">Financeiro</option>
                            <option value="outra">Outra</option>
                        </select>
                        @error('tipo_campanha') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="mt-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Descrição</label>
                    <textarea wire:model="descricao" rows="3" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-orange-500" placeholder="Descreva a campanha..." style="background-color: white !important; color: #111827 !important;"></textarea>
                    @error('descricao') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            Meta de Arrecadação 
                            <span x-text="$wire.tipo_campanha === 'financeiro' || $wire.tipo_campanha === 'outra' ? '(R$)' : '(Unidades)'"></span>
                        </label>
                        <input 
                            type="number" 
                            step="0.01" 
                            wire:model="meta_arrecadacao" 
                            class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-orange-500" 
                            style="background-color: white !important; color: #111827 !important; -moz-appearance: textfield;">
                        <style>
                            /* Estilizar setas do input number para serem visíveis */
                            input[type="number"]::-webkit-inner-spin-button,
                            input[type="number"]::-webkit-outer-spin-button {
                                -webkit-appearance: inner-spin-button;
                                opacity: 0.7;
                                height: 20px;
                                width: 20px;
                                cursor: pointer;
                            }
                            input[type="number"]::-webkit-inner-spin-button:hover,
                            input[type="number"]::-webkit-outer-spin-button:hover {
                                opacity: 1;
                            }
                            /* Para Firefox */
                            input[type="number"] {
                                -moz-appearance: textfield;
                            }
                        </style>
                        @error('meta_arrecadacao') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Data de Término</label>
                        <input type="date" wire:model="data_fim" class="w-full bg-white border border-gray-300 rounded-lg px-3 py-2 text-gray-900 focus:outline-none focus:ring-2 focus:ring-orange-500" style="background-color: white !important; color: #111827 !important;">
                        @error('data_fim') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="flex justify-end space-x-2 mt-4">
                    <button type="button" wire:click="cancelar" class="px-4 py-2 bg-gray-500 text-white rounded-lg hover:bg-gray-600 transition-colors" style="background-color: #6b7280 !important; color: white !important;">
                        Cancelar
                    </button>
                    <button type="submit" class="px-4 py-2 bg-orange-600 text-white rounded-lg hover:bg-orange-700 transition-colors" style="background-color: #ea580c !important; color: white !important;">
                        {{ $isEditing ? 'Atualizar' : 'Criar' }}
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Formulário de Participação -->
    @if($showForm && $campanha_id && !$isEditing)
        @php
            $campanhaAtual = \App\Models\Campanha::find($campanha_id);
        @endphp
        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4" style="color: #111827 !important;">Participar da Campanha</h3>
            
            <form wire:submit.prevent="salvarParticipacao">
                @php
                    $tipoCampanha = $campanhaAtual ? $campanhaAtual->tipo_campanha : '';
                    $isFinanceiro = ($tipoCampanha === 'financeiro' || $tipoCampanha === 'financeira');
                @endphp
                @if($campanhaAtual && $isFinanceiro)
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: #374151 !important;">Valor Doado (R$)</label>
                        <input 
                            type="number" 
                            step="0.01" 
                            wire:model.live="participacao_valor" 
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                            style="color: #111827 !important; background-color: white !important; -moz-appearance: textfield;"
                            required>
                        <style>
                            /* Estilizar setas do input number para serem visíveis */
                            input[type="number"]::-webkit-inner-spin-button,
                            input[type="number"]::-webkit-outer-spin-button {
                                -webkit-appearance: inner-spin-button;
                                opacity: 0.7;
                                height: 20px;
                                width: 20px;
                                cursor: pointer;
                            }
                            input[type="number"]::-webkit-inner-spin-button:hover,
                            input[type="number"]::-webkit-outer-spin-button:hover {
                                opacity: 1;
                            }
                        </style>
                        @error('participacao_valor') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                @elseif($campanhaAtual && !$isFinanceiro && $tipoCampanha !== 'outra')
                    <div>
                        <label class="block text-sm font-medium mb-2" style="color: #374151 !important;">Quantidade (Unidades)</label>
                        <input 
                            type="number" 
                            wire:model.live="participacao_quantidade" 
                            class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                            style="color: #111827 !important; background-color: white !important; -moz-appearance: textfield;"
                            min="1"
                            required>
                        <style>
                            /* Estilizar setas do input number para serem visíveis */
                            input[type="number"]::-webkit-inner-spin-button,
                            input[type="number"]::-webkit-outer-spin-button {
                                -webkit-appearance: inner-spin-button;
                                opacity: 0.7;
                                height: 20px;
                                width: 20px;
                                cursor: pointer;
                            }
                            input[type="number"]::-webkit-inner-spin-button:hover,
                            input[type="number"]::-webkit-outer-spin-button:hover {
                                opacity: 1;
                            }
                        </style>
                        @error('participacao_quantidade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                    </div>
                @else
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: #374151 !important;">Valor Doado (R$)</label>
                            <input 
                                type="number" 
                                step="0.01" 
                                wire:model.live="participacao_valor" 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                                style="color: #111827 !important; background-color: white !important; -moz-appearance: textfield;">
                            @error('participacao_valor') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2" style="color: #374151 !important;">Quantidade</label>
                            <input 
                                type="number" 
                                wire:model.live="participacao_quantidade" 
                                class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500"
                                style="color: #111827 !important; background-color: white !important; -moz-appearance: textfield;">
                            @error('participacao_quantidade') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                        </div>
                    </div>
                    <style>
                        /* Estilizar setas do input number para serem visíveis */
                        input[type="number"]::-webkit-inner-spin-button,
                        input[type="number"]::-webkit-outer-spin-button {
                            -webkit-appearance: inner-spin-button;
                            opacity: 0.7;
                            height: 20px;
                            width: 20px;
                            cursor: pointer;
                        }
                        input[type="number"]::-webkit-inner-spin-button:hover,
                        input[type="number"]::-webkit-outer-spin-button:hover {
                            opacity: 1;
                        }
                    </style>
                @endif

                <div class="mt-4">
                    <label class="block text-sm font-medium mb-2" style="color: #374151 !important;">Observações</label>
                    <textarea 
                        wire:model.live="participacao_observacoes" 
                        rows="3" 
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-orange-500" 
                        placeholder="Observações sobre sua participação..."
                        style="color: #111827 !important; background-color: white !important;"></textarea>
                    @error('participacao_observacoes') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end space-x-2 mt-4">
                    <button 
                        type="button" 
                        wire:click="cancelar" 
                        class="px-4 py-2 rounded-lg hover:opacity-90 transition-all font-semibold"
                        style="background-color: #6b7280 !important; color: white !important; border: none !important;">
                        Cancelar
                    </button>
                    <button 
                        type="submit" 
                        wire:loading.attr="disabled"
                        wire:target="salvarParticipacao"
                        class="px-4 py-2 rounded-lg hover:opacity-90 transition-all font-semibold disabled:opacity-50 disabled:cursor-not-allowed"
                        style="background-color: #ea580c !important; color: white !important; border: none !important;">
                        <span wire:loading.remove wire:target="salvarParticipacao">Participar</span>
                        <span wire:loading wire:target="salvarParticipacao">Salvando...</span>
                    </button>
                </div>
            </form>
        </div>
    @endif

    <!-- Participações Pendentes (apenas para líderes) -->
    @if(auth()->user()->isLider() && $participacoesPendentes->count() > 0)
        <div class="bg-white rounded-lg shadow-md overflow-hidden mb-8">
            <div class="px-6 py-4 bg-gradient-to-r from-yellow-50 to-yellow-100 border-b border-yellow-200">
                <h3 class="text-lg font-semibold text-gray-900">Doações Pendentes de Aprovação ({{ $participacoesPendentes->count() }})</h3>
            </div>
            <div class="p-6 space-y-4">
                @foreach($participacoesPendentes as $participacao)
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200" wire:key="participacao-{{ $participacao->id }}">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">{{ $participacao->usuario->name }}</h4>
                                <p class="text-sm text-gray-600 mt-1">Campanha: <strong>{{ $participacao->campanha->titulo }}</strong></p>
                                @if($participacao->valor_doado)
                                    <p class="text-sm text-gray-700 mt-2">Valor: <strong>R$ {{ number_format($participacao->valor_doado, 2, ',', '.') }}</strong></p>
                                @endif
                                @if($participacao->quantidade)
                                    <p class="text-sm text-gray-700">Quantidade: <strong>{{ $participacao->quantidade }}</strong></p>
                                @endif
                                @if($participacao->observacoes)
                                    <p class="text-sm text-gray-700 mt-2 italic">"{{ $participacao->observacoes }}"</p>
                                @endif
                                <p class="text-xs text-gray-500 mt-2">{{ $participacao->data_participacao->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="flex space-x-2 ml-4">
                                <button 
                                    wire:click="aprovarDoacao({{ $participacao->usuario_id }}, {{ $participacao->campanha_id }})" 
                                    wire:key="aprovar-{{ $participacao->usuario_id }}-{{ $participacao->campanha_id }}"
                                    class="px-4 py-2 rounded-lg hover:opacity-90 transition-all text-sm font-semibold"
                                    style="background-color: #16a34a !important; color: white !important; border: none !important;">
                                    Aprovar
                                </button>
                                <button 
                                    wire:click="rejeitarDoacao({{ $participacao->usuario_id }}, {{ $participacao->campanha_id }})" 
                                    wire:key="rejeitar-{{ $participacao->usuario_id }}-{{ $participacao->campanha_id }}"
                                    class="px-4 py-2 rounded-lg hover:opacity-90 transition-all text-sm font-semibold"
                                    style="background-color: #dc2626 !important; color: white !important; border: none !important;">
                                    Rejeitar
                                </button>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Lista de Campanhas -->
    <div class="space-y-6">
        @forelse($campanhas as $campanha)
            <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                <div class="px-6 py-4 bg-gradient-to-r from-orange-50 to-orange-100">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-900">{{ $campanha->titulo }}</h3>
                            @php
                                $tipoCampanhaDisplay = $campanha->tipo_campanha;
                                if ($tipoCampanhaDisplay === 'financeira') {
                                    $tipoCampanhaDisplay = 'Financeiro';
                                } elseif ($tipoCampanhaDisplay === 'doacao') {
                                    $tipoCampanhaDisplay = 'Material';
                                } else {
                                    $tipoCampanhaDisplay = ucfirst($tipoCampanhaDisplay);
                                }
                            @endphp
                            <p class="text-sm text-gray-600 mt-1">{{ $campanha->criador->name }} • {{ $tipoCampanhaDisplay }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            @php
                                $statusAtual = $campanha->status_atual;
                            @endphp
                            <span class="px-2 py-1 text-xs rounded-full {{ $statusAtual === 'ativa' ? 'bg-green-200 text-green-800' : 'bg-gray-200 text-gray-800' }}">
                                {{ ucfirst($statusAtual) }}
                            </span>
                            @if(auth()->user()->isLider() && $campanha->criador_id === auth()->id())
                                <button wire:click="editar({{ $campanha->id }})" class="text-blue-600 hover:text-blue-800">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                </button>
                                <button wire:click="excluir({{ $campanha->id }})" wire:confirm="Tem certeza que deseja excluir esta campanha?" class="text-red-600 hover:text-red-800">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
                <div class="px-6 py-4">
                    @if($campanha->descricao)
                        <p class="text-gray-700 leading-relaxed mb-4">{{ $campanha->descricao }}</p>
                    @endif

                    @if($campanha->meta_arrecadacao)
                        <div class="mb-4">
                            <div class="flex justify-between items-center mb-2">
                                <span class="text-sm font-medium text-gray-700">Progresso</span>
                                <span class="text-sm font-bold text-orange-600">{{ number_format($this->calcularProgresso($campanha), 1) }}%</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-gradient-to-r from-orange-500 to-orange-600 h-3 rounded-full transition-all duration-500" style="width: {{ $this->calcularProgresso($campanha) }}%"></div>
                            </div>
                            <div class="flex justify-between items-center mt-2 text-sm text-gray-600">
                                @php
                                    $tipoCampanha = $campanha->tipo_campanha;
                                    $isFinanceiro = ($tipoCampanha === 'financeiro' || $tipoCampanha === 'financeira');
                                @endphp
                                @if($isFinanceiro)
                                    <span>R$ {{ number_format($campanha->participacoes()->where('status', 'aprovada')->sum('valor_doado') ?? 0, 2, ',', '.') }}</span>
                                    <span>Meta: R$ {{ number_format($campanha->meta_arrecadacao, 2, ',', '.') }}</span>
                                @else
                                    <span>{{ number_format($campanha->participacoes()->where('status', 'aprovada')->sum('quantidade') ?? 0, 0, ',', '.') }} unidades</span>
                                    <span>Meta: {{ number_format($campanha->meta_arrecadacao, 0, ',', '.') }} unidades</span>
                                @endif
                            </div>
                        </div>
                    @endif

                    <div class="flex justify-between items-center text-sm text-gray-500">
                        <span>Termina em: {{ $campanha->data_fim->format('d/m/Y') }}</span>
                        @if(auth()->user()->isMembro() && $campanha->isAtiva())
                            <button 
                                wire:click="participar({{ $campanha->id }})" 
                                class="px-4 py-2 rounded-lg hover:opacity-90 transition-all text-sm font-semibold"
                                style="background-color: #ea580c !important; color: white !important; border: none !important;">
                                Participar
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-12">
                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                <h3 class="mt-2 text-sm font-medium text-gray-900">Nenhuma campanha encontrada</h3>
                <p class="mt-1 text-sm text-gray-500">Não há campanhas para exibir no momento.</p>
            </div>
        @endforelse
    </div>

    <!-- Paginação -->
    <div class="mt-6">
        {{ $campanhas->links() }}
    </div>
</div>
