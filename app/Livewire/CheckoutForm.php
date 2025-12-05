<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\CartItem;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class CheckoutForm extends Component
{
    public $name = '';
    public $email = '';
    public $address = '';
    public $city = '';
    public $state = '';
    public $zip = '';
    public $cardNumber = '';
    public $cardExpiry = '';
    public $cardCvc = '';
    public $total = 0;
    public $processing = false;
    public $message = '';

    public function mount()
    {
        if (Auth::check() && Auth::user()) {
            $user = Auth::user();
            $this->name = $user->name ?? '';
            $this->email = $user->email ?? '';
            $this->calculateTotal();
        }
    }

    public function calculateTotal()
    {
        $this->total = CartItem::where('user_id', Auth::id())
            ->with('product')
            ->get()
            ->sum(function ($item) {
                return $item->product->price * $item->quantity;
            });
    }

    public function submit()
    {
        $this->processing = true;

        $this->validate([
            'name' => 'required|string',
            'email' => 'required|email',
            'address' => 'required|string',
            'city' => 'required|string',
            'state' => 'required|string',
            'zip' => 'required|string',
            'cardNumber' => 'required',
            'cardExpiry' => 'required|regex:/^\d{2}\/\d{2}$/',
            'cardCvc' => 'required|regex:/^\d{3,4}$/',
        ]);

        try {
            // Simulasi pembayaran (tidak perlu API key Stripe)
            // Untuk testing, semua pembayaran dianggap berhasil
            sleep(1); // Simulasi processing time
            
            $mockChargeId = 'ch_' . strtoupper(substr(md5(time()), 0, 24));

            // Create order
            $order = Order::create([
                'user_id' => Auth::id(),
                'order_number' => 'ORD-' . Str::random(10),
                'total_amount' => $this->total,
                'payment_method' => 'stripe',
                'stripe_payment_id' => $mockChargeId,
                'payment_status' => 'completed',
                'shipping_address' => json_encode([
                    'name' => $this->name,
                    'address' => $this->address,
                    'city' => $this->city,
                    'state' => $this->state,
                    'zip' => $this->zip,
                ]),
                'status' => 'processing',
            ]);

            // Create order items from cart
            $cartItems = CartItem::where('user_id', Auth::id())->with('product')->get();
            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item->product_id,
                    'quantity' => $item->quantity,
                    'price' => $item->product->price,
                    'total' => $item->product->price * $item->quantity,
                ]);

                // Update product stock
                $item->product->decrement('stock', $item->quantity);
            }

            // Clear cart
            CartItem::where('user_id', Auth::id())->delete();

            $this->message = 'Order placed successfully!';
            
            // Dispatch event dengan order ID untuk redirect via JavaScript
            $this->dispatch('checkout-success', orderId: $order->id);
            
            $this->processing = false;
        } catch (\Exception $e) {
            $this->message = 'Payment failed: ' . $e->getMessage();
            $this->processing = false;
        }
    }

    public function render()
    {
        return view('livewire.checkout-form');
    }
}
