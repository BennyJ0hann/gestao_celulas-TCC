@props(['membro'])

<div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 p-6 hover:shadow-xl transition-all duration-300">
    <div class="flex items-center mb-4">
        <div class="w-12 h-12 bg-gradient-to-r from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg mr-4">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
        </div>
        <h3 class="text-xl font-bold text-gradient">Estatísticas do Membro</h3>
    </div>
    
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total de Células -->
        <div class="bg-gradient-to-r from-green-50 to-green-100 p-4 rounded-xl">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-green-500 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Células</p>
                    <p class="text-2xl font-bold text-green-600">{{ $membro->celulas->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Células Ativas -->
        <div class="bg-gradient-to-r from-blue-50 to-blue-100 p-4 rounded-xl">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-blue-500 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Ativas</p>
                    <p class="text-2xl font-bold text-blue-600">{{ $membro->celulas->where('pivot.status_participacao', 'ativo')->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Total de Reuniões -->
        <div class="bg-gradient-to-r from-purple-50 to-purple-100 p-4 rounded-xl">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-purple-500 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Reuniões</p>
                    <p class="text-2xl font-bold text-purple-600">{{ $membro->reunioes->count() }}</p>
                </div>
            </div>
        </div>

        <!-- Taxa de Presença -->
        <div class="bg-gradient-to-r from-orange-50 to-orange-100 p-4 rounded-xl">
            <div class="flex items-center">
                <div class="w-8 h-8 bg-orange-500 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                </div>
                <div>
                    <p class="text-sm text-gray-600">Presença</p>
                    <p class="text-2xl font-bold text-orange-600">
                        {{ $membro->reunioes->count() > 0 ? round(($membro->reunioes->where('pivot.presente', true)->count() / $membro->reunioes->count()) * 100, 1) : 0 }}%
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>
