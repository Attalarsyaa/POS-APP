<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\TransactionDetail;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Http\Request;
use Auth;

class TransactionController extends Controller
{
    /**
     * Display a listing of the transactions.
     */
    public function index()
    {
        $transactions = Transaction::with(['user', 'customer'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('transactions.index', compact('transactions'));
    }

    /**
     * Show the form for creating a new transaction.
     */
    public function create()
    {
        $customers = Customer::all();
        $products = Product::where('is_active', true)->get();
        
        return view('transactions.create', compact('customers', 'products'));
    }

    /**
     * Store a newly created transaction in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required|in:cash,credit_card,debit_card,check,transfer',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'discount_total' => 'nullable|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'in:draft,completed,cancelled,refunded',
        ]);

        // Calculate totals
        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $lineTotal = ($item['quantity'] * $item['price']) - ($item['discount'] ?? 0);
            $subtotal += $lineTotal;
        }

        $taxPercent = $validated['tax_percent'] ?? 0;
        $tax = ($subtotal * $taxPercent) / 100;
        $discountTotal = $validated['discount_total'] ?? 0;
        $total = $subtotal + $tax - $discountTotal;
        $amountPaid = $validated['amount_paid'];
        $change = $amountPaid - $total;

        // Create transaction
        $transaction = Transaction::create([
            'user_id' => Auth::id(),
            'customer_id' => $validated['customer_id'] ?? null,
            'transaction_number' => Transaction::generateTransactionNumber(),
            'payment_method' => $validated['payment_method'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discountTotal,
            'total' => $total,
            'amount_paid' => $amountPaid,
            'change' => $change,
            'status' => $validated['status'] ?? 'completed',
            'notes' => $validated['notes'] ?? null,
        ]);

        // Create transaction details
        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);
            $lineTotal = ($item['quantity'] * $item['price']) - ($item['discount'] ?? 0);
            
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'discount_per_item' => $item['discount'] ?? 0,
                'line_total' => $lineTotal,
            ]);

            // Update product stock
            $product->decrement('stock', $item['quantity']);
        }

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil dibuat');
    }

    /**
     * Display the specified transaction.
     */
    public function show(Transaction $transaction)
    {
        $transaction->load(['user', 'customer', 'details.product']);
        
        return view('transactions.show', compact('transaction'));
    }

    /**
     * Show the form for editing the specified transaction.
     */
    public function edit(Transaction $transaction)
    {
        if ($transaction->status !== 'draft') {
            return redirect()->route('transactions.show', $transaction)
                ->with('error', 'Hanya transaksi draft yang dapat diedit');
        }

        $transaction->load('details');
        $customers = Customer::all();
        $products = Product::where('is_active', true)->get();
        
        return view('transactions.edit', compact('transaction', 'customers', 'products'));
    }

    /**
     * Update the specified transaction in storage.
     */
    public function update(Request $request, Transaction $transaction)
    {
        if ($transaction->status !== 'draft') {
            return redirect()->route('transactions.show', $transaction)
                ->with('error', 'Hanya transaksi draft yang dapat diedit');
        }

        $validated = $request->validate([
            'customer_id' => 'nullable|exists:customers,id',
            'payment_method' => 'required|in:cash,credit_card,debit_card,check,transfer',
            'items' => 'required|array|min:1',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.discount' => 'nullable|numeric|min:0',
            'tax_percent' => 'nullable|numeric|min:0|max:100',
            'discount_total' => 'nullable|numeric|min:0',
            'amount_paid' => 'required|numeric|min:0',
            'notes' => 'nullable|string',
            'status' => 'in:draft,completed,cancelled,refunded',
        ]);

        // Restore old stock
        foreach ($transaction->details as $detail) {
            $detail->product->increment('stock', $detail->quantity);
        }

        // Calculate new totals
        $subtotal = 0;
        foreach ($validated['items'] as $item) {
            $lineTotal = ($item['quantity'] * $item['price']) - ($item['discount'] ?? 0);
            $subtotal += $lineTotal;
        }

        $taxPercent = $validated['tax_percent'] ?? 0;
        $tax = ($subtotal * $taxPercent) / 100;
        $discountTotal = $validated['discount_total'] ?? 0;
        $total = $subtotal + $tax - $discountTotal;
        $amountPaid = $validated['amount_paid'];
        $change = $amountPaid - $total;

        // Update transaction
        $transaction->update([
            'customer_id' => $validated['customer_id'] ?? null,
            'payment_method' => $validated['payment_method'],
            'subtotal' => $subtotal,
            'tax' => $tax,
            'discount' => $discountTotal,
            'total' => $total,
            'amount_paid' => $amountPaid,
            'change' => $change,
            'status' => $validated['status'] ?? 'draft',
            'notes' => $validated['notes'] ?? null,
        ]);

        // Delete old details and create new ones
        $transaction->details()->delete();
        
        foreach ($validated['items'] as $item) {
            $product = Product::find($item['product_id']);
            $lineTotal = ($item['quantity'] * $item['price']) - ($item['discount'] ?? 0);
            
            TransactionDetail::create([
                'transaction_id' => $transaction->id,
                'product_id' => $item['product_id'],
                'quantity' => $item['quantity'],
                'unit_price' => $item['price'],
                'discount_per_item' => $item['discount'] ?? 0,
                'line_total' => $lineTotal,
            ]);

            // Deduct new stock
            $product->decrement('stock', $item['quantity']);
        }

        return redirect()->route('transactions.show', $transaction)
            ->with('success', 'Transaksi berhasil diubah');
    }

    /**
     * Remove the specified transaction from storage.
     */
    public function destroy(Transaction $transaction)
    {
        // Restore stock for all items
        foreach ($transaction->details as $detail) {
            $detail->product->increment('stock', $detail->quantity);
        }

        $transaction->delete();

        return redirect()->route('transactions.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }

    /**
     * Get available stock for a product (AJAX)
     */
    public function getProductStock(Product $product)
    {
        return response()->json([
            'stock' => $product->stock,
            'price' => $product->price,
        ]);
    }
}
