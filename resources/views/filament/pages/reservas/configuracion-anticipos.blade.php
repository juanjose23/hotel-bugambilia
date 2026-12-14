<x-filament-panels::page>
    <form wire:submit="guardar" class="max-w-lg space-y-5">
        <div>
            <label for="anticipo-base" class="block text-sm font-medium">Anticipo base (%)</label>
            <p class="my-2 text-sm text-gray-600 dark:text-gray-400">Se aplica a las nuevas reservas con anticipo cuando el cliente no tiene un beneficio elegible.</p>
            <x-filament::input.wrapper>
                <x-filament::input id="anticipo-base" type="number" min="0.01" max="100" step="0.01" wire:model="porcentaje" required />
            </x-filament::input.wrapper>
            @error('porcentaje')
                <p role="alert" class="mt-2 text-sm text-danger-600">{{ $message }}</p>
            @enderror
        </div>
        <x-filament::button type="submit">Guardar anticipo</x-filament::button>
    </form>
</x-filament-panels::page>
