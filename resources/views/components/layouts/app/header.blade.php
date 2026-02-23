<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Instrumental</title>

    <!-- Styles / Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @fluxAppearance

</head>

<body>
    <header class="sticky top-0 py-3 z-1 bg-white">
        <flux:container class="flex justify-between items-center">
            <a href="/" wire:navigate>Instrumental</a>
            <nav class="hidden md:block">
                <ul class="flex gap-4">
                    <x-ui.navbar-link href="/products/keyboard">Keyboards</x-ui.navbar-link>
                    <x-ui.navbar-link href="/products/guitar">Guitars</x-ui.navbar-link>
                    <x-ui.navbar-link href="/products/drums">Drums</x-ui.navbar-link>
                    <x-ui.navbar-link href="/products/violin">Violins</x-ui.navbar-link>
                </ul>
            </nav>

            <div class="flex items-center gap-4">
                <livewire:cart-icon />
                <flux:button href="#" class="border-0" variant="outline" color="orange">Login</flux:button>
            </div>
        </flux:container>
    </header>

    <div class="bg-orange-50 min-h-screen">
        {{ $slot }}
    </div>

    @livewireScripts
    @fluxScripts
</body>
