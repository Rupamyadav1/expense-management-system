<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(){
       $expenses= Expense::get();
       return view('expense.index',compact('expenses'));
    }

    public function create(){
      $categories=  Category::get();
      return view('expense.create',compact('categories'));
    }

    public function store(Request $request)
{
    $request->validate([
        'title' => 'required|string|max:255',
        'amount' => 'required|numeric',
        'category_id' => 'required|exists:categories,id',
        'date' => 'required|date',
        'description' => 'nullable|string',
    ]);

    $receiptPath = null;

    // Upload Receipt
    if ($request->hasFile('receipt')) {

        $receiptPath = $request->file('receipt')
                               ->store('receipts', 'public');
    }

    Expense::create([
        'title' => $request->title,
        'amount' => $request->amount,
        'category_id' => $request->category_id,
        'user_id' => auth()->id(),
        'expense_date' => $request->date,
        'description' => $request->description,
        'receipt' => $receiptPath,
    ]);

    return redirect()
            ->route('expense.index')
            ->with('success', 'Expense Created Successfully');
}
}
