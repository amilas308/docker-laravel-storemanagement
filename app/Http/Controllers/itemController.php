<?php

namespace App\Http\Controllers;

use App\Models\Audit;
use Illuminate\Http\Request;
use App\Models\Item;
use  App\Models\Department;
use Illuminate\Container\Attributes\Auth;
use Illuminate\Support\Facades\Auth as FacadesAuth;
class itemController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $items = Item::latest()->get();
        $departments = Department::all();
        return view('items.index', compact('items','departments'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
        $departments = Department::all();
        return view('items.create', compact('departments'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
         $request->validate([
            'name' => 'required',
            'code' => 'required|unique:items',
            'quantity' => 'required|integer',
            'department_id' => 'required|exists:departments,id',
            'description' => 'nullable|string',
        ]);

        Item::create($request->all());
        Audit::create([
            'user_id' => FacadesAuth::id(),
            'action' => 'Created item',
            'model_type' => Item::class,
            'model_id' => Item::latest()->first()->id,
        ]); 
        return back()->with('success', 'Item created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
