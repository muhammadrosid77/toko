<?php

namespace App\Livewire;

use App\Models\CartItem;
use App\Models\Product;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class ShoppingCart extends Component
{
    public $cartItems = [];
    public $total = 0;

    public function mount()
    {
        $this->loadCart();
    }

    public function loadCart()
    {
        if (Auth::check()) {
            $this->cartItems = CartItem::where('user_id', Auth::id())
                ->with('product')
                ->get()
                ->toArray();
            $this->calculateTotal();
        }
    }

    public function calculateTotal()
    {
        $this->total = collect($this->cartItems)->sum(function ($item) {
            return $item['product']['price'] * $item['quantity'];
        });
    }

    public function updateQuantity($cartItemId, $quantity)
    {
        if ($quantity <= 0) {
            $this->removeItem($cartItemId);
            return;
        }

        CartItem::where('id', $cartItemId)->update(['quantity' => $quantity]);
        $this->loadCart();
        $this->dispatch('cart-updated');
    }

    public function removeItem($cartItemId)
    {
        CartItem::destroy($cartItemId);
        $this->loadCart();
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        return view('livewire.shopping-cart');
    }
}
