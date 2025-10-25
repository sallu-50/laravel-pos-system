<x-filament-page>
    <h1 class="text-2xl font-bold mb-4">Sales Report</h1>

    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-2">Daily Sales</h2>
            <p class="text-3xl">{{ $this->dailySales }}</p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-2">Monthly Sales</h2>
            <p class="text-3xl">{{ $this->monthlySales }}</p>
        </div>
    </div>
</x-filament-page>