<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // Use File for simple local file ops
use Illuminate\Support\Carbon; // Used for the submission timestamp

class ProductController extends Controller
{
    // Path to the JSON file
    private $filePath = 'submissions.json';

    // --- Helper function to read and decode JSON data ---
    private function getProducts()
    {
        if (!File::exists(storage_path('app/' . $this->filePath))) {
            return [];
        }
        $json = File::get(storage_path('app/' . $this->filePath));
        return json_decode($json, true) ?? [];
    }

    // 1. Display the main view
    public function index()
    {
        // The index view just loads the HTML structure. Data is loaded via AJAX.
        return view('product-form');
    }

    // 2. Handle AJAX submission (Save to JSON)
    public function store(Request $request)
    {
        // Simple Validation
        $request->validate([
            'product_name' => 'required|string|max:255',
            'quantity' => 'required|integer|min:1',
            'price_per_item' => 'required|numeric|min:0.01',
        ]);

        // Get existing products
        $products = $this->getProducts();

        // Calculate Total Value
        $totalValue = $request->quantity * $request->price_per_item;

        // New product data
        $newProduct = [
            'name' => $request->product_name,
            'quantity' => (int)$request->quantity,
            'price' => (float)$request->price_per_item,
            'datetime_submitted' => Carbon::now()->toDateTimeString(),
            'total_value' => round($totalValue, 2)
        ];

        // Add new product to array
        $products[] = $newProduct;

        // Save back to JSON file
        File::put(storage_path('app/' . $this->filePath), json_encode($products, JSON_PRETTY_PRINT));

        // Return the full updated data set to the frontend
        return response()->json($products);
    }

    // 3. Fetch data for table display (used by AJAX)
    public function getData()
    {
        $products = $this->getProducts();
        
        // Calculate the Grand Total Value for the summary row
        $grandTotal = array_sum(array_column($products, 'total_value'));

        return response()->json([
            'products' => $products,
            'grand_total' => round($grandTotal, 2)
        ]);
    }
}