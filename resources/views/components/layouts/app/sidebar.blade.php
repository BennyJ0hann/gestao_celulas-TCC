<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        @include('partials.head')
        <style>
            .gradient-blue {
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            }
            .gradient-blue-hover:hover {
                background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            }
            .card-shadow {
                box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            }
            .card-shadow-lg {
                box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            }
            .text-gradient {
                background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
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
            .from-blue-500 .text-gray-900,
            .from-blue-600 .text-gray-900,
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
            
            /* Forçar light mode no menu dropdown do Flux */
            [data-flux-menu],
            [data-flux-menu] > *,
            [data-flux-menu] [role="menu"],
            [data-flux-menu] [role="menuitem"],
            flux-menu,
            flux-menu > * {
                background-color: #ffffff !important;
                color: #374151 !important;
            }
            
            /* Estilizar itens do menu */
            [data-flux-menu] [role="menuitem"],
            flux-menu-item,
            flux-menu-item > *,
            flux-menu-item a,
            flux-menu-item button {
                background-color: #ffffff !important;
                color: #374151 !important;
            }
            
            /* Hover nos itens do menu */
            [data-flux-menu] [role="menuitem"]:hover,
            flux-menu-item:hover,
            flux-menu-item:hover > *,
            flux-menu-item a:hover,
            flux-menu-item button:hover {
                background-color: #f3f4f6 !important;
                color: #111827 !important;
            }
            
            /* Separadores do menu */
            [data-flux-menu] [role="separator"],
            flux-menu-separator {
                background-color: #e5e7eb !important;
                border-color: #e5e7eb !important;
            }
            
            /* Ícones do menu */
            [data-flux-menu] svg,
            flux-menu-item svg {
                color: #6b7280 !important;
            }
            
            [data-flux-menu] [role="menuitem"]:hover svg,
            flux-menu-item:hover svg {
                color: #374151 !important;
            }
            
            /* Forçar light mode em todos os elementos do menu Flux */
            flux-menu *,
            flux-menu-item *,
            [data-flux-menu] * {
                color: #374151 !important;
            }
            
            /* Texto dos itens do menu */
            flux-menu-item span,
            flux-menu-item a,
            flux-menu-item button,
            [data-flux-menu] [role="menuitem"] span,
            [data-flux-menu] [role="menuitem"] a,
            [data-flux-menu] [role="menuitem"] button {
                color: #374151 !important;
            }
            
            /* Remover dark mode do Flux */
            .dark flux-menu,
            .dark flux-menu-item,
            .dark [data-flux-menu] {
                background-color: #ffffff !important;
                color: #374151 !important;
            }
            
            .dark flux-menu *,
            .dark flux-menu-item *,
            .dark [data-flux-menu] * {
                color: #374151 !important;
            }
            
            /* Estilos específicos para o dropdown do header */
            header flux-menu,
            header flux-menu-item,
            header [data-flux-menu] {
                background-color: #ffffff !important;
                color: #374151 !important;
            }
            
            header flux-menu *,
            header flux-menu-item *,
            header [data-flux-menu] * {
                color: #374151 !important;
            }
        </style>
    </head>
    <body class="min-h-screen bg-white">
        <div class="flex h-screen">
            <!-- Sidebar -->
            <div class="w-64 gradient-blue text-white flex flex-col shadow-xl">
                <flux:sidebar.toggle class="lg:hidden absolute top-4 left-4 z-50 text-white" icon="x-mark" />
                
                <!-- Logo -->
                <div class="p-6 border-b border-blue-400/30">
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
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9"/>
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

                    @if(auth()->user()->isLider())
                        <a href="{{ route('relatorios.presenca') }}" class="flex items-center space-x-3 px-4 py-3 rounded-xl hover:bg-white/10 transition-all duration-200 {{ request()->routeIs('relatorios.*') ? 'bg-white/20 shadow-lg' : '' }}" wire:navigate>
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            <span class="font-medium">Relatórios</span>
                        </a>
                    @endif
                </nav>

                <!-- User Profile -->
                <div class="p-4 border-t border-blue-400/30">
                    <div class="flex items-center space-x-3">
                        <div class="w-12 h-12 bg-white/20 backdrop-blur-sm rounded-xl flex items-center justify-center shadow-lg">
                            <svg class="w-7 h-7 text-white" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <div>
                            <div class="text-sm font-semibold text-white">{{ auth()->user()->name }}</div>
                            <div class="text-xs text-blue-200">{{ auth()->user()->isLider() ? 'Líder de Célula' : 'Participante' }}</div>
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
                            @elseif(request()->routeIs('relatorios.*'))
                                Relatórios de Presença
                            @else
                                {{ $title ?? 'Dashboard' }}
                            @endif
                        </h1>
                        <div class="flex items-center space-x-4">
                            <flux:dropdown position="bottom" align="end">
                                <button class="flex items-center space-x-2 text-gray-700 hover:text-gray-900 transition-colors">
                                    <div class="w-10 h-10 bg-gradient-to-r from-blue-600 to-blue-700 rounded-xl flex items-center justify-center shadow-lg">
                                        <svg class="w-6 h-6 text-white" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd" />
                                        </svg>
                                    </div>
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                    </svg>
                                </button>

                                <flux:menu>
                                    <flux:menu.item :href="route('settings.profile')" icon="cog" wire:navigate style="color: #374151 !important;">Configurações</flux:menu.item>
                                    <flux:menu.separator />
                                    <form method="POST" action="{{ route('logout') }}" class="w-full">
                                        @csrf
                                        <flux:menu.item as="button" type="submit" icon="arrow-right-start-on-rectangle" class="w-full" style="color: #374151 !important;">
                                            Sair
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

        @stack('scripts')
        @livewireScripts
        @fluxScripts
    </body>
</html>
