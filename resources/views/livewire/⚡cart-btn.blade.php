<?php

use Livewire\Component;

new class extends Component {
    public $id;

    public function mount($id)
    {
        $this->id = $id;
    }

    public function add()
    {
        $this->dispatch('add-to-cart', id: $this->id);
    }
};
?>

<div>
    <flux:button class="w-full border-0" loading="false" wire:click="add" variant="primary" color="orange"
        icon="shopping-cart" iconVariant="mini">
        {{ $slot }}
    </flux:button>
</div>
