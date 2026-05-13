<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Expense;
use Illuminate\Http\Request;

class ExpenseController extends Controller
{
    public function index(){
      $expenses=  Expense::get();
      return view('admin.expense.index',compact('expenses'));
    }
    public function approve($id,Request $request){
      $expense=  Expense::find($id);
      $expense->status ="approve";
      $expense->save();
      return redirect()->back()->with('success','Expense Approved successfully');
    }

     public function reject($id,Request $request){
      $expense=  Expense::find($id);
      $expense->status ="reject";
      $expense->save();
      return redirect()->back()->with('success','Expense Rejected successfully');
    }
}
