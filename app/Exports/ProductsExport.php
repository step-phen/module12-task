<?php

namespace App\Exports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

/**
 * Handles exporting all products to an Excel/CSV file
 * with proper column headers.
 */
class ProductsExport implements FromCollection, WithHeadings, WithMapping
{
    /**
     * The data source for the export.
     */
    public function collection()
    {
        return Product::latest()->get();
    }

    /**
     * Column headers for the exported file.
     */
    public function headings(): array
    {
        return ['ID', 'Product Name', 'Category', 'Price', 'Quantity'];
    }

    /**
     * Map each Product model to a row of exported data.
     */
    public function map($product): array
    {
        return [
            $product->id,
            $product->product_name,
            $product->category,
            $product->price,
            $product->quantity,
        ];
    }
}
