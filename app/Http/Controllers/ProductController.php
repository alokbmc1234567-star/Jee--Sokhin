<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File; // Use the Laravel File facade for better reliability

class ProductController extends Controller
{
    // 1. Show all products
    public function index()
    {
        $products = Product::all();
        return view('products.index', compact('products'));
    }

    // 2. Show Create Form
    public function create()
    {
        return view('products.create');
    }

    // 3. Store Data (Insert)
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'qty' => 'required|numeric',
            'price' => 'required|numeric',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048', // Made required for new products
        ]);

        $input = $request->all();

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $input['image'] = $imageName;
        }

        Product::create($input);
        return redirect()->route('products.index')->with('success', 'បញ្ចូលទំនិញជោគជ័យ!');
    }

    // 4. Show Edit Form
    public function edit(Product $product)
    {
        return view('products.edit', compact('product'));
    }

    // 5. Update Data
    public function update(Request $request, Product $product)
    {
        $request->validate([
            'name' => 'required',
            'category' => 'required',
            'qty' => 'required|numeric',
            'price' => 'required|numeric',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        $input = $request->all();

        if ($request->hasFile('image')) {
            // Delete OLD image using File facade
            $oldImagePath = public_path('images/' . $product->image);
            if (File::exists($oldImagePath)) {
                File::delete($oldImagePath);
            }

            // Upload NEW image
            $imageName = time() . '.' . $request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $input['image'] = $imageName;
        } else {
            // Keep existing image name if no new file is uploaded
            unset($input['image']);
        }

        $product->update($input);
        return redirect()->route('products.index')->with('success', 'កែប្រែទិន្នន័យជោគជ័យ!');
    }

    // 6. Delete Data (Destroy)
    public function destroy(Product $product)
    {
        // 1. Define the path to the image
        $imagePath = public_path('images/' . $product->image);

        // 2. Check if the file exists and delete it from the folder
        if ($product->image && File::exists($imagePath)) {
            File::delete($imagePath);
        }

        // 3. Delete the record from Database
        $product->delete();

        return redirect()->route('products.index')->with('success', 'លុបទំនិញជោគជ័យ!');
    }
}
