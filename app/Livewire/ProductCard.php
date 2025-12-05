<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use App\Models\CartItem;

class ProductCard extends Component
{
    public $product;
    public $inCart = false;
    public $quantity = 1;

    public function mount($product)
    {
        $this->product = $product;
        $this->checkIfInCart();
    }

    public function checkIfInCart()
    {
        if (Auth::check()) {
            $cartItem = CartItem::where('user_id', Auth::id())
                ->where('product_id', $this->product->id)
                ->first();
            $this->inCart = $cartItem ? true : false;
            if ($cartItem) {
                $this->quantity = $cartItem->quantity;
            }
        }
    }

    public function addToCart()
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $cartItem = CartItem::where('user_id', Auth::id())
            ->where('product_id', $this->product->id)
            ->first();

        if ($cartItem) {
            $cartItem->increment('quantity');
        } else {
            CartItem::create([
                'user_id' => Auth::id(),
                'product_id' => $this->product->id,
                'quantity' => 1,
            ]);
        }

        $this->checkIfInCart();
        $this->dispatch('cart-updated');
    }

    public function render()
    {
        return view('livewire.product-card');
    }
}
