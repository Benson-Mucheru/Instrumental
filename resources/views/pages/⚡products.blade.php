<?php

use Livewire\Component;
use App\Models\Product;
use Livewire\Attributes\Locked;
use Livewire\Attributes\Layout;

new #[Layout('layouts.app.header')] class extends Component {
    #[Locked]
    public $products;

    public $keyboardCount;
    public $guitarCount;
    public $drumsCount;
    public $violinCount;

    public function mount($category)
    {
        $this->keyboardCount = count(Product::all()->where('category', 'keyboard'));
        $this->guitarCount = count(Product::all()->where('category', 'guitar'));
        $this->drumsCount = count(Product::all()->where('category', 'drum'));
        $this->violinCount = count(Product::all()->where('category', 'violin'));

        if ($category == 'all') {
            $this->products = Product::all();
        } else {
            $this->products = Product::all()->where('category', $category);
        }
    }
};
?>

<flux:container>
    <div class="py-4">
        <ul class="flex justify-between items-center gap-4 w-1/4 not-md:w-full">
            <li>
                <x-ui.link-category href="/products/all">All</x-ui.link-category>
            </li>

            <li>
                <x-ui.link-category href="/products/keyboard"><span>Keyboards</span>
                    <flux:badge size="sm" rounded color="green" variant="solid">{{ $keyboardCount }}</flux:badge>
                </x-ui.link-category>
            </li>

            <li>
                <x-ui.link-category href="/products/guitar"><span>Guitars</span>
                    <flux:badge size="sm" rounded color="green" variant="solid">{{ $guitarCount }}</flux:badge>
                </x-ui.link-category>
            </li>

            <li>
                <x-ui.link-category href="/products/drum"><span>Drums</span>
                    <flux:badge size="sm" rounded color="green" variant="solid">{{ $drumsCount }}</flux:badge>
                </x-ui.link-category>
            </li>

            <li>
                <x-ui.link-category href="/products/violin"><span>Violins</span>
                    <flux:badge size="sm" rounded color="green" variant="solid">{{ $violinCount }}</flux:badge>
                </x-ui.link-category>
            </li>
        </ul>
    </div>
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        @island()
            @placeholder
                <flux:skeleton></flux:skeleton>
            @endplaceholder
            @foreach ($products as $product)
                <x-ui.card :id="$product->id" :image="$product->image" :category="$product->category" :name="$product->name" :description="$product->description"
                    :price="$product->price" />
            @endforeach
        @endisland
    </div>
</flux:container>
