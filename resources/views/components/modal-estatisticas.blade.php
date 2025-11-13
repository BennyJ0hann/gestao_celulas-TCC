<div x-data="{ 
        show: false, 
        estatisticas: null,
        closeModal() {
            this.show = false;
            this.estatisticas = null;
            // Remover scroll lock do body
            document.body.style.overflow = '';
        }
     }" 
     @mostrar-estatisticas.window="
         const data = $event.detail;
         estatisticas = (Array.isArray(data) && data.length > 0) ? data[0] : (data || null);
         show = true;
         // Bloquear scroll do body quando modal abrir
         document.body.style.overflow = 'hidden';
         console.log('Estatísticas recebidas:', estatisticas);
     "
     x-show="show"
     x-transition:enter="ease-out duration-300"
     x-transition:enter-start="opacity-0"
     x-transition:enter-end="opacity-100"
     x-transition:leave="ease-in duration-200"
     x-transition:leave-start="opacity-100"
     x-transition:leave-end="opacity-0"
     @keydown.escape.window="closeModal()"
     class="fixed inset-0 z-50 overflow-y-auto"
     style="display: none;"
     x-cloak>
    
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div x-show="show"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
             @click="closeModal()"
             style="display: none;"></div>

        <!-- Modal panel -->
        <div x-show="show"
             x-transition:enter="ease-out duration-300"
             x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave="ease-in duration-200"
             x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
             x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
             class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full relative z-10"
             style="display: none;"
             @click.stop>
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white">Estatísticas do Membro</h3>
                    <button @click="closeModal()" class="text-white hover:text-gray-200 transition-colors">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="bg-white px-6 py-6 max-h-[60vh] overflow-y-auto" x-show="estatisticas">
                <template x-if="estatisticas && estatisticas.membro">
                    <div class="space-y-6">
                        <!-- Informações Básicas -->
                        <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                            <h4 class="font-semibold text-gray-800 mb-4" style="color: #111827 !important;">Informações Básicas</h4>
                            <div class="space-y-2">
                                <p class="text-sm" style="color: #374151 !important;">
                                    <span class="font-medium">Nome:</span> 
                                    <span x-text="estatisticas?.membro?.name || 'N/A'" style="color: #111827 !important;"></span>
                                </p>
                                <p class="text-sm" style="color: #374151 !important;">
                                    <span class="font-medium">Email:</span> 
                                    <span x-text="estatisticas?.membro?.email || 'N/A'" style="color: #111827 !important;"></span>
                                </p>
                            </div>
                        </div>


                        <!-- Estatísticas de Reuniões -->
                        <div class="bg-purple-50 p-5 rounded-xl border border-purple-200">
                            <h4 class="font-semibold text-gray-800 mb-4" style="color: #111827 !important;">Reuniões</h4>
                            <div class="space-y-2">
                                <p class="text-sm" style="color: #374151 !important;">
                                    <span class="font-medium">Total:</span> 
                                    <span x-text="estatisticas?.total_reunioes || 0" class="text-purple-600 font-bold"></span>
                                </p>
                                <p class="text-sm" style="color: #374151 !important;">
                                    <span class="font-medium">Presente:</span> 
                                    <span x-text="estatisticas?.reunioes_presente || 0" class="text-purple-600 font-bold"></span>
                                </p>
                                <p class="text-sm" style="color: #374151 !important;">
                                    <span class="font-medium">Taxa de Presença:</span> 
                                    <span x-text="(estatisticas?.taxa_presenca_reunioes || 0) + '%'" class="text-purple-600 font-bold"></span>
                                </p>
                            </div>
                        </div>

                        <!-- Estatísticas de Presença Semanal -->
                        <div class="bg-blue-50 p-5 rounded-xl border border-blue-200">
                            <h4 class="font-semibold text-gray-800 mb-4" style="color: #111827 !important;">Presença Semanal</h4>
                            <div class="space-y-2">
                                <p class="text-sm" style="color: #374151 !important;">
                                    <span class="font-medium">Total de Registros:</span> 
                                    <span x-text="estatisticas?.total_presencas_semanais || 0" class="text-blue-600 font-bold"></span>
                                </p>
                                <p class="text-sm" style="color: #374151 !important;">
                                    <span class="font-medium">Presente:</span> 
                                    <span x-text="estatisticas?.presencas_semanais || 0" class="text-blue-600 font-bold"></span>
                                </p>
                                <p class="text-sm" style="color: #374151 !important;">
                                    <span class="font-medium">Taxa de Presença:</span> 
                                    <span x-text="(estatisticas?.taxa_presenca_semanal || 0) + '%'" class="text-blue-600 font-bold"></span>
                                </p>
                            </div>
                        </div>

                        <!-- Taxa Geral de Presença -->
                        <div class="bg-orange-50 p-5 rounded-xl border border-orange-200">
                            <h4 class="font-semibold text-gray-800 mb-4" style="color: #111827 !important;">Taxa Geral de Presença</h4>
                            <div class="text-center">
                                <div class="text-4xl font-bold text-orange-600" x-text="(estatisticas?.taxa_presenca || 0) + '%'"></div>
                                <p class="text-sm text-gray-600 mt-2">Média entre Reuniões e Presença Semanal</p>
                            </div>
                        </div>
                    </div>
                </template>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4 flex justify-end">
                <button @click="closeModal()" 
                        class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition-colors font-semibold">
                    Fechar
                </button>
            </div>
        </div>
    </div>
</div>
