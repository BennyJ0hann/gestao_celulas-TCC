<section class="w-full" style="color: #111827 !important;">
    @include('partials.settings-heading')

    <x-settings.layout heading="Aparência" subheading="Atualize as configurações de aparência da sua conta">
        <div style="color: #111827 !important;">
            <flux:radio.group x-data variant="segmented" x-model="$flux.appearance">
                <flux:radio value="light" icon="sun" style="color: #111827 !important;">Claro</flux:radio>
                <flux:radio value="dark" icon="moon" style="color: #111827 !important;">Escuro</flux:radio>
                <flux:radio value="system" icon="computer-desktop" style="color: #111827 !important;">Sistema</flux:radio>
            </flux:radio.group>
        </div>
    </x-settings.layout>
</section>
