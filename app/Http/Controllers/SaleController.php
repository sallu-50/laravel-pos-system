<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class SaleController extends Controller
{
    public function invoice(Sale $sale)
    {
        $pdf = Pdf::loadView('invoice', compact('sale'));
        return $pdf->download('invoice-' . $sale->id . '.pdf');
    }
}
