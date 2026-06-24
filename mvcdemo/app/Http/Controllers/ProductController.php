<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product; 

class ProductController extends Controller
{
    //
        public function index(){
        $products=Product::all();
       $data= compact('products');
        return view('index')->with($data);
    }
    //form
    public function create(){
        return view('create');
    }

    public function submit(){
        $product=new Product();
        $product->products_name=request('name');
        $product->products_description=request('description');
        $product->save();
        return redirect('/products')->with('message', 'Form submitted successfully!');

    }
        public function edit($id){
        $product=Product::find($id);
        $data=compact('product');
        return view('edit')->with($data);
    }
   
    public function update(Request $request,$id){
        $product=Product::findOrFail($id);
        $product->update($request->all());
        return redirect()->route('products');

    }
 public function delete($id){
        $product=Product::findOrFail($id);
        $product->delete();
        return redirect()->route('products');

    }
}
