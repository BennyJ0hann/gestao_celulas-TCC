<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <style>
            .gradient-green {
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
            }
            .gradient-green-hover:hover {
                background: linear-gradient(135deg, #059669 0%, #047857 100%);
            }
            .card-shadow {
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            }
            .card-shadow-lg {
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            }
            .text-gradient {
                background: linear-gradient(135deg, #10b981 0%, #059669 100%);
                -webkit-background-clip: text;
                -webkit-text-fill-color: transparent;
                background-clip: text;
            }
            
            /* Forçar cores de texto em fundos coloridos */
            .bg-gradient-to-r .text-gray-900,
            .bg-gradient-to-r h3,
            .bg-gradient-to-r span {
                color: #111827 !important;
            }
            
            /* Garantir que textos em fundos coloridos sejam escuros */
            .from-green-500 .text-gray-900,
            .from-blue-500 .text-gray-900,
            .from-purple-500 .text-gray-900,
            .from-orange-500 .text-gray-900 {
                color: #111827 !important;
            }
            
            /* Forçar texto escuro em campos de formulário */
            input[type="text"],
            input[type="email"],
            input[type="date"],
            input[type="password"],
            textarea,
            select,
            option {
                color: #111827 !important;
            }
            
            /* Forçar texto escuro em placeholders */
            input::placeholder,
            textarea::placeholder {
                color: #6b7280 !important;
            }
            
            /* Forçar texto escuro em botões desabilitados */
            button:disabled,
            .cursor-not-allowed {
                color: #4b5563 !important;
            }
        </style>
    </head>
    <body class="min-h-screen bg-white">
        <div class="flex h-screen">
            <!-- Sidebar -->
            <div class="w-64 gradient-green text-white flex flex-col shadow-xl">
                <flux:sidebar.toggle class="lg:hidden absolute top-4 left-4 z-50 text-white" icon="x-mark" />
                
                <!-- Logo -->
                <div class="p-6 border-b border-green-400/30">
                    <div class="flex items-center space-x-3">
                        <div class="w-10 h-10 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-lg">
                            <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                            </svg>
                        </div>
                        <span class="text-xl font-bold text-white">MULTIPLY</span>
                    </div>
                </div>

                <!-- Navigation -->
                <nav class="flex-1 p-4 space-y-1">
                    <a href="{{ route('dashboard') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('dashboard') ? 'bg-white/20 shadow-lg' : '' }}" wire:navigate>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2H5a2 2 0 00-2-2z"/>
                        </svg>
                        <span class="font-medium">Dashboard</span>
                    </a>

                    @if(auth()->user()->isLider())
                        <!-- Menu para Líder -->
                        <a href="{{ route('celulas.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('celulas.*') ? 'bg-white/20 shadow-lg' : '' }}" wire:navigate>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"/>
                            </svg>
                            <span class="font-medium">Minhas Células</span>
                        </a>

                        <a href="{{ route('reunioes.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('reunioes.*') ? 'bg-white/20 shadow-lg' : '' }}" wire:navigate>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="font-medium">Reuniões</span>
                        </a>

                        <a href="{{ route('membros.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('membros.*') ? 'bg-white/20 shadow-lg' : '' }}" wire:navigate>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            <span class="font-medium">Membros da Célula</span>
                        </a>
                    @else
                        <!-- Menu para Participante -->
                        <a href="{{ route('celulas.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('celulas.*') ? 'bg-white/20 shadow-lg' : '' }}" wire:navigate>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/>
                            </svg>
                            <span class="font-medium">Minha Célula</span>
                        </a>

                        <a href="{{ route('reunioes.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('reunioes.*') ? 'bg-white/20 shadow-lg' : '' }}" wire:navigate>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            <span class="font-medium">Próximas Reuniões</span>
                        </a>
                    @endif

                    <a href="{{ route('avisos.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('avisos.*') ? 'bg-white/20 shadow-lg' : '' }}" wire:navigate>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4.828 7l2.586 2.586a2 2 0 002.828 0L12.828 7H4.828z"/>
                        </svg>
                        <span class="font-medium">Avisos</span>
                    </a>

                    <a href="{{ route('conteudos.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('conteudos.*') ? 'bg-white/20 shadow-lg' : '' }}" wire:navigate>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.746 0 3.332.477 4.5 1.253v13C19.832 18.477 18.246 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/>
                        </svg>
                        <span class="font-medium">Temas de Estudo</span>
                    </a>

                    <a href="{{ route('campanhas.index') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('campanhas.*') ? 'bg-white/20 shadow-lg' : '' }}" wire:navigate>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span class="font-medium">{{ auth()->user()->isLider() ? 'Campanhas' : 'Campanhas Ativas' }}</span>
                    </a>
                </nav>

                <!-- User Profile -->
                <div class="p-4 border-t border-green-400/30">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-lg">
                            <span class="text-white font-bold text-sm">{{ auth()->user()->initials() }}</span>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-white">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-green-200">{{ auth()->user()->isLider() ? 'Líder de Célula' : 'Participante' }}</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col overflow-hidden">
                <!-- Header -->
                <header class="bg-white shadow-lg border-b border-gray-200 px-6 py-4">
                    <div class="flex items-center justify-between">
                        <h1 class="text-3xl font-bold text-gradient">
                            @if(request()->routeIs('celulas.index'))
                                {{ auth()->user()->isLider() ? 'Minhas Células' : 'Minha Célula' }}
                            @elseif(request()->routeIs('membros.index'))
                                Membros da Célula
                            @elseif(request()->routeIs('reunioes.index'))
                                {{ auth()->user()->isLider() ? 'Reuniões' : 'Próximas Reuniões' }}
                            @elseif(request()->routeIs('avisos.index'))
                                Avisos
                            @elseif(request()->routeIs('conteudos.index'))
                                Temas de Estudo
                            @elseif(request()->routeIs('campanhas.index'))
                                {{ auth()->user()->isLider() ? 'Campanhas' : 'Campanhas Ativas' }}
                            @else
                                {{ $title ?? 'Dashboard' }}
                            @endif
                        </h1>
                        <div class="flex items-center space-x-4">
                            <flux:dropdown position="bottom" align="end">
                                <button class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors">
                                    <div class="w-10 h-10 bg-gradient-to-r from-green-500 to-green-600 rounded-xl flex items-center justify-center shadow-lg">
                                        <span class="text-sm font-bold text-white">{{ auth()->user()->initials() }}</span>
                                    </div>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>

                                <flux:menu>
                                    <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate>{{ __('Settings') }}</flux:menu.item>
                                    <flux:menu.separator />
                                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                                        @csrf
                                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full">
                                            {{ __('Log Out') }}
                                        </flux:menu.item>
                                    </form>
                                </flux:menu>
                            </flux:dropdown>
                        </div>
                    </div>
                </header>

                <!-- Page Content -->
                <main class="flex-1 overflow-y-auto bg-white p-6">
                    {{ $slot }}
                </main>
            </div>
        </div>

        @fluxScripts
    </body>
</html>
