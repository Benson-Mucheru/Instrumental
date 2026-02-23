<?php

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Product;
use App\Models\Cart;

new class extends Component {
    public $showCart = false;

    #[On('refresh-cart')]
    public function mount()
    {
        return;
    }

    #[On('add-to-cart')]
    public function updateTheCart($id)
    {
        $cartProduct = Product::findOrFail($id);

        Cart::updateOrCreate(
            [
                'product_id' => $cartProduct->id,
            ],
            [
                'product_id' => $cartProduct->id,
                'name' => $cartProduct->name,
                'image' => $cartProduct->image,
                'quantity' => Cart::where('product_id', $cartProduct->id)->exists() ? Cart::where('product_id', $cartProduct->id)->first()->quantity + 1 : 1,
                'description' => $cartProduct->description,
                'price' => $cartProduct->price,
                'category' => $cartProduct->category,
            ],
        );
    }

    public function removeCartItem(Cart $cart)
    {
        $cart->delete();

        /* Refresh Cart Icon */
        $this->dispatch('refresh-shopping-cart');
    }
};
?>

<div class="px-4 relative">
    <flux:icon.shopping-cart variant="solid" x-on:click="$wire.showCart = !$wire.showCart"></flux:icon.shopping-cart>
    @if (Cart::sum('quantity') > 0)
        <flux:badge rounded color="orange" variant="solid" size="sm" class="absolute -top-4 -right-2">
            {{ Cart::sum('quantity') }}
        </flux:badge>
    @endif

    <div class="absolute right-0 mt-6 w-70 bg-white shadow-lg rounded-lg p-4 space-y-2" x-cloak wire:show="showCart"
        x-transition.opacity>
        @foreach (Cart::all() as $cartItem)
            <div class="flex items-center gap-2 w-full">
                <img src="{{ asset($cartItem->image) }}" alt="" class="w-10 h-10 object-cover rounded">
                <div class="w-fit flex-1">
                    <flux:text>{{ $cartItem->name }}</flux:text>
                    <div class="flex items-center gap-1">
                        <flux:text>{{ $cartItem->price }}</flux:text> &cross; <flux:text>{{ $cartItem->quantity }}
                        </flux:text> = <flux:text>{{ $cartItem->price * $cartItem->quantity }}</flux:text>
                    </div>
                </div>
                <button wire:click="removeCartItem('{{ $cartItem->id }}')">
                    <flux:icon.trash color="red" variant="mini"></flux:icon.trash>
                </button>
            </div>
        @endforeach
        <flux:button href="/cart" wire:navigate class="w-full">View Cart</flux:button>
    </div>
</div>
