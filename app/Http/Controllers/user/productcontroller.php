<?php

namespace App\Http\Controllers\user;
use App\Models\product;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class productcontroller extends Controller
{
    public function addproductinfo(){
        return view('users.add-product-info');
    }

    public function product_catalog(){
        $product=product::all();
        return view('users.product-catalog',compact('product'));
    }

    public function updateproducts($id){
        $product=product::find($id);
        return view('users.update-product-info',compact('product'));
    }

    public function insertproductinfo(Request $data){
        $product=new product();
        $product->Produktnavn=$data->input('Produktnavn');
        $product->Produktnavns=$data->input('Produktnavns');
        $product->Pris=$data->input('Pris');
        $product->Før_Pris=$data->input('Før_Pris');
        $product->Lager=$data->input('Lager');
        $product->Beskrivelse=$data->input('Beskrivelse');
        $product->SKU=$data->input('SKU');
        $product->Produktvægt=$data->input('Produktvægt');
        $product->URL=$data->input('URL');
        $product->Variant=$data->input('Variant');
        $product->image=$data->file('image')->getClientOriginalName();
        $data->file('image')->move('user/uploads/',$product->image);
        $product->checkbox=$data->input('checkbox');
        $product->Tilføj_Søgeord=$data->input('Tilføj_Søgeord');
        $product->save();
        return redirect('/product-catalog');
    }

    public function deleteproduct($id){
        $productid=product::find($id);
        $productid->delete();
        return redirect()->back();
    }

    public function updateproductinfo(Request $data){
        $product = product::find($data->input('id'));
        $product->Produktnavn=$data->input('Produktnavn');
        $product->Produktnavns=$data->input('Produktnavns');
        $product->Pris=$data->input('Pris');
        $product->Før_Pris=$data->input('Før_Pris');
        $product->Lager=$data->input('Lager');
        $product->Beskrivelse=$data->input('Beskrivelse');
        $product->SKU=$data->input('SKU');
        $product->Produktvægt=$data->input('Produktvægt');
        $product->URL=$data->input('URL');
        $product->Variant=$data->input('Variant');
        if($data->hasFile('image')) {
        $product->image=$data->file('image')->getClientOriginalName();
        $data->file('image')->move('user/uploads/',$product->image);
    }
        $product->checkbox=$data->input('checkbox');
        $product->Tilføj_Søgeord=$data->input('Tilføj_Søgeord');
        $product->save();
        return redirect('/product-catalog');
    }
    
}