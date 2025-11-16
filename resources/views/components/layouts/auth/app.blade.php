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
        </style>
    </head>
    <body class="min-h-screen bg-white">
        <div class="flex h-screen">
            <!-- Sidebar Esquerda - Branding -->
            <div class="w-1/2 gradient-blue text-white flex flex-col justify-center items-center relative overflow-hidden">
                <!-- Decoração de fundo -->
                <div class="absolute inset-0 opacity-10">
                    <div class="absolute top-20 left-20 w-32 h-32 bg-white rounded-full"></div>
                    <div class="absolute bottom-20 right-20 w-24 h-24 bg-white rounded-full"></div>
                    <div class="absolute top-1/2 left-10 w-16 h-16 bg-white rounded-full"></div>
                </div>
                
                <!-- Logo e Conteúdo -->
                <div class="relative z-10 text-center max-w-md px-8">
                    <div class="w-20 h-20 bg-white/20 backdrop-blur-sm rounded-2xl flex items-center justify-center shadow-2xl mx-auto mb-8">
                        <svg class="w-10 h-10 text-white" fill="currentColor" viewBox="0 0 20 20">
                            <path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3z"/>
                        </svg>
                    </div>
                    <h1 class="text-4xl font-bold text-white mb-4">MULTIPLY</h1>
                    <p class="text-xl text-blue-100 leading-relaxed">
                        Sistema de Gestão de Células
                    </p>
                    <p class="text-lg text-blue-200 mt-6 leading-relaxed">
                        Gerencie suas células, membros e reuniões de forma eficiente e organizada.
                    </p>
                </div>
            </div>

            <!-- Conteúdo Principal - Formulário -->
            <div class="w-1/2 flex flex-col justify-center items-center bg-gray-50">
                <div class="w-full max-w-md px-8">
                    <!-- Card do Formulário -->
                    <div class="bg-white rounded-2xl card-shadow-lg border border-gray-200 overflow-hidden">
                        <!-- Header do Card -->
                        <div class="bg-gradient-to-r from-blue-600 to-blue-700 px-8 py-6">
                            <div class="text-center">
                                <h2 class="text-2xl font-bold mb-2" style="color: white !important;">{{ $title ?? 'Acesso ao Sistema' }}</h2>
                                <p style="color: white !important;">Entre com suas credenciais para continuar</p>
                            </div>
                        </div>
                        
                        <!-- Conteúdo do Formulário -->
                        <div class="p-8">
                            {{ $slot }}
                        </div>
                    </div>
                    
                    <!-- Footer -->
                    <div class="text-center mt-8">
                        <p class="text-sm text-gray-600">
                            © {{ date('Y') }} MULTIPLY. Todos os direitos reservados.
                        </p>
                    </div>
                </div>
            </div>
        </div>

        @fluxScripts
    </body>
</html>
