<?php

namespace App\Http\Controllers;
use App\Models\product;
use Illuminate\Http\Request;

class productcontroller extends Controller
{
    public function product(){
        $products=product::all();
        return view('users.product',compact('products'));
    }
    public function add_product(){
        return view('users.add_product');
    }
    // insert data into database
    public function insertproduct(Request $data){
    $product = new product(); //database may table ka name hota hy is may new kay bad
    $product->heading=$data->input('heading');    
    $product->price=$data->input('price');
    // save image/file name into database
    $product->image=$data->file('image')->getClientOriginalName();
    //uploade file code into uploade folders jo public kay andar hy
    $data->file('image')->move('admin/uploads/',$product->image);
    $product->save();
    return redirect('/product');
  }


  // delete data id kay through
  public function deleteproduct($id){
    $productid=product::find($id);
    $productid->delete();
    return redirect()->back();
}


 // find id record in database
 public function update_product($id){
    $product=product::find($id);
   return view('users.update_product',compact('product'));
  }
  
  // update record id jo id a rahi hy
  public function updateproduct(Request $data){
    $product = product::find($data->input('id'));
    $product->heading = $data->input('heading');    
    $product->price = $data->input('price');
    
    // Check if an image is uploaded
    if($data->hasFile('image')) {
        // If image is uploaded, update image and move to upload folder
        $product->image = $data->file('image')->getClientOriginalName();
        $data->file('image')->move('admin/uploads/', $product->image);
    }
    // Save the product
    $product->save();
    return redirect('/product');
}
}