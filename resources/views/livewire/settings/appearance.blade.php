<section class="w-full" style="color: #111827 !important;">
    @include('partials.settings-heading')

    <x-settings.layout :heading="__('Appearance')" :subheading=" __('Update the appearance settings for your account')">
        <div style="color: #111827 !important;">
            <flux:radio.group x-data variant="segmented" x-model="$flux.appearance">
                <flux:radio value="light" icon="sun" style="color: #111827 !important;">{{ __('Light') }}</flux:radio>
                <flux:radio value="dark" icon="moon" style="color: #111827 !important;">{{ __('Dark') }}</flux:radio>
                <flux:radio value="system" icon="computer-desktop" style="color: #111827 !important;">{{ __('System') }}</flux:radio>
            </flux:radio.group>
        </div>
    </x-settings.layout>
</section>
