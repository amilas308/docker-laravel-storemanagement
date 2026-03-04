<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaction;
use App\Models\Item;
use App\Models\Department;
use App\Models\Audit;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
use PhpOffice\PhpWord\PhpWord;
use PhpOffice\PhpWord\IOFactory;
class transactionController extends Controller
{
    //
    public function index(){
        $transactions = Transaction::with(['items', 'departments'])->latest()->get();
        return view('transaction.index', compact('transactions'));
    }
    public function create(){
        $items = Item::all();
        $departments = Department::all();
        return view('transaction.create', compact('items','departments')); 
    }
    public function store(Request $request){
        $validated = $request->validate([
            'item_id' => 'required|exists:items,id',
            'department_id' => 'required|exsits:departments,id',
            'type' => 'required|in:in,out',
            'quantity' => 'required|integer|min:1'
        ]);
        $item = Item::findOrFail([$validated['item_id']]);
        if($validated['type'] == 'out'){
            if($item->quantity < $validated['quantity']){
                return back()->with('error', 'not enough stock available');
            }
            $item->quantity -= $validated['quantity'];
        } else{
            $item->quantity += $validated['qunatity'];
        }
        $item->save();
        Transaction::create($validated);
        return redirect()->route('transactions.index')->with('success', 'transaction completed successfully');
    }
}
