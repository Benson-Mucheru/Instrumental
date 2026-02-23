@props([
    'id' => '',
    'category' => '',
    'name' => '',
    'image' => '',
    'description' => '',
    'price' => '',
])

<div class="shadow rounded-lg group overflow-hidden bg-white">
    <a href="/product/{{ $id }}" wire:navigate>
        <img class="rounded-t-lg object-cover group-hover:scale-105 transition-all duration-300" src="{{ asset($image) }}"
            alt="">
    </a>
    <div class="p-2 space-y-2">
        <flux:badge size="sm" rounded color="green" variant="solid">{{ $category }}</flux:badge>
        <flux:heading level="2" size="lg" class="group-hover:text-orange-600">{{ $name }}
        </flux:heading>
        <flux:text size="sm">{{ $description }}</flux:text>
        <div class="flex justify-between items-center">
            <flux:heading level="2" size="xl">{{ $price }}</flux:heading>
            <livewire:cart-btn :id="$id">Add</livewire:cart-btn>
        </div>
    </div>
</div>
