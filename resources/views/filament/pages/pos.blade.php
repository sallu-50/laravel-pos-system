<x-filament-page>
    <div class="flex h-full">
        <!-- Product Search and List -->
        <div class="w-2/3 p-4">
            <input type="text" wire:model.live="search" placeholder="Search products by name or barcode..." class="w-full p-2 border rounded-lg mb-4">

            <div class="grid grid-cols-3 gap-4">
                @foreach ($products as $product)
                    <div class="border rounded-lg p-4 cursor-pointer" wire:click="addToCart({{ $product->id }})">
                        <h3 class="font-bold">{{ $product->name }}</h3>
                        <p>{{ $product->price }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Cart and Payment -->
        <div class="w-1/3 p-4 border-l">
            <h2 class="text-xl font-bold mb-4">Cart</h2>
            <ul>
                @foreach ($cart as $item)
                    <li class="flex justify-between items-center mb-2">
                        <span>{{ $item['name'] }} ({{ $item['quantity'] }})</span>
                        <span>{{ $item['price'] * $item['quantity'] }}</span>
                    </li>
                @endforeach
            </ul>
            <div class="border-t mt-4 pt-4">
                <p class="flex justify-between font-bold">Total: <span>{{ $total }}</span></p>
            </div>

            <button class="w-full bg-blue-500 text-white p-2 rounded-lg mt-4">Process Payment</button>
        </div>
    </div>
</x-filament-page>