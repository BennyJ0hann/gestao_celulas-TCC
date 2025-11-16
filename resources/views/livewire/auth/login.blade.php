<div class="space-y-6">
    <!-- Session Status -->
    <x-auth-session-status class="text-center" :status="session('status')" />

    <form method="POST" wire:submit="login" class="space-y-6">
        <!-- Email Address -->
        <div class="space-y-2">
            <label for="email" class="block text-sm font-semibold text-gray-700">
                Endereço de email
            </label>
            <flux:input
                wire:model="email"
                type="email"
                required
                autofocus
                autocomplete="email"
                placeholder="email@exemplo.com"
                class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
            />
        </div>

        <!-- Password -->
        <div class="space-y-2">
            <label for="password" class="block text-sm font-semibold text-gray-700">
                Senha
            </label>
            <div class="relative">
                <flux:input
                    wire:model="password"
                    type="password"
                    required
                    autocomplete="current-password"
                    placeholder="Senha"
                    viewable
                    class="w-full px-4 py-3 border border-gray-300 rounded-xl focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                />

                @if (Route::has('password.request'))
                    <flux:link class="absolute end-0 top-0 text-sm text-blue-600 hover:text-blue-700 font-medium" :href="route('password.request')" wire:navigate>
                        Esqueceu sua senha?
                    </flux:link>
                @endif
            </div>
        </div>

        <!-- Remember Me -->
        <div class="flex items-center">
            <input type="checkbox" wire:model="remember" id="remember" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500" style="accent-color: #2563eb !important; background-color: white !important; border: 2px solid #d1d5db !important;">
            <label for="remember" class="ml-2 text-sm font-medium" style="color: #374151 !important;">Lembre de mim</label>
        </div>

        <!-- Submit Button -->
        <div class="pt-4">
            <flux:button 
                variant="primary" 
                type="submit" 
                class="w-full bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white font-semibold py-3 px-6 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200 transform hover:scale-[1.02] !text-white"
                style="color: white !important; background: linear-gradient(to right, #2563eb, #1d4ed8) !important;"
            >
                <span style="color: white !important;">Entrar</span>
            </flux:button>
        </div>
    </form>

    @if (Route::has('register'))
        <div class="text-center pt-4 border-t border-gray-200">
            <p class="text-sm text-gray-600">
                Não tem uma conta?
                <flux:link :href="route('register')" wire:navigate class="text-blue-600 hover:text-blue-700 font-semibold">
                    Cadastre-se
                </flux:link>
            </p>
        </div>
    @endif
</div>
