<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\User;
use App\Models\Vendor;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $usersCount = User::count();
        $vendorsCount = Vendor::count();
        $pendingVendors = Vendor::where('status', 'pending')->get();
        return view('admin.dashboard', compact('usersCount', 'vendorsCount', 'pendingVendors'));
    }

    public function approveVendor($id)
    {
        $vendor = Vendor::findOrFail($id);
        $vendor->update(['status' => 'approved']);
        return redirect()->back()->with('success', 'Vendor approved.');
    }

    public function categories()
    {
        $categories = Category::with('parent')->get();
        return view('admin.categories.index', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        Category::create($request->all());
        return redirect()->back()->with('success', 'Category added.');
    }
}
