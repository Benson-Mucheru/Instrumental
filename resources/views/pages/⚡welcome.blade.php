<?php

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Product;
use Livewire\Attributes\Computed;

new #[Layout('layouts.app.header')] class extends Component {
    #[Computed]
    public function products()
    {
        return Product::all();
    }
};
?>


<div>
    {{-- Hero Section --}}
    <section
        class="bg-[url('http://localhost:8000/storage/img/hero3.png')] not-lg:bg-right bg-cover min-h-screen flex items-center">
        <flux:container>
            <div class="space-y-4">
                <h1 class="lg:text-8xl font-extrabold">
                    Welcome to Instrumental!
                </h1>
                <p>Lorem, ipsum dolor sit amet consectetur adipisicing elit. Delectus iste necessitatibus non hic vero,
                    reprehenderit voluptatibus accusamus corporis quibusdam perspiciatis eveniet eum recusandae, fugiat
                    enim corrupti impedit quis repudiandae tempore!</p>
                <div>
                    <flux:button href="/products/all" wire:navigate class="bg-gray-300 px-6 py-2 rounded-lg">Shop
                    </flux:button>
                    <flux:button href="#" class="bg-white px-6 py-2 rounded-lg">Store</flux:button>
                </div>
            </div>
        </flux:container>
    </section>

    <flux:container>
        {{-- Featured Products --}}
        <section>
            <h2 class="text-center text-3xl font-bold">
                Featured Products
            </h2>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @island()
                    @placeholder
                        <h1>Loading</h1>
                    @endplaceholder
                    @foreach ($this->products as $product)
                        <x-ui.card :id="$product->id" :category="$product->category" :name="$product->name" :image="$product->image" :description="$product->description"
                            :price="$product->price" />
                    @endforeach
                @endisland
            </div>
        </section>

        {{-- Category --}}
        <section class="min-h-screen space-y-6">
            <h2 class="text-center text-3xl font-bold">
                Category
            </h2>

            <div class="grid not-md:grid-cols-1 grid-cols-2 lg:grid-cols-4 gap-4 text-black">
                <x-ui.category :bg_image="'storage/img/keyboards.png'">
                    <h3 class="text-2xl font-bold">Keyboards</h3>
                    <p class="pb-2">Lorem ipsum dolor sit amet.</p>
                    <flux:button href="/products/keyboard" wire:navigate
                        class="backdrop-blur-sm bg-white/20 px-4 border-0 text-white rounded-lg">Shop Now
                    </flux:button>
                </x-ui.category>
                <x-ui.category :bg_image="'storage/img/guitars.png'">
                    <h3 class="text-2xl font-bold">Guitars</h3>
                    <p class="pb-2">Lorem ipsum dolor sit amet.</p>
                    <flux:button href="/products/guitar" wire:navigate
                        class="backdrop-blur-xs bg-white/20 px-4 rounded-lg">
                        Shop Now
                    </flux:button>
                </x-ui.category>
                <x-ui.category :bg_image="'storage/img/drums.png'">
                    <h3 class="text-2xl font-bold">Drums</h3>
                    <p class="pb-2">Lorem ipsum dolor sit amet.</p>
                    <flux:button href="/products/drums" wire:navigate
                        class="backdrop-blur-xs bg-white/20 px-4 rounded-lg">
                        Shop Now
                    </flux:button>
                </x-ui.category>
                <x-ui.category :bg_image="'storage/img/violins.png'">
                    <h3 class="text-2xl font-bold">Violins</h3>
                    <p class="pb-2">Lorem ipsum dolor sit amet.</p>
                    <flux:button href="/products/violin" wire:navigate
                        class="backdrop-blur-xs bg-white/20 px-4 rounded-lg">
                        Shop Now
                    </flux:button>
                </x-ui.category>
            </div>
        </section>
    </flux:container>

</div>
