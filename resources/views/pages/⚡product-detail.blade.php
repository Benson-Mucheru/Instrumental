<?php

use Livewire\Component;
use Livewire\Attributes\Locked;
use App\Models\Product;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app.header')] class extends Component {
    #[Locked]
    public $product;

    public $relatedProducts;

    public function mount($id)
    {
        $this->product = Product::findOrFail($id);
        $this->relatedProducts = Product::all()->where('category', $this->product->category)->except($id);
    }
};
?>

<flux:container>
    <flux:breadcrumbs class="py-4">
        <flux:breadcrumbs.item href="/" wire:navigate>Home</flux:breadcrumbs.item>
        <flux:breadcrumbs.item href="/products/{{ $product->category }}" wire:navigate>{{ $product->category }}
        </flux:breadcrumbs.item>
        <flux:breadcrumbs.item>{{ $product->name }}</flux:breadcrumbs.item>
    </flux:breadcrumbs>

    <div class="flex gap-8 mb-6">
        <img src="{{ asset($product->image) }}" class="w-full" alt="">
        <div class="space-y-4 w-full">
            <flux:heading level="2" size="xl" class="font-semibold">{{ $product->name }}</flux:heading>
            <flux:heading level="2" size="xl" class=" font-bold">{{ $product->price }}</flux:heading>
            <flux:text>{{ $product->description }}</flux:text>
            <livewire:cart-btn :id="$product->id">Add to Cart</livewire:cart-btn>
        </div>
    </div>

    @if (count($relatedProducts) > 0)
        <flux:heading level="2" size="xl" class="font-bold">Related Products</flux:heading>
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
            @island()
                @placeholder
                    <flux:skeleton></flux:skeleton>
                @endplaceholder
                @foreach ($relatedProducts as $product)
                    <x-ui.card :id="$product->id" :image="$product->image" :category="$product->category" :name="$product->name" :description="$product->description"
                        :price="$product->price" />
                @endforeach
            @endisland
        </div>
    @endif
</flux:container>
