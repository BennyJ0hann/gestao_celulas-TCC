<section class="w-full" style="color: #111827 !important;">
    @include('partials.settings-heading')

    <x-settings.layout heading="Atualizar senha" subheading="Certifique-se de que sua conta está usando uma senha longa e aleatória para manter a segurança">
        <form method="POST" wire:submit="updatePassword" class="mt-6 space-y-6">
            <div>
                <label for="current_password" class="block text-sm font-semibold text-gray-700 mb-2" style="color: #374151 !important;">Senha atual</label>
                <flux:input
                    wire:model="current_password"
                    type="password"
                    required
                    autocomplete="current-password"
                    style="color: #111827 !important; background-color: white !important; border: 1px solid #d1d5db !important;"
                />
            </div>
            <div>
                <label for="password" class="block text-sm font-semibold text-gray-700 mb-2" style="color: #374151 !important;">Nova senha</label>
                <flux:input
                    wire:model="password"
                    type="password"
                    required
                    autocomplete="new-password"
                    style="color: #111827 !important; background-color: white !important; border: 1px solid #d1d5db !important;"
                />
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-semibold text-gray-700 mb-2" style="color: #374151 !important;">Confirmar senha</label>
                <flux:input
                    wire:model="password_confirmation"
                    type="password"
                    required
                    autocomplete="new-password"
                    style="color: #111827 !important; background-color: white !important; border: 1px solid #d1d5db !important;"
                />
            </div>

            <div class="flex items-center gap-4">
                <div class="flex items-center justify-end">
                    <flux:button variant="primary" type="submit" class="w-full" style="background-color: #2563eb !important; color: white !important;">Salvar</flux:button>
                </div>

                <x-action-message class="me-3" on="password-updated" style="color: #059669 !important;">
                    Salvo.
                </x-action-message>
            </div>
        </form>
    </x-settings.layout>
</section>
