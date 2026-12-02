<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Transaction;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    /**
     * Halaman Laporan Penjualan Bulanan & Stok Buku (Admin).
     */
    public function index(Request $request)
    {
        $month = (int) $request->input('month', (int) date('m'));
        $year = (int) $request->input('year', (int) date('Y'));

        $monthlyQuery = Transaction::query()
            ->whereYear('tanggal_transaksi', $year)
            ->whereMonth('tanggal_transaksi', $month);

        $monthlyTransactions = (clone $monthlyQuery)
            ->with(['user', 'items.book.category'])
            ->latest('tanggal_transaksi')
            ->latest('id')
            ->paginate(15, ['*'], 'transactions_page')
            ->withQueryString();

        $booksInventory = Book::with('category')
            ->withCount('carts')
            ->withSum(['transactionItems as terjual_count' => function ($q): void {
                $q->whereHas('transaction', fn ($tq) => $tq->where('status', '!=', Transaction::STATUS_DIBATALKAN));
            }], 'jumlah')
            ->orderBy('stok')
            ->orderBy('id')
            ->paginate(15, ['*'], 'books_page')
            ->withQueryString();

        $summary = [
            'total_transaksi_bulan_ini' => (clone $monthlyQuery)->count(),
            'transaksi_selesai_bulan_ini' => (clone $monthlyQuery)
                ->where('status', Transaction::STATUS_SELESAI)
                ->count(),
            'buku_terjual_bulan_ini' => (int) (clone $monthlyQuery)
                ->where('status', '!=', Transaction::STATUS_DIBATALKAN)
                ->sum('total_item'),
            'pendapatan_bulan_ini' => (int) (clone $monthlyQuery)
                ->where('status', '!=', Transaction::STATUS_DIBATALKAN)
                ->sum('total_harga'),
            'total_kategori' => Category::count(),
        ];

        return view('admin.reports.index', compact(
            'month',
            'year',
            'monthlyTransactions',
            'booksInventory',
            'summary'
        ));
    }
}
