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
                <h2 class="text-2xl font-bold text-gradient">Bem-vindo</h2>
            </div>
            <div class="space-y-4 text-gray-700">
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <p>Sua célula é <span class="font-bold text-gradient">Célula de Cafarnaum</span></p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <p>Seu próximo encontro é: <span class="font-bold text-gray-900">23/05/2025</span></p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <p>Horário de encontro: <span class="font-bold text-gray-900">20h</span></p>
                </div>
                <div class="flex items-center space-x-3">
                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                    <p>Local: <span class="font-bold text-gray-900">Rua Dantas 188 - Bairro Rosas</span></p>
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
                <h2 class="text-2xl font-bold text-gradient">Avisos Recentes</h2>
            </div>
            <div class="space-y-6">
                <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-5 border-l-4 border-green-500">
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Dia do lanche</h3>
                    <p class="text-gray-700 mb-3">Não esqueçam de levar os lanches que cada um está proposto a levar, para nosso próximo encontro dia 23/05!!!</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Pedro (líder)</span>
                        <span class="text-xs bg-green-200 text-green-800 px-2 py-1 rounded-full">Urgente</span>
                    </div>
                </div>
                <div class="bg-gradient-to-r from-blue-50 to-blue-100 rounded-xl p-5 border-l-4 border-blue-500">
                    <h3 class="font-bold text-gray-900 text-lg mb-2">Pedido de oração</h3>
                    <p class="text-gray-700 mb-3">Nosso amigo André está pedindo orações porque ele acaba de perder um familiar querido.</p>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-500">Pedro (líder)</span>
                        <span class="text-xs bg-blue-200 text-blue-800 px-2 py-1 rounded-full">Oração</span>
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
                <h2 class="text-2xl font-bold text-gradient">Temas de Estudo</h2>
            </div>
            <div class="space-y-4">
                <div class="bg-gradient-to-r from-purple-50 to-purple-100 rounded-xl p-6 border border-purple-200">
                    <div class="flex justify-between items-start mb-3">
                        <span class="text-sm font-bold text-purple-800 bg-purple-200 px-3 py-1 rounded-full">Palavra ministrada</span>
                        <span class="text-xs text-purple-600 font-semibold">12/05/2025</span>
                    </div>
                    <p class="text-sm text-purple-700 mb-3 font-medium">Pregador: Tomé</p>
                    <p class="text-gray-700 text-sm leading-relaxed">O texto bíblico meditado foi Rm 6:1-4, Paulo ensina que não devemos continuar pecando para que a graça aumente...</p>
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
                <h2 class="text-2xl font-bold text-gradient">Campanhas</h2>
            </div>
            <div class="space-y-6">
                <div class="bg-gradient-to-r from-orange-50 to-orange-100 rounded-xl p-6 border border-orange-200">
                    <h3 class="font-bold text-gray-900 text-lg mb-3">Casacos para doação</h3>
                    <div class="w-full bg-gray-200 rounded-full h-3 mb-3">
                        <div class="bg-gradient-to-r from-orange-500 to-orange-600 h-3 rounded-full transition-all duration-500" style="width: 82%"></div>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <p class="text-sm text-gray-600 font-medium">41/50</p>
                        <span class="text-sm font-bold text-orange-600">82%</span>
                    </div>
                    <button class="w-full bg-gradient-to-r from-orange-500 to-orange-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:from-orange-600 hover:to-orange-700 transition-all duration-200 shadow-lg">
                        Participar
                    </button>
                </div>
                <div class="bg-gradient-to-r from-green-50 to-green-100 rounded-xl p-6 border border-green-200">
                    <h3 class="font-bold text-gray-900 text-lg mb-3">Fundos para comprar Cajon</h3>
                    <div class="w-full bg-gray-200 rounded-full h-3 mb-3">
                        <div class="bg-gradient-to-r from-green-500 to-green-600 h-3 rounded-full" style="width: 100%"></div>
                    </div>
                    <div class="flex justify-between items-center mb-4">
                        <p class="text-sm text-gray-600 font-medium">R$ 200,00 / R$ 200,00</p>
                        <span class="text-xs bg-green-200 text-green-800 px-2 py-1 rounded-full font-bold">Concluído</span>
                    </div>
                    <button class="w-full bg-gray-300 text-gray-600 px-4 py-2 rounded-lg text-sm font-medium cursor-not-allowed">
                        Concluído
                    </button>
                </div>
            </div>
        </div>
    </div>
</x-layouts.app.sidebar>
