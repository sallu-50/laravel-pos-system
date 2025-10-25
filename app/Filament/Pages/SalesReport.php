<?php

namespace App\Filament\Pages;

use Filament\Pages\Page;
use App\Models\Sale;
use Carbon\Carbon;

class SalesReport extends Page
{
    protected static ?string $navigationIcon = 'heroicon-o-chart-bar';

    protected static string $view = 'filament.pages.sales-report';

    protected static ?string $title = 'Sales Report';

    public $dailySales = [];
    public $monthlySales = [];

    public function mount(): void
    {
        $this->dailySales = Sale::whereDate('sale_date', Carbon::today())
                                ->sum('total_amount');

        $this->monthlySales = Sale::whereMonth('sale_date', Carbon::now()->month)
                                  ->whereYear('sale_date', Carbon::now()->year)
                                  ->sum('total_amount');
    }
}
