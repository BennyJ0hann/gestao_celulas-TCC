<div x-data="{ show: false, estatisticas: null }" 
     @mostrar-estatisticas.window="estatisticas = $event.detail; show = true"
     x-show="show" 
     class="fixed inset-0 z-50 overflow-y-auto" 
     style="display: none;">
    
    <div class="flex items-center justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
        <!-- Background overlay -->
        <div x-show="show" 
             class="fixed inset-0 bg-gray-500 bg-opacity-75"
             @click="show = false"></div>

        <!-- Modal panel -->
        <div x-show="show"
             class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-xl sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
            
            <!-- Header -->
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-white">Estatísticas do Membro</h3>
                    <button @click="show = false" class="text-white hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Content -->
            <div class="bg-white px-6 py-6" x-show="estatisticas">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Informações Básicas -->
                    <div class="bg-gray-50 p-4 rounded-xl">
                        <h4 class="font-semibold text-gray-800 mb-3">Informações Básicas</h4>
                        <div class="space-y-2">
                            <p><span class="font-medium">Nome:</span> <span x-text="estatisticas?.membro?.name"></span></p>
                            <p><span class="font-medium">Email:</span> <span x-text="estatisticas?.membro?.email"></span></p>
                        </div>
                    </div>

                    <!-- Estatísticas de Células -->
                    <div class="bg-green-50 p-4 rounded-xl">
                        <h4 class="font-semibold text-gray-800 mb-3">Células</h4>
                        <div class="space-y-2">
                            <p><span class="font-medium">Total:</span> <span x-text="estatisticas?.total_celulas" class="text-green-600 font-bold"></span></p>
                            <p><span class="font-medium">Ativas:</span> <span x-text="estatisticas?.celulas_ativas" class="text-green-600 font-bold"></span></p>
                        </div>
                    </div>

                    <!-- Estatísticas de Reuniões -->
                    <div class="bg-purple-50 p-4 rounded-xl">
                        <h4 class="font-semibold text-gray-800 mb-3">Reuniões</h4>
                        <div class="space-y-2">
                            <p><span class="font-medium">Total:</span> <span x-text="estatisticas?.total_reunioes" class="text-purple-600 font-bold"></span></p>
                            <p><span class="font-medium">Presente:</span> <span x-text="estatisticas?.reunioes_presente" class="text-purple-600 font-bold"></span></p>
                        </div>
                    </div>

                    <!-- Taxa de Presença -->
                    <div class="bg-orange-50 p-4 rounded-xl">
                        <h4 class="font-semibold text-gray-800 mb-3">Presença</h4>
                        <div class="text-center">
                            <div class="text-3xl font-bold text-orange-600" x-text="estatisticas?.taxa_presenca + '%'"></div>
                            <p class="text-sm text-gray-600">Taxa de Presença</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Footer -->
            <div class="bg-gray-50 px-6 py-4 flex justify-end">
                <button @click="show = false" 
                        class="bg-gray-500 text-white px-6 py-2 rounded-lg hover:bg-gray-600 transition-colors">
                    Fechar
                </button>
            </div>
        </div>
    </div>
</div>
