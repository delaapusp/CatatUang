<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use Barryvdh\DomPDF\Facade\Pdf;

class ReportController extends Controller
{
    public function pdf(Request $request)
{
    $request->validate([
        'periode' => 'required|date_format:Y-m',
    ]);

    $periode = $request->periode;

    $transaksi = Transaction::with('category')
        ->where('user_id', auth()->id())
        ->whereYear('transaction_date', substr($periode, 0, 4))
        ->whereMonth('transaction_date', substr($periode, 5, 2))
        ->orderBy('transaction_date', 'asc')
        ->get();

    $totalPemasukan = $transaksi
        ->where('type', 'income')->sum('amount');

    $totalPengeluaran = $transaksi
        ->where('type', 'expense')->sum('amount');

    $saldo = $totalPemasukan - $totalPengeluaran;

    $pdf = Pdf::loadView('reports.pdf', compact(
        'transaksi',
        'totalPemasukan',
        'totalPengeluaran',
        'saldo',
        'periode'
    ))->setPaper('a4', 'landscape');

    return $pdf->download('laporan-keuangan-' . $periode . '.pdf');
}
}