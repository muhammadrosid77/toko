<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class AdminProductForm extends Component
{
    use WithFileUploads;

    public $productId;
    public $name;
    public $description;
    public $price;
    public $stock;
    public $category_id;
    public $image; // for upload
    public $existingImage; // path of existing image
    public $categories = [];

    public function mount($productId = null)
    {
        $this->productId = $productId;
        $this->categories = Category::all();

        if ($this->productId) {
            $product = Product::find($this->productId);
            if ($product) {
                $this->name = $product->name;
                $this->description = $product->description;
                $this->price = $product->price;
                $this->stock = $product->stock;
                $this->category_id = $product->category_id;
                $this->existingImage = $product->image;
            }
        }
    }

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'price' => 'required|numeric|min:0',
            'stock' => 'required|integer|min:0',
            'category_id' => 'required|exists:categories,id',
            'image' => 'nullable|image|max:2048',
        ];
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
            'category_id' => $this->category_id,
            'slug' => Str::slug($this->name) . '-' . Str::random(6),
        ];

        if ($this->productId) {
            $product = Product::find($this->productId);
            if (!$product) {
                session()->flash('error', 'Product not found');
                return redirect()->route('admin.products');
            }

            // image handling
            if ($this->image) {
                if ($product->image) {
                    Storage::disk('public')->delete($product->image);
                }
                $path = $this->image->store('products', 'public');
                $data['image'] = $path;
            }

            $product->update($data);
            session()->flash('success', 'Product updated successfully');
            return redirect()->route('admin.products');
        }

        // create
        if ($this->image) {
            $path = $this->image->store('products', 'public');
            $data['image'] = $path;
        }

        Product::create($data);
        session()->flash('success', 'Product created successfully');
        return redirect()->route('admin.products');
    }

    public function render()
    {
        return view('livewire.admin-product-form');
    }
}
