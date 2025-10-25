<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\SaleItem;
use App\Models\PurchaseItem;
use Carbon\Carbon;

class ProfitLossReport extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-currency-dollar';

    protected static string $view = 'filament.pages.profit-loss-report';

    protected static ?string $title = 'Profit/Loss Report';

    public $totalProfit = 0;

    public function mount(): void
    {
        $saleItems = SaleItem::all();
        $totalProfit = 0;

        foreach ($saleItems as $saleItem) {
            $purchaseItem = PurchaseItem::where('product_id', $saleItem->product_id)
                                        ->orderBy('created_at', 'asc') // Assuming FIFO for simplicity
                                        ->first();

            if ($purchaseItem) {
                $profitPerUnit = $saleItem->unit_price - $purchaseItem->unit_price;
                $totalProfit += $profitPerUnit * $saleItem->quantity;
            }
        }

        $this->totalProfit = $totalProfit;
    }
}
