<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Product;

class AdminProductSearch extends Component
{
    use WithPagination;

    public $query = '';
    protected $paginationTheme = 'bootstrap';

    protected $listeners = ['productDeleted' => '$refresh'];

    public function updatingQuery()
    {
        $this->resetPage();
    }

    public function deleteProduct($id)
    {
        $product = Product::find($id);
        if ($product) {
            // delete image file if exists
            if ($product->image) {
                try {
                    \Illuminate\Support\Facades\Storage::disk('public')->delete($product->image);
                } catch (\Exception $e) {
                    // ignore
                }
            }

            $product->delete();
            session()->flash('success', 'Product deleted successfully');
            $this->emit('productDeleted');
        }
    }

    public function render()
    {
        $products = Product::with('category')
            ->when($this->query, fn($q) => $q->where('name', 'like', "%{$this->query}%"))
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('livewire.admin-product-search', compact('products'));
    }
}
