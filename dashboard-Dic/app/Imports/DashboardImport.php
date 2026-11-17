<?php

namespace App\Imports;

use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class DashboardImport implements WithMultipleSheets
{
    public function sheets(): array
    {
        return [
            'Sales Budget' => new SalesBudgetImport(),
            'Order'       => new OrderImport(),
            'Delivery'    => new DeliveryImport(),
            'Stock'       => new StockImport(),
            'Production'  => new ProductionImport(),
            'Expense'     => new ExpanseImport(),
        ];
    }
}
