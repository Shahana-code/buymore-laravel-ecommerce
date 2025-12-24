<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use App\Models\Vendor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VendorController extends Controller
{
    public function dashboard()
    {
        $vendor = Vendor::where('user_id', Auth::id())->firstOrFail();
        // Simple stats
        $productsCount = $vendor->products()->count();
        // $ordersCount = ... (logic via order items)
        
        return view('vendor.dashboard', compact('vendor', 'productsCount'));
    }

    public function products()
    {
        $vendor = Vendor::where('user_id', Auth::id())->firstOrFail();
        $products = $vendor->products()->latest()->paginate(10);
        return view('vendor.products.index', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::whereNotNull('parent_id')->get(); // Subcategories ideally
        if($categories->isEmpty()) {
             $categories = Category::all();
        }
        return view('vendor.products.create', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'category_id' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'description' => 'required',
            'image' => 'nullable|image', 
        ]);

        $vendor = Vendor::where('user_id', Auth::id())->firstOrFail();

        $product = Product::create([
            'vendor_id' => $vendor->id,
            'category_id' => $request->category_id,
            'name' => $request->name,
            'price' => $request->price,
            'stock' => $request->stock,
            'description' => $request->description,
            'status' => 'active' // Auto active for simplicity
        ]);

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('products', 'public');
            ProductImage::create([
                'product_id' => $product->id,
                'image_path' => $path
            ]);
        }

        return redirect()->route('vendor.products')->with('success', 'Product created!');
    }
}
