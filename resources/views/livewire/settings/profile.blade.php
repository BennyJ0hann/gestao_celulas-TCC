<section class="w-full" style="color: #111827 !important;">
    @include('partials.settings-heading')

    <x-settings.layout heading="Perfil" subheading="Atualize seu nome e endereço de email">
        <form wire:submit="updateProfileInformation" class="my-6 w-full space-y-6">
            <div>
                <label for="name" class="block text-sm font-semibold text-gray-700 mb-2" style="color: #374151 !important;">Nome</label>
                <flux:input wire:model="name" type="text" required autofocus autocomplete="name" style="color: #111827 !important; background-color: white !important; border: 1px solid #d1d5db !important;" />
            </div>

            <div>
                <label for="email" class="block text-sm font-semibold text-gray-700 mb-2" style="color: #374151 !important;">Email</label>
                <flux:input wire:model="email" type="email" required autocomplete="email" style="color: #111827 !important; background-color: white !important; border: 1px solid #d1d5db !important;" />

                @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail &&! auth()->user()->hasVerifiedEmail())
                    <div>
                        <flux:text class="mt-4" style="color: #374151 !important;">
                            Seu endereço de email não foi verificado.

                            <flux:link class="text-sm cursor-pointer" wire:click.prevent="resendVerificationNotification" style="color: #2563eb !important;">
                                Clique aqui para reenviar o email de verificação.
                            </flux:link>
                        </flux:text>

                        @if (session('status') === 'verification-link-sent')
                            <flux:text class="mt-2 font-medium !dark:text-green-400 !text-green-600" style="color: #059669 !important;">
                                Um novo link de verificação foi enviado para seu endereço de email.
                            </flux:text>
                        @endif
                    </div>
                @endif
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full" style="background-color: #2563eb !important; color: white !important;">Salvar</flux:button>
                </div>

                <x-action-message class="me-3" on="profile-updated" style="color: #059669 !important;">
                    Salvo.
                </x-action-message>
            </div>
        </form>

        <livewire:settings.delete-user-form />
    </x-settings.layout>
</section>
