<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Item;
use App\Models\Audit;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
class transactionController extends Controller
{
    //
    public function store(Request $request)
    {
        //
        $request->validate([
            'item_id' => 'required',
            'quantity' => 'required|integer|min:1',
            'type' => 'required|in:in,out',
        ]);

        $item = Item::findOrFail($request->item_id);

        if ($request->type === 'out' && $item->quantity < $request->quantity) {
            return back()->withErrors('Not enough stock');
        }

        // Update stock
        $item->quantity += $request->type === 'in'
            ? $request->quantity
            : -$request->quantity;

        $item->save();

        $transaction = Transaction::create($request->all());
            Audit::create([
            'user_id' => FacadesAuth::id(),
            'action' => 'Created transaction',
            'model_type' => 'Transaction',
            'model_id' => $transaction->id
        ]);
        return back()->with('success', 'Transaction recorded');
    }
    public function monthlyReport(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;

        $transactions = Transaction::with(['item', 'department'])
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->latest()
            ->get();

        return view('reports.monthly', compact('transactions', 'month', 'year'));
    }
    public function exportWord(Request $request)
    {
        $month = $request->month ?? now()->month;
        $year = $request->year ?? now()->year;

        $transactions = Transaction::with(['item','department'])
            ->whereMonth('created_at', $month)
            ->whereYear('created_at', $year)
            ->get();

        $phpWord = new PhpWord();
        $section = $phpWord->addSection();

        $section->addText("Monthly Store Report - $month/$year");

        foreach ($transactions as $trx) {
            $section->addText(
                $trx->created_at->format('d-m-Y') .
                " | " .
                $trx->item->name .
                " | " .
                ($trx->department->name ?? '-') .
                " | " .
                strtoupper($trx->type) .
                " | Qty: " .
                $trx->quantity
            );
        }

        $fileName = "Monthly_Report_$month"."_$year.docx";

        $objWriter = IOFactory::createWriter($phpWord, 'Word2007');
        $tempFile = tempnam(sys_get_temp_dir(), 'report');
        $objWriter->save($tempFile);

        return response()->download($tempFile, $fileName);
    }

}
