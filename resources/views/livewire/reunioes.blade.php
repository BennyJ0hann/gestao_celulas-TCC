<div>
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 mb-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Calendário</h3>
        </div>
        <div id="calendar"></div>
    </div>
    <!-- Filtros -->
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 mb-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Filtros</h3>
        </div>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Filtrar por Célula</label>
                <select wire:model="filtroCelulaId" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                    <option value="">Todas as Células</option>
                    @foreach($celulas as $celula)
                        <option value="{{ $celula->id }}">{{ $celula->nome }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Data Início</label>
                <input type="date" wire:model="filtroDataInicio" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Data Fim</label>
                <input type="date" wire:model="filtroDataFim" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
            </div>
        </div>
    </div>

    <!-- Formulário de Nova Reunião (apenas para líderes) -->
    @if(auth()->user()->isLider())
    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 mb-8 hover:shadow-xl transition-all duration-300">
        <div class="flex items-center mb-6">
            <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                </svg>
            </div>
            <h3 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">{{ $isEditing ? 'Editar Reunião' : 'Nova Reunião' }}</h3>
        </div>
        <form wire:submit.prevent="{{ $isEditing ? 'atualizar' : 'salvar' }}" class="space-y-6">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Célula</label>
                    <select wire:model="celula_id" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                        <option value="">Selecione a Célula</option>
                        @foreach($celulas as $celula)
                            <option value="{{ $celula->id }}">{{ $celula->nome }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Data da Reunião</label>
                    <input type="date" wire:model="data_reuniao" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
                </div>
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Tema</label>
                <input type="text" wire:model="tema" placeholder="Tema da reunião" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;">
            </div>
            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-3" style="color: #374151 !important;">Anotações</label>
                <textarea wire:model="anotacoes" placeholder="Anotações da reunião" rows="4" class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent transition-all duration-200" style="color: #111827 !important; background-color: white !important;"></textarea>
            </div>
            <div class="flex justify-end">
                <button type="submit" class="px-8 py-3 rounded-xl focus:outline-none focus:ring-2 focus:ring-green-500 focus:ring-offset-2 transition-all duration-200 shadow-lg font-semibold" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important; color: white !important; border: none !important;">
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
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Anotações</th>
                        <th class="px-8 py-4 text-left text-xs font-bold text-gray-600 uppercase tracking-wider" style="color: #1f2937 !important;">Ações</th>
                    </tr>
                </thead>
                <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($reunioes as $reuniao)
                        <tr class="hover:bg-gradient-to-r hover:from-gray-50 hover:to-gray-100 transition-all duration-200">
                            <td class="px-8 py-6 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="w-3 h-3 bg-green-500 rounded-full mr-3"></div>
                                    <span class="text-sm font-semibold text-gray-900" style="color: #111827 !important;">{{ $reuniao->celula->nome ?? '---' }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <span class="text-sm font-medium text-gray-700 bg-gray-100 px-3 py-1 rounded-full" style="color: #1f2937 !important; background-color: #e5e7eb !important;">
                                    {{ \Carbon\Carbon::parse($reuniao->data_reuniao)->format('d/m/Y') }}
                                </span>
                            </td>
                            <td class="px-8 py-6 whitespace-nowrap">
                                <span class="text-sm font-semibold text-gray-900" style="color: #111827 !important;">{{ $reuniao->tema }}</span>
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
                                    <button wire:click="presencas({{ $reuniao->id }})" class="px-3 py-1 rounded-lg transition-all duration-200" style="color: #1d4ed8 !important; background-color: #dbeafe !important; border: 1px solid #93c5fd;">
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
                        <h3 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Registrar Presenças</h3>
                    </div>
                    <form wire:submit.prevent="salvarPresencas">
                        <div class="space-y-4 max-h-96 overflow-y-auto">
                            @foreach($presencas as $usuarioId => $checked)
                                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-xl hover:bg-gray-50 transition-all duration-200">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-green-600 rounded-full flex items-center justify-center">
                                            <span class="text-white font-bold text-sm">{{ substr($usuarios[$usuarioId] ?? ('#'.$usuarioId), 0, 1) }}</span>
                                        </div>
                                        <span class="text-sm font-semibold text-gray-900" style="color: #111827 !important;">
                                            {{ $usuarios[$usuarioId] ?? ('#'.$usuarioId) }}
                                        </span>
                                    </div>
                                    <input type="checkbox" wire:model="presencas.{{ $usuarioId }}" class="h-5 w-5 text-green-600 focus:ring-green-500 border-gray-300 rounded">
                                </div>
                            @endforeach
                        </div>
                        <div class="flex justify-end space-x-4 mt-8">
                            <button type="button" wire:click="$set('showAttendance', false)" class="px-6 py-3 text-sm font-semibold rounded-xl transition-all duration-200" style="color: #374151 !important; background-color: #f3f4f6 !important; border: 1px solid #d1d5db;">
                                Cancelar
                            </button>
                            <button type="submit" class="px-6 py-3 text-sm font-semibold rounded-xl transition-all duration-200 shadow-lg" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%) !important; color: white !important; border: none !important;">
                                Salvar Presenças
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>

@push('scripts')
<link href="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.css" rel="stylesheet" />
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const calendarEl = document.getElementById('calendar');
    if (!calendarEl) return;
    const calendar = new FullCalendar.Calendar(calendarEl, {
        initialView: 'dayGridMonth',
        height: 'auto',
        headerToolbar: {
            left: 'prev,next today',
            center: 'title',
            right: 'dayGridMonth,timeGridWeek,timeGridDay,listWeek'
        },
        events: async function(fetchInfo, successCallback, failureCallback) {
            try {
                const res = await fetch('/api/reunioes/events/all', { credentials: 'same-origin' });
                const json = await res.json();
                successCallback(json.data || []);
            } catch (e) {
                failureCallback(e);
            }
        },
        eventClick: function(info) {
            // Open edit/presence modal via Livewire by emitting method with id
            if (window.Livewire) {
                const id = info.event.id;
                window.Livewire.find(document.querySelector('[wire\\:id]')?.getAttribute('wire:id'))?.call('editar', id);
            }
        }
    });
    calendar.render();
});
</script>
@endpush
