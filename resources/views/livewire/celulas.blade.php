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

    @if (session()->has('warning'))
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded-lg mb-6">
            {{ session('warning') }}
        </div>
    @endif

    <!-- Formulário de Nova Célula (apenas para líderes) -->
    @if(auth()->user()->isLider())
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 mb-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <i class="fas fa-users text-white" style="font-size: 1.25rem;"></i>
            </div>
            <h3 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">{{ $isEditing ? 'Editar Célula' : 'Nova Célula' }}</h3>
        </div>
        <form wire:submit.prevent="{{ $isEditing ? 'atualizar' : 'salvar' }}" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Nome da Célula</label>
                    <input type="text" wire:model="nome" placeholder="Nome da célula" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Dia da Semana</label>
                    <select wire:model="dia_semana" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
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
                    <input type="time" wire:model="horario" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Status</label>
                    <select wire:model="status" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                        <option value="">Selecione o status</option>
                        <option value="ativa">Ativa</option>
                        <option value="inativa">Inativa</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Localização</label>
                <input type="text" wire:model="localizacao" placeholder="Endereço da célula" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Descrição</label>
                <textarea wire:model="descricao" placeholder="Descrição da célula" rows="3" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;"></textarea>
            </div>
            <div class="flex justify-end space-x-4">
                @if($isEditing)
                    <button type="button" wire:click="cancelar" class="px-8 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-gray-500 focus:ring-offset-2 transition-all duration-200 shadow-lg font-semibold" style="background-color: #6b7280 !important; color: white !important; border: none !important;">
                        Cancelar
                    </button>
                @endif
                <button type="submit" class="px-8 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-all duration-200 shadow-lg font-semibold" style="background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%) !important; color: white !important; border: none !important;">
                    {{ $isEditing ? 'Atualizar' : 'Salvar' }}
                </button>
            </div>
        </form>
    </div>
    @endif

    <!-- Solicitações Pendentes (apenas para líderes) -->
    @if(auth()->user()->isLider() && $solicitacoesPendentes->count() > 0)
        <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 overflow-hidden mb-8">
            <div class="px-8 py-6 border-b border-gray-200/50 bg-gradient-to-r from-yellow-50 to-yellow-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-r from-yellow-500 to-yellow-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                            <i class="fas fa-clock text-white" style="font-size: 1.25rem;"></i>
                        </div>
                        <h3 class="text-2xl font-bold" style="color: #111827 !important;">Solicitações Pendentes ({{ $solicitacoesPendentes->count() }})</h3>
                    </div>
                </div>
            </div>
            <div class="p-6 space-y-4">
                @foreach($solicitacoesPendentes as $solicitacao)
                    <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h4 class="font-semibold text-gray-900">{{ $solicitacao->usuario->name }}</h4>
                                <p class="text-sm text-gray-600 mt-1">Solicitou entrada em: <strong>{{ $solicitacao->celula->nome }}</strong></p>
                                @if($solicitacao->mensagem)
                                    <p class="text-sm text-gray-700 mt-2 italic">"{{ $solicitacao->mensagem }}"</p>
                                @endif
                                <p class="text-xs text-gray-500 mt-2">{{ $solicitacao->data_solicitacao->format('d/m/Y H:i') }}</p>
                            </div>
                            <div class="flex space-x-2 ml-4">
                                <button 
                                    wire:click="aprovarSolicitacao({{ $solicitacao->id }})" 
                                    class="px-4 py-2 rounded-lg hover:opacity-90 transition-all text-sm font-semibold"
                                    style="background-color: #16a34a !important; color: white !important; border: none !important;">
                                    Aprovar
                                </button>
                                <button 
                                    wire:click="rejeitarSolicitacao({{ $solicitacao->id }})" 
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

    <!-- Lista de Células -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300">
        <div class="px-8 py-6 border-b border-gray-200/50 bg-gradient-to-r from-gray-50 to-gray-100">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                    <i class="fas fa-users text-white" style="font-size: 1.25rem;"></i>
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
                                    <div class="w-3 h-3 bg-blue-600 rounded-full mr-3"></div>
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
                                <div class="flex space-x-2">
                                    <button 
                                        type="button"
                                        wire:click="abrirPresenca({{ $celula->id }})" 
                                        class="px-3 py-1 rounded-lg transition-all duration-200 text-xs font-semibold hover:opacity-90" 
                                        style="color: #1d4ed8 !important; background-color: #dbeafe !important; border: 1px solid #93c5fd !important;">
                                        📋 Presença
                                    </button>
                                    <button wire:click="editar({{ $celula->id }})" class="px-3 py-1 rounded-lg transition-all duration-200 text-xs font-semibold" style="color: #d97706 !important; background-color: #fef3c7 !important; border: 1px solid #fcd34d;">
                                        Editar
                                    </button>
                                    <button wire:click="deletar({{ $celula->id }})" class="px-3 py-1 rounded-lg transition-all duration-200 text-xs font-semibold" style="color: #dc2626 !important; background-color: #fee2e2 !important; border: 1px solid #fca5a5;">
                                        Excluir
                                    </button>
                                </div>
                                @else
                                    @if(!$minhaCelula && $celula->status === 'ativa')
                                        <button 
                                            wire:click="$set('showSolicitacaoModal', {{ $celula->id }})"
                                            class="px-4 py-2 rounded-lg hover:opacity-90 transition-all text-sm font-semibold"
                                            style="background-color: #2563eb !important; color: white !important; border: none !important;">
                                            Solicitar Entrada
                                        </button>
                                    @elseif($minhaCelula && $minhaCelula->id === $celula->id)
                                        <span class="text-sm text-blue-600 font-semibold">Minha Célula</span>
                                    @else
                                        <span class="text-sm text-gray-500">Apenas visualização</span>
                                    @endif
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

    <!-- Modal de Solicitação de Entrada -->
    @if($showSolicitacaoModal ?? false)
        <div class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50" wire:click="$set('showSolicitacaoModal', false)">
            <div class="bg-white rounded-lg p-6 max-w-md w-full mx-4 shadow-xl" wire:click.stop>
                <h3 class="text-lg font-semibold mb-4" style="color: #111827 !important;">Solicitar Entrada na Célula</h3>
                <div class="mb-4">
                    <label class="block text-sm font-medium mb-2" style="color: #374151 !important;">Mensagem (opcional)</label>
                    <textarea 
                        wire:model="mensagem_solicitacao" 
                        rows="3" 
                        class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all"
                        style="color: #111827 !important; background-color: white !important;"
                        placeholder="Deixe uma mensagem para o líder..."></textarea>
                </div>
                <div class="flex justify-end space-x-2">
                    <button 
                        wire:click="$set('showSolicitacaoModal', false)" 
                        class="px-4 py-2 rounded-lg hover:opacity-90 transition-all font-semibold"
                        style="background-color: #6b7280 !important; color: white !important; border: none !important;">
                        Cancelar
                    </button>
                    <button 
                        wire:click="solicitarEntrada({{ $showSolicitacaoModal }})" 
                        class="px-4 py-2 rounded-lg hover:opacity-90 transition-all font-semibold"
                        style="background-color: #2563eb !important; color: white !important; border: none !important;">
                        Enviar Solicitação
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Modal de Presença Semanal -->
    @if($mostrarModalPresencaSemanal)
    <div class="fixed inset-0 z-50 overflow-y-auto" style="display: block;">
        <div class="flex items-center justify-center min-h-screen px-4 pt-4 pb-20 text-center sm:block sm:p-0">
            <!-- Overlay -->
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" wire:click="fecharModalPresencaSemanal"></div>

            <!-- Modal -->
            <div class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full relative z-10" wire:click.stop>
                <!-- Header -->
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="w-12 h-12 bg-white/20 rounded-xl flex items-center justify-center shadow-lg mr-4">
                                <i class="fas fa-check-circle text-white" style="font-size: 1.25rem;"></i>
                            </div>
                            <h3 class="text-xl font-bold text-white">Registrar Presença Semanal</h3>
                        </div>
                        <button wire:click="fecharModalPresencaSemanal" class="text-white hover:text-gray-200 transition-colors">
                            <i class="fas fa-times" style="font-size: 1.25rem;"></i>
                        </button>
                    </div>
                </div>

                <!-- Content -->
                <form wire:submit.prevent="salvarPresencasSemanais">
                    <div class="px-6 py-4">
                        <!-- Seleção de Data -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold mb-2" style="color: #374151 !important;">Data da Presença</label>
                            <input 
                                type="date" 
                                wire:model.live="dataPresenca"
                                wire:change="atualizarPresencasPorData"
                                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 transition-all" 
                                style="color: #111827 !important; background-color: white !important;"
                            >
                        </div>

                        <!-- Lista de Membros -->
                        <div class="mb-6">
                            <label class="block text-sm font-semibold mb-4" style="color: #374151 !important;">Membros da Célula</label>
                            <div class="max-h-96 overflow-y-auto">
                                @if(!empty($listaPresencasSemanais))
                                    <div class="space-y-3">
                                        @foreach($listaPresencasSemanais as $usuarioId => $presente)
                                            <div class="flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-all">
                                                <div class="flex items-center space-x-3 flex-1">
                                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-500 to-blue-600 rounded-full flex items-center justify-center flex-shrink-0">
                                                        <span class="text-white font-bold text-sm">
                                                            {{ strtoupper(substr($nomesMembrosPresenca[$usuarioId] ?? '?', 0, 1)) }}
                                                        </span>
                                                    </div>
                                                    <span class="text-sm font-semibold" style="color: #111827 !important;">
                                                        {{ $nomesMembrosPresenca[$usuarioId] ?? 'Usuário #' . $usuarioId }}
                                                    </span>
                                                </div>
                                                <label class="flex items-center cursor-pointer">
                                                    <input 
                                                        type="checkbox" 
                                                        wire:model.live="listaPresencasSemanais.{{ $usuarioId }}" 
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
                                        <p class="text-gray-500">Nenhum membro encontrado para esta célula.</p>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 flex justify-end space-x-3">
                        <button 
                            type="button" 
                            wire:click="fecharModalPresencaSemanal" 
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
