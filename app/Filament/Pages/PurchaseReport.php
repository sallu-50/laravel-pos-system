<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Purchase;
use Carbon\Carbon;

class PurchaseReport extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-pie';

    protected static string $view = 'filament.pages.purchase-report';

    protected static ?string $title = 'Purchase Report';

    public $dailyPurchases = [];
    public $monthlyPurchases = [];

    public function mount(): void
    {
        $this->dailyPurchases = Purchase::whereDate('purchase_date', Carbon::today())
                                    ->sum('total_amount');

        $this->monthlyPurchases = Purchase::whereMonth('purchase_date', Carbon::now()->month)
                                      ->whereYear('purchase_date', Carbon::now()->year)
                                      ->sum('total_amount');
    }
}
