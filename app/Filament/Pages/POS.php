<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;

class POS extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-calculator';

    protected static string $view = 'filament.pages.pos';

    protected static ?string $title = 'Point of Sale';

    public $products = [];
    public $cart = [];
    public $total = 0;
    public $customer_id;
    public $payment_method;
    public $search = '';

    public function mount(): void
    {
        $this->products = \App\Models\Product::all();
    }

    public function updatedSearch(): void
    {
        $this->products = \App\Models\Product::where('name', 'like', '%' . $this->search . '%')
                                            ->orWhere('barcode', 'like', '%' . $this->search . '%')
                                            ->get();
    }

    public function addToCart(int $productId): void
    {
        $product = \App\Models\Product::find($productId);

        if (!$product) {
            return;
        }

        if (isset($this->cart[$productId])) {
            $this->cart[$productId]['quantity']++;
        } else {
            $this->cart[$productId] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => $product->price,
                'quantity' => 1,
            ];
        }

        $this->calculateTotal();
    }

    public function calculateTotal(): void
    {
        $this->total = 0;
        foreach ($this->cart as $item) {
            $this->total += $item['price'] * $item['quantity'];
        }
    }
}
