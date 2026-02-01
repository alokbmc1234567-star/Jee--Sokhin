<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use File; // សម្រាប់ប្រើមុខងារលុបរូបភាពចេញពី Folder

class ProductController extends Controller
{
   // ១. បង្ហាញបញ្ជីទំនិញទាំងអស់
public function index()
{
    $products = Product::all(); // ទាញយកទិន្នន័យទាំងអស់ពី Database
    return view('products.index', compact('products')); // បញ្ជូនទៅកាន់ view
}

    // 2. បង្ហាញ Form សម្រាប់បញ្ចូលទំនិញថ្មី
    public function create()
    {
        return view('products.create');
    }

    // 3. រក្សាទុកទិន្នន័យ (Insert)
    public function store(Request $request)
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
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $input['image'] = $imageName;
        }

        Product::create($input);
        return redirect()->route('products.index')->with('success', 'បញ្ចូលទំនិញជោគជ័យ!');
    }

// ១. បង្ហាញ Form កែប្រែ
public function edit(Product $product)
{
    return view('products.edit', compact('product'));
}

// ២. ធ្វើបច្ចុប្បន្នភាពទិន្នន័យ (Update)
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

    // ត្រួតពិនិត្យថា តើមានការប្តូររូបភាពថ្មីដែរឬទេ?
    if ($request->hasFile('image')) {

        // លុបរូបភាពចាស់ចេញពី Folder 'public/images' (ប្រសិនបើមាន)
        if ($product->image && file_exists(public_path('images/' . $product->image))) {
            unlink(public_path('images/' . $product->image));
        }

        // Upload រូបភាពថ្មីចូល
        $imageName = time() . '.' . $request->image->extension();
        $request->image->move(public_path('images'), $imageName);
        $input['image'] = $imageName;
    } else {
        // បើមិនមានការប្តូររូបភាពទេ រក្សាឈ្មោះរូបភាពដដែល
        unset($input['image']);
    }

    $product->update($input);
    return redirect()->route('products.index')->with('success', 'កែប្រែទិន្នន័យជោគជ័យ!');
}

   // ២. លុបទិន្នន័យ
public function destroy(Product $product)
{
    // លុបរូបភាពចេញពី Folder ក្នុងម៉ាស៊ីនមុននឹងលុបទិន្នន័យក្នុង DB
    if ($product->image && file_exists(public_path('images/' . $product->image))) {
        unlink(public_path('images/' . $product->image));
    }

    $product->delete(); // លុបចេញពី Database
    return redirect()->route('products.index')->with('success', 'លុបទំនិញជោគជ័យ!');
}
}
