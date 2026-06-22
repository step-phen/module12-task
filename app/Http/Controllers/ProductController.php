<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Imports\ProductsImport;
use App\Exports\ProductsExport;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException;

class ProductController extends Controller
{
    /**
     * Display all products in a table.
     */
    public function index()
    {
        $products = Product::latest()->get();

        return view('products.index', compact('products'));
    }

    /**
     * Handle the uploaded Excel/CSV file and store
     * the product rows into the database.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv',
        ], [
            'file.required' => 'Please choose a file to upload.',
            'file.mimes'    => 'Invalid file type. Only XLSX, XLS, or CSV files are allowed.',
        ]);

        try {
            $import = new ProductsImport;
            Excel::import($import, $request->file('file'));

            if ($import->failures()->isNotEmpty()) {
                return back()->with(
                    'warning',
                    $import->failures()->count() . ' row(s) were skipped because of invalid data.'
                );
            }

            return back()->with('success', 'Products imported successfully.');
        } catch (ValidationException $e) {
            return back()->with('error', 'Import failed: the file contains invalid data.');
        } catch (\Exception $e) {
            return back()->with('error', 'Import failed: ' . $e->getMessage());
        }
    }

    /**
     * Export all products to a downloadable CSV file.
     */
    public function export()
    {
        return Excel::download(new ProductsExport, 'products.csv');
    }
}
