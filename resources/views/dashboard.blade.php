<x-layouts.app.sidebar title="Dashboard">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Card de Boas-vindas -->
        <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Bem-vindo</h2>
            </div>
            <div class="space-y-4 text-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <p style="color: #374151 !important;">Sua célula é <span class="font-bold text-gradient" style="color: #111827 !important;">Célula de Cafarnaum</span></p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <p style="color: #374151 !important;">Seu próximo encontro é: <span class="font-bold text-gray-900" style="color: #111827 !important;">23/05/2025</span></p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <p style="color: #374151 !important;">Horário de encontro: <span class="font-bold text-gray-900" style="color: #111827 !important;">20h</span></p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <p style="color: #374151 !important;">Local: <span class="font-bold text-gray-900" style="color: #111827 !important;">Rua Dantas 188 - Bairro Rosas</span></p>
                </div>
            </div>
        </div>

        <!-- Card de Avisos -->
        <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4.828 7l2.586 2.586a2 2 0 002.828 0L12.828 7H4.828z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Avisos Recentes</h2>
            </div>
            <div class="space-y-6">
                <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-5 border-l-4 border-green-500">
                    <h3 class="font-bold text-gray-900 text-lg mb-2" style="color: #111827 !important;">Dia do lanche</h3>
                    <p class="text-gray-700 mb-3" style="color: #374151 !important;">Não esqueçam de levar os lanches que cada um está proposto a levar, para nosso próximo encontro dia 23/05!!!</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500" style="color: #6b7280 !important;">Pedro (líder)</span>
                        <span class="text-xs bg-green-200 text-green-800 px-2 py-1 rounded-full" style="color: #166534 !important; background-color: #dcfce7 !important;">Urgente</span>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-5 border-l-4 border-blue-500">
                    <h3 class="font-bold text-gray-900 text-lg mb-2" style="color: #111827 !important;">Pedido de oração</h3>
                    <p class="text-gray-700 mb-3" style="color: #374151 !important;">Nosso amigo André está pedindo orações porque ele acaba de perder um familiar querido.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500" style="color: #6b7280 !important;">Pedro (líder)</span>
                        <span class="text-xs bg-blue-200 text-blue-800 px-2 py-1 rounded-full" style="color: #1e40af !important; background-color: #dbeafe !important;">Oração</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card de Temas de Estudo -->
        <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-r from-purple-500 to-purple-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Temas de Estudo</h2>
            </div>
            <div class="space-y-4">
                <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl p-6 border border-purple-200">
                    <div class="flex justify-between items-start mb-3">
                        <span class="text-sm font-bold text-purple-800 bg-purple-200 px-3 py-1 rounded-full" style="color: #6b21a8 !important; background-color: #e9d5ff !important;">Palavra ministrada</span>
                        <span class="text-xs text-purple-600 font-semibold" style="color: #7c3aed !important;">12/05/2025</span>
                    </div>
                    <p class="text-sm text-purple-700 mb-3 font-medium" style="color: #7c3aed !important;">Pregador: Tomé</p>
                    <p class="text-gray-700 text-sm leading-relaxed" style="color: #374151 !important;">O texto bíblico meditado foi Rm 6:1-4, Paulo ensina que não devemos continuar pecando para que a graça aumente...</p>
                </div>
            </div>
        </div>

        <!-- Card de Campanhas -->
        <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-8 hover:shadow-xl transition-all duration-300">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-r from-orange-500 to-orange-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <h2 class="text-2xl font-bold text-gradient" style="color: #111827 !important;">Campanhas</h2>
            </div>
            <div class="space-y-6">
                <div class="bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl p-6 border border-orange-200">
                    <h3 class="font-bold text-gray-900 text-lg mb-3" style="color: #111827 !important;">Casacos para doação</h3>
                    <div class="w-full bg-gray-200 rounded-full h-3 mb-3">
                        <div class="bg-gradient-to-r from-orange-500 to-orange-600 h-3 rounded-full transition-all duration-500" style="width: 82%"></div>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <p class="text-sm text-gray-600 font-medium" style="color: #4b5563 !important;">41/50</p>
                        <span class="text-sm font-bold text-orange-600" style="color: #ea580c !important;">82%</span>
                    </div>
                    <button class="w-full px-4 py-2 rounded-lg text-sm font-medium transition-all duration-200 shadow-lg" style="background: linear-gradient(135deg, #f97316 0%, #ea580c 100%) !important; color: white !important; border: none !important;">
                        Participar
                    </button>
                </div>
                <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-6 border border-green-200">
                    <h3 class="font-bold text-gray-900 text-lg mb-3" style="color: #111827 !important;">Fundos para comprar Cajon</h3>
                    <div class="w-full bg-gray-200 rounded-full h-3 mb-3">
                        <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full" style="width: 100%"></div>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <p class="text-sm text-gray-600 font-medium" style="color: #4b5563 !important;">R$ 200,00 / R$ 200,00</p>
                        <span class="text-xs bg-green-200 text-green-800 px-2 py-1 rounded-full font-bold" style="color: #166534 !important; background-color: #dcfce7 !important;">Concluído</span>
                    </div>
                    <button class="w-full px-4 py-2 rounded-lg text-sm font-medium cursor-not-allowed" style="background-color: #d1d5db !important; color: #4b5563 !important; border: none !important;">
                        Concluído
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app.sidebar>
