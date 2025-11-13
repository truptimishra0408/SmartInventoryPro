<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\MaterialTransaction;
use Illuminate\Http\Request;

class TransactionController extends Controller
{
    // Show form to record inward/outward transaction
    public function showTransactionForm()
    {
        $categories = Category::orderBy('name')->get();
        return view('transactions.create', compact('categories'));
    }

    // Save new transaction (inward/outward) with validation
    public function saveNewTransaction(Request $request)
    {
        $validated = $request->validate([
            'material_id'       => 'required|exists:materials,id',
            'transaction_date'  => 'required|date',
            'quantity'          => 'required|numeric|regex:/^-?\d+(\.\d{1,2})?$/', // Allow negative
        ]);

        MaterialTransaction::create($validated);

        return redirect()->route('materials.list')->with('success', 'Transaction recorded.');
    }
}