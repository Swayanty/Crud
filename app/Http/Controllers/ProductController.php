<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
class ProductController extends Controller
{
    public function index(Request $request){
        $products = Product::all();
        return view('index', compact('products'));
    }

    public function addview(Request $request) {
        return view('add');
    }

public function createData(Request $request) {
    $request->validate([
        'name' => 'required',
        'price' => 'required',
        'sizes' => 'required|array',
        'image' => 'required|file|mimes:jpg,png,jpeg|max:10240',
        'description' => 'required',
    ]);

    $product = new Product;
    $product->name = $request->name;
    $product->price = $request->price;
    $product->description = $request->description; // <--- this was missing
    $product->sizes = json_encode($request->sizes);

    if ($request->hasFile('image')) {
        $file = $request->file('image');
        $name = time() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('/uploads');
        $file->move($destinationPath, $name);
        $product->image = $name;
    }

    $product->save();

    return redirect()->route('products.index')->with('success', 'Product created successfully');
}
    public function editview(Request $request, $id) {
        $product = product::find($id);
        return view('edit', compact('product'));
    }


    public function update(Request $request, $id){
        $request->validate([
        'name' => 'required',
        'price' => 'required',
        'sizes' => 'required|array',
        'image' => 'required|file|mimes:jpg,png,jpeg|max:10240',
        'description' => 'required',
        ]);

        $product = Product::find($id);
            $product->name = $request->name;
            $product->price = $request->price;
            $product->description = $request->description; // <--- this was missing
            $product->sizes = json_encode($request->sizes);

            if($request->hasFile('image')) {
                $existingImagePath = public_path('uploads/' . $product->image);
                 if (is_file($existingImagePath)) {
            unlink($existingImagePath);  // Delete the existing image file
        }

        $file = $request->file('image');
        $image = $file->getClientOriginalName();
        $name = time() . '.' . $file->getClientOriginalExtension();
        $destinationPath = public_path('/uploads');
        $imagePath = $destinationPath . "/" . $name;
        
        // Move the uploaded file
        $file->move($destinationPath, $name);

        // Update the image path in the database
        $product->image = $name;
            
    }
        $product->save();

    return redirect()->route('products.index')->with('success', 'Product created successfully');

    }

        public function destroy(Request $request, $id) {
        $product = product::find($id);
        $product->delete();
        return redirect()->route('products.index')->with('success', 'product deleted successfully');
    }

}
