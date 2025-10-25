<x-filament-page>
    <h1 class="text-2xl font-bold mb-4">Purchase Report</h1>

    <div class="grid grid-cols-2 gap-4">
        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-2">Daily Purchases</h2>
            <p class="text-3xl">{{ $this->dailyPurchases }}</p>
        </div>

        <div class="bg-white p-4 rounded-lg shadow">
            <h2 class="text-xl font-bold mb-2">Monthly Purchases</h2>
            <p class="text-3xl">{{ $this->monthlyPurchases }}</p>
        </div>
    </div>
</x-filament-page>