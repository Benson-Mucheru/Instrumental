<?php

use Livewire\Component;
use App\Models\Cart;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Locked;
use Livewire\Attributes\On;

new #[Layout('layouts.app.header')] class extends Component {
    #[Locked]
    public $cartProducts;

    public $totalAmount;

    #[On('refresh-shopping-cart')]
    public function mount(Cart $cart)
    {
        $this->cartProducts = $cart::all();
        foreach ($this->cartProducts as $cartPrice) {
            $this->totalAmount += $cartPrice->quantity * $cartPrice->price;
        }
    }

    public function addQuantity(Cart $cart)
    {
        $cart->update([
            'quantity' => $cart->quantity + 1,
        ]);

        $this->cartProducts = $cart::all();
        foreach ($this->cartProducts as $cartPrice) {
            $this->totalAmount += $cartPrice->quantity * $cartPrice->price;
        }

        /* Refresh Cart Icon */
        $this->dispatch('refresh-cart');
    }

    public function substractQuantity(Cart $cart)
    {
        $cart->update([
            'quantity' => $cart->quantity - 1,
        ]);

        $this->cartProducts = $cart::all();
        foreach ($this->cartProducts as $cartPrice) {
            $this->totalAmount += $cartPrice->quantity * $cartPrice->price;
        }

        /* Refresh Cart Icon */
        $this->dispatch('refresh-cart');
    }

    public function removeProduct(Cart $cart)
    {
        $cart->delete();

        /* Refresh Cart Icon */
        $this->dispatch('refresh-cart');
    }

    public function removeAllProducts()
    {
        $this->cartProducts->delete();
    }
};
?>

<flux:container>
    <div class="flex justify-between items-center py-4">
        <div>
            <flux:heading class="!font-bold" level="2" size="xl">Shopping Cart</flux:heading>
            <flux:text>{{ $cartProducts->count() }} {{ $cartProducts->count() > 1 ? 'items' : 'item' }} in your cart
            </flux:text>
        </div>

        <x-ui.link-category href="/products/all" wire:navigate> <- Continue Shopping</x-ui.link-category>
    </div>

    <div class="space-y-4 md:flex gap-8">
        {{-- Cart --}}
        <div class="space-y-2 md:w-3/5">
            @foreach ($cartProducts as $cartProduct)
                <div class="flex justify-between items-center bg-white p-4 rounded-lg shadow-md">
                    <div class="flex items-center gap-4">
                        <img src="{{ asset($cartProduct->image) }}" class="w-15 h-15 rounded-md" alt="">
                        <flux:text variant="strong" size="md">{{ $cartProduct->name }}</flux:text>
                    </div>
                    {{-- Calculator --}}
                    <div class="flex items-center gap-4 border-1 border-gray-200 rounded-lg">
                        <button class="px-2 py-1 border-r-1 border-gray-200"
                            wire:click="substractQuantity('{{ $cartProduct->id }}')">-</button>
                        <flux:text size="lg" variant="strong">{{ $cartProduct->quantity }}</flux:text>
                        <button class="px-2 py-1 border-l-1 border-gray-200"
                            wire:click="addQuantity('{{ $cartProduct->id }}')">+</button>
                    </div>


                    <div class="flex items-center gap-4">
                        {{-- Total $ Each price --}}
                        <div class="flex-row">
                            <flux:heading class="text-end" level="3" size="lg">
                                {{ $cartProduct->price * $cartProduct->quantity }}
                            </flux:heading>
                            <flux:text class="text-end">{{ $cartProduct->price }} each</flux:text>
                        </div>

                        {{-- Delete Btn --}}
                        <button wire:click="removeProduct('{{ $cartProduct->id }}')">
                            <flux:icon.trash variant="mini" color="red"></flux:icon.trash>
                        </button>
                    </div>
                </div>
            @endforeach
            <flux:button variant="danger" class="my-2" icon="trash" wire:click="removeAllProducts">Clear Cart
            </flux:button>

        </div>

        {{-- Order Summary --}}
        <div class="bg-white p-4 rounded-lg shadow-md md:w-2/5 space-y-4">
            <flux:heading level="2">Order Summary</flux:heading>
            {{-- Subtotal --}}
            <div class="flex justify-between items-center">
                <flux:text>Subtotal ({{ $cartProducts->count() }} items)</flux:text>
                <flux:text>
                    {{ $totalAmount }}
                </flux:text>
            </div>
            {{-- Tax --}}
            <div class="flex justify-between items-center">
                <flux:text>Tax</flux:text>
                <flux:text>1.60</flux:text>
            </div>
            <flux:separator></flux:separator>
            <div class="flex justify-between items-center">
                <flux:heading level="3">Total</flux:heading>
                <flux:heading level="3">{{ $totalAmount + 1.6 }}</flux:heading>
            </div>

            <flux:button class="w-full" icon="credit-card" variant="primary" color="orange">
                Login to Checkout
            </flux:button>
        </div>
    </div>
</flux:container>
