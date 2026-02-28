<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\StockAdjustment;
use Illuminate\Http\Request;
use Auth;

class StockController extends Controller
{
    /**
     * Display stock dashboard and levels
     */
    public function dashboard()
    {
        // Products with low stock
        $lowStockProducts = Product::whereRaw('stock <= reorder_level')
            ->where('is_active', true)
            ->orderBy('stock')
            ->paginate(10);

        // All products sorted by stock
        $products = Product::where('is_active', true)
            ->orderBy('stock')
            ->paginate(15);

        // Total stock value
        $totalStockValue = Product::selectRaw('SUM(stock * price) as value')->value('value') ?? 0;

        // Stock adjustments history
        $recentAdjustments = StockAdjustment::with('product', 'user')
            ->orderBy('created_at', 'desc')
            ->limit(20)
            ->get();

        return view('stock.dashboard', compact('lowStockProducts', 'products', 'totalStockValue', 'recentAdjustments'));
    }

    /**
     * Show form for stock adjustment
     */
    public function adjust()
    {
        $products = Product::where('is_active', true)->get();
        
        return view('stock.adjust', compact('products'));
    }

    /**
     * Store stock adjustment
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1',
            'reason' => 'required|string|max:255',
            'notes' => 'nullable|string',
            'reference_number' => 'nullable|string|max:100',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        // Validate stock out doesn't exceed available stock
        if ($validated['type'] === 'out' && $validated['quantity'] > $product->stock) {
            return back()->with('error', 'Stok keluar melebihi stok tersedia');
        }

        // Create adjustment record
        StockAdjustment::create([
            'product_id' => $validated['product_id'],
            'user_id' => Auth::id(),
            'type' => $validated['type'],
            'quantity' => $validated['quantity'],
            'reason' => $validated['reason'],
            'notes' => $validated['notes'],
            'reference_number' => $validated['reference_number'],
        ]);

        // Update product stock
        if ($validated['type'] === 'in') {
            $product->increment('stock', $validated['quantity']);
        } else {
            $product->decrement('stock', $validated['quantity']);
        }

        return redirect()->route('stock.dashboard')
            ->with('success', 'Penyesuaian stok berhasil dilakukan');
    }

    /**
     * Show stock adjustment history
     */
    public function history()
    {
        $adjustments = StockAdjustment::with('product', 'user')
            ->orderBy('created_at', 'desc')
            ->paginate(25);

        return view('stock.history', compact('adjustments'));
    }

    /**
     * Show detail stock by product
     */
    public function productDetail(Product $product)
    {
        $product->load('category');
        
        $adjustments = StockAdjustment::where('product_id', $product->id)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->paginate(20);

        return view('stock.product-detail', compact('product', 'adjustments'));
    }

    /**
     * Export stock levels to CSV
     */
    public function exportCSV()
    {
        $products = Product::with('category')
            ->where('is_active', true)
            ->get();

        $filename = 'laporan-stok-' . now()->format('Y-m-d-His') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Header
        fputcsv($output, ['Produk', 'Kategori', 'SKU', 'Stok', 'Level Pemesanan', 'Status', 'Harga Unit', 'Nilai Stok']);

        // Data
        foreach ($products as $product) {
            $status = $product->stock <= $product->reorder_level ? 'Kritis/Minim' : 'Normal';
            fputcsv($output, [
                $product->name,
                $product->category->name,
                $product->sku,
                $product->stock,
                $product->reorder_level,
                $status,
                $product->price,
                $product->stock * $product->price,
            ]);
        }

        fclose($output);
        exit;
    }
}
