@props([
    'sidebar' => false,
])

@if($sidebar)
    <flux:sidebar.brand :name="'Growable'" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center">
            <img src="{{ asset('growable-no-background.svg') }}" alt="" class="size-8 object-contain">
        </x-slot>
    </flux:sidebar.brand>
@else
    <flux:brand :name="'Growable'" {{ $attributes }}>
        <x-slot name="logo" class="flex aspect-square size-8 items-center justify-center">
            <img src="{{ asset('growable-no-background.svg') }}" alt="" class="size-8 object-contain">
        </x-slot>
    </flux:brand>
@endif
