<?php

namespace App\Services;

class InvoiceCalculatorService
{
    public function calculateTotals(array $items): array
    {
        $subtotal = 0.0;
        $taxTotal = 0.0;
        $processedItems = [];

        foreach ($items as $item) {
            $lineBase = round($item['quantity'] * $item['unit_price'], 2);
            $taxRate = $item['tax_rate'] ?? 0;
            $lineTax = round($lineBase * ($taxRate / 100), 2);
            $lineTotal = $lineBase + $lineTax;

            $subtotal += $lineBase;
            $taxTotal += $lineTax;

            $processedItems[] = array_merge($item, [
                'line_total' => $lineTotal,
            ]);
        }

        return [
            'subtotal' => round($subtotal, 2),
            'tax_total' => round($taxTotal, 2),
            'grand_total' => round($subtotal + $taxTotal, 2),
            'items' => $processedItems,
        ];
    }
}
