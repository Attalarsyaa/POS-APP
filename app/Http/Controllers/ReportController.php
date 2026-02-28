<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Models\Product;
use App\Models\TransactionDetail;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    /**
     * Show sales report dashboard
     */
    public function index(Request $request)
    {
        $dateFrom = $request->query('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->query('date_to', now()->endOfDay()->format('Y-m-d'));

        // Parse dates
        $dateFromCarbon = Carbon::createFromFormat('Y-m-d', $dateFrom)->startOfDay();
        $dateToCarbon = Carbon::createFromFormat('Y-m-d', $dateTo)->endOfDay();

        // Daily Sales Data
        $dailySales = Transaction::selectRaw('DATE(created_at) as date, COUNT(*) as transactions, SUM(total) as revenue')
            ->whereBetween('created_at', [$dateFromCarbon, $dateToCarbon])
            ->where('status', 'completed')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Total Sales
        $totalSales = Transaction::whereBetween('created_at', [$dateFromCarbon, $dateToCarbon])
            ->where('status', 'completed')
            ->sum('total');

        $totalTransactions = Transaction::whereBetween('created_at', [$dateFromCarbon, $dateToCarbon])
            ->where('status', 'completed')
            ->count();

        $totalTax = Transaction::whereBetween('created_at', [$dateFromCarbon, $dateToCarbon])
            ->where('status', 'completed')
            ->sum('tax');

        $totalDiscount = Transaction::whereBetween('created_at', [$dateFromCarbon, $dateToCarbon])
            ->where('status', 'completed')
            ->sum('discount');

        // Top Products
        $topProducts = TransactionDetail::selectRaw('products.name, COUNT(transaction_details.id) as quantity_sold, SUM(transaction_details.line_total) as total_revenue')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.created_at', [$dateFromCarbon, $dateToCarbon])
            ->where('transactions.status', 'completed')
            ->groupBy('transaction_details.product_id', 'products.name')
            ->orderByDesc('total_revenue')
            ->limit(10)
            ->get();

        // Payment Methods
        $paymentMethods = Transaction::selectRaw('payment_method, COUNT(*) as count, SUM(total) as amount')
            ->whereBetween('created_at', [$dateFromCarbon, $dateToCarbon])
            ->where('status', 'completed')
            ->groupBy('payment_method')
            ->orderByDesc('amount')
            ->get();

        // Sales by Category
        $salesByCategory = TransactionDetail::selectRaw('categories.name, COUNT(transaction_details.id) as quantity, SUM(transaction_details.line_total) as total')
            ->join('products', 'transaction_details.product_id', '=', 'products.id')
            ->join('categories', 'products.category_id', '=', 'categories.id')
            ->join('transactions', 'transaction_details.transaction_id', '=', 'transactions.id')
            ->whereBetween('transactions.created_at', [$dateFromCarbon, $dateToCarbon])
            ->where('transactions.status', 'completed')
            ->groupBy('categories.id', 'categories.name')
            ->orderByDesc('total')
            ->get();

        // Hourly Distribution
        $hourlyDistribution = Transaction::selectRaw("DATE_FORMAT(created_at, '%H:00') as hour, COUNT(*) as transactions, SUM(total) as revenue")
            ->whereBetween('created_at', [$dateFromCarbon, $dateToCarbon])
            ->where('status', 'completed')
            ->groupBy('hour')
            ->orderBy('hour')
            ->get();

        return view('reports.sales-report', compact(
            'dateFrom',
            'dateTo',
            'totalSales',
            'totalTransactions',
            'totalTax',
            'totalDiscount',
            'dailySales',
            'topProducts',
            'paymentMethods',
            'salesByCategory',
            'hourlyDistribution'
        ));
    }

    /**
     * Export report to CSV
     */
    public function exportCSV(Request $request)
    {
        $dateFrom = $request->query('date_from', now()->startOfMonth()->format('Y-m-d'));
        $dateTo = $request->query('date_to', now()->endOfDay()->format('Y-m-d'));

        $dateFromCarbon = Carbon::createFromFormat('Y-m-d', $dateFrom)->startOfDay();
        $dateToCarbon = Carbon::createFromFormat('Y-m-d', $dateTo)->endOfDay();

        $transactions = Transaction::with(['customer', 'user', 'details.product'])
            ->whereBetween('created_at', [$dateFromCarbon, $dateToCarbon])
            ->where('status', 'completed')
            ->get();

        $filename = 'laporan-penjualan-' . now()->format('Y-m-d-His') . '.csv';
        
        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');

        $output = fopen('php://output', 'w');

        // Header
        fputcsv($output, ['No. Transaksi', 'Tanggal', 'Kasir', 'Pelanggan', 'Total', 'Metode Bayar', 'Status']);

        // Data
        foreach ($transactions as $transaction) {
            fputcsv($output, [
                $transaction->transaction_number,
                $transaction->created_at->format('d/m/Y H:i'),
                $transaction->user->name,
                $transaction->customer->name ?? 'Walk-in',
                $transaction->total,
                $transaction->payment_method,
                $transaction->status,
            ]);
        }

        fclose($output);
        exit;
    }
}
