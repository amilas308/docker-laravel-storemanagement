<?php

use App\Http\Controllers\departmentController;
use App\Http\Controllers\itemController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\transactionController;
use Illuminate\Support\Facades\Route;
use PhpOffice\PhpWord\PhpWord;
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');
Route::middleware(['auth', 'verified'])->group(function() {
    Route::resource('departments', departmentController::class);
    Route::resource('items', itemController::class);
    Route::post('transactions', [transactionController::class, 'store'])->name('transactions.store');
    Route::get('reports/monthly', [transactionController::class, 'monthlyReport'])->name('reports.monthly');
    Route::get('reports/monthly/download', [transactionController::class, 'downloadReport'])->name('reports.download');
});
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
// $phpWord = new \PhpOffice\PhpWord\PhpWord();
// // Add sections, tables and data here
// $objWriter = \PhpOffice\PhpWord\IOFactory::createWriter($phpWord, 'Word2007');
// $objWriter->save('Monthly_Report.docx');
