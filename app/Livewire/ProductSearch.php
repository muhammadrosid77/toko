<?php

namespace App\Livewire;

use App\Models\Product;
use Livewire\Component;
use Livewire\Attributes\On;

class ProductSearch extends Component
{
    public $search = '';
    public $products = [];

    #[On('updated-search')]
    public function updateSearch()
    {
        if (strlen($this->search) > 0) {
            $this->products = Product::where('is_active', true)
                ->where(function ($query) {
                    $query->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('description', 'like', '%' . $this->search . '%');
                })
                ->limit(10)
                ->get();
        } else {
            $this->products = [];
        }
    }

    public function render()
    {
        return view('livewire.product-search');
    }
}
