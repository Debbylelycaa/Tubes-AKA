<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Services\AnalysisService;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\TransactionsImport;

class AnalysisController extends Controller
{
    protected $service;

    public function __construct(AnalysisService $service) {
        $this->service = $service;
    }

    public function index() {
        return view('shopping.index');
    }

    public function upload(Request $request) {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:10240',
        ], [
            'file.required' => 'Pilih file CSV.',
            'file.mimes' => 'Format file harus .csv atau .txt.',
            'file.max' => 'Ukuran file maksimal 10MB.'
        ]);

        try {
            Transaction::truncate();
            Excel::import(new TransactionsImport, $request->file('file'));
            return redirect()->route('shopping.result');
        } catch (\Exception $e) {
            return back()->with('error', 'Isi file tidak sesuai format atau kosong.');
        }
    }

    public function showResult() {
        $transactions = Transaction::all()->toArray();
        $n = count($transactions);

        if ($n === 0) {
            return redirect()->route('shopping.index')
                ->with('error', 'Data tidak ditemukan! Pastikan file CSV Anda memiliki isi transaksi.');
        }

        $iterative = $this->service->analyzeIterative($transactions);
        $recursive = $this->service->analyzeRecursive($transactions);

        error_log("=== HASIL ANALISIS EFISIENSI (N=$n) ===");
        error_log("Iteratif: " . number_format($iterative['time'] * 1000, 4) . " ms");
        error_log("Rekursif: " . number_format($recursive['time'] * 1000, 4) . " ms");
        error_log("========================================");

        arsort($iterative['data']);
        $topCategories = array_slice($iterative['data'], 0, 5);

        return view('shopping.result', [
            'polaData' => $iterative['data'],
            'topCategories' => $topCategories,
            'n' => $n
        ]);
    }

    public function downloadTemplate() {
        $callback = function() {
            $file = fopen('php://output', 'w');
            fputcsv($file, [
                'transaction_id', 'user_id', 'product', 'category',
                'quantity', 'price', 'is_promo', 'transaction_time'
            ]);
            fputcsv($file, ['TX001', 'USR01', 'Sepatu Nike', 'Fashion', '1', '1200000', 'true', now()]);
            fclose($file);
        };
        return response()->stream($callback, 200, [
            "Content-type" => "text/csv",
            "Content-Disposition" => "attachment; filename=template_belanja_promo.csv"
        ]);
    }
}
