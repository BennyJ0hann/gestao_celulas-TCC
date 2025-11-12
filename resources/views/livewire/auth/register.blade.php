<div class="flex flex-col gap-6">
    <!-- Header -->
    <div class="text-center">
        <h1 class="text-2xl font-bold text-gray-900 mb-2">{{ __('Create an account') }}</h1>
        <p class="text-gray-600">{{ __('Enter your details below to create your account') }}</p>
    </div>

    <!-- Session Status -->
    @if (session('status'))
        <div class="bg-blue-100 border border-blue-400 text-blue-700 px-4 py-3 rounded text-center">
            {{ session('status') }}
        </div>
    @endif

    <form method="POST" wire:submit="register" class="flex flex-col gap-6">
        <!-- Name -->
        <div>
            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Name') }}</label>
            <input 
                type="text" 
                id="name"
                wire:model="name" 
                class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900"
                required 
                autofocus 
                autocomplete="name"
                placeholder="{{ __('Full name') }}"
            >
            @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Email Address -->
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Email address') }}</label>
            <input 
                type="email" 
                id="email"
                wire:model="email" 
                class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900"
                required 
                autocomplete="email"
                placeholder="email@example.com"
            >
            @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Password -->
        <div>
            <label for="password" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Password') }}</label>
            <input 
                type="password" 
                id="password"
                wire:model="password" 
                class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900"
                required 
                autocomplete="new-password"
                placeholder="{{ __('Password') }}"
            >
            @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Confirm Password -->
        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">{{ __('Confirm password') }}</label>
            <input 
                type="password" 
                id="password_confirmation"
                wire:model="password_confirmation" 
                class="w-full px-3 py-2 bg-white border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 text-gray-900"
                required 
                autocomplete="new-password"
                placeholder="{{ __('Confirm password') }}"
            >
            @error('password_confirmation') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Tipo de Usuário -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-2">Tipo de Usuário</label>
            <div class="flex gap-4">
                <label class="flex items-center">
                    <input type="radio" wire:model="tipo_usuario" value="Membro" class="mr-2 h-4 w-4 focus:ring-blue-500" style="accent-color: #2563eb !important; background-color: #ffffff !important; border: 2px solid #d1d5db !important;">
                    <span class="text-sm text-gray-700" style="color: #374151 !important;">Membro</span>
                </label>
                <label class="flex items-center">
                    <input type="radio" wire:model="tipo_usuario" value="Lider" class="mr-2 h-4 w-4 focus:ring-blue-500" style="accent-color: #2563eb !important; background-color: #ffffff !important; border: 2px solid #d1d5db !important;">
                    <span class="text-sm text-gray-700" style="color: #374151 !important;">Líder</span>
                </label>
            </div>
            @error('tipo_usuario') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <div class="flex items-center justify-end">
            <button 
                type="submit" 
                class="w-full px-4 py-3 rounded-md font-medium text-base border-0 shadow-lg"
                style="background-color: #2563eb !important; color: white !important; width: 100% !important; display: block !important; visibility: visible !important; opacity: 1 !important;"
            >
                {{ __('Create account') }}
            </button>
        </div>
    </form>

    <div class="text-center text-sm text-gray-600">
        <span>{{ __('Already have an account?') }}</span>
        <a href="{{ route('login') }}" class="text-blue-600 hover:text-blue-800 underline">{{ __('Log in') }}</a>
    </div>
</div>
