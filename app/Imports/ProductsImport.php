<?php

namespace App\Imports;

use App\Models\Product;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnFailure;
use Maatwebsite\Excel\Concerns\SkipsFailures;

/**
 * Handles importing product rows from an uploaded
 * Excel/CSV file into the products table.
 *
 * Expected column headers in the file: product_name, category, price, quantity
 */
class ProductsImport implements ToModel, WithHeadingRow, WithValidation, SkipsOnFailure
{
    use SkipsFailures;

    /**
     * Map a single spreadsheet row to a Product model.
     */
    public function model(array $row)
    {
        return new Product([
            'product_name' => $row['product_name'],
            'category'     => $row['category'] ?? null,
            'price'        => $row['price'],
            'quantity'     => $row['quantity'],
        ]);
    }

    /**
     * Validation rules applied to every imported row.
     * Rows that fail are skipped (not inserted) and
     * collected in $import->failures().
     */
    public function rules(): array
    {
        return [
            'product_name' => 'required|string|max:255',
            'price'        => 'required|numeric|min:0',
            'quantity'     => 'required|integer|min:0',
        ];
    }

    public function customValidationMessages(): array
    {
        return [
            'product_name.required' => 'Product name is required.',
            'price.required'        => 'Price is required.',
            'price.numeric'         => 'Price must be a number.',
            'quantity.required'     => 'Quantity is required.',
            'quantity.integer'      => 'Quantity must be a whole number.',
        ];
    }
}
