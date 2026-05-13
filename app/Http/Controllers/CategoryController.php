<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index(){
         $categories= Category::get();
        return view('admin.category.index',compact('categories'));
    }

    public function show(){
       $categories= Category::get();
        return view('admin.category.index',compact('categories'));
    }

    public function create(){
        return view('admin.category.create');
    }

    public function store(Request $request){
        $request->validate([
            'name'=>'required'
        ]);
      $category=new  Category;
      $category->name=$request->name;
      $category->save();

      return redirect()->route('category.index')->with('success','Category created successfully');

    }

    public function edit(Request $request ,$id){
      $category=  Category::find($id);
      return view('admin.category.edit',compact('category'));
    }
    public function update(Request $request,$id){
        $request->validate([
            'name'=>'required',

        ]);
       $category= Category::find($id);
       $category->name=$request->name;
       $category->save();
       return redirect()->route('category.index')->with('success','Category updated successfully');


        
    }

    public function destroy($id){
      $category=  Category::find($id);
      $category->delete();
      return redirect()->route('category.index')->with('success','Category deleted successfully');

    }

}
