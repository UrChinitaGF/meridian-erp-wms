<x-filament-panels::page>
    <form wire:submit="create" class="w-full max-w-2xl">
        {{ $this->form }}

        <div class="flex justify-start">
            <x-filament::button type="submit">
                Place Order
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
