<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Category;
use App\Models\Vendor;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. Create Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@buymore.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 2. Create Vendor
        $vendorUser = User::create([
            'name' => 'John Vendor',
            'email' => 'vendor@buymore.com',
            'password' => Hash::make('password'),
            'role' => 'vendor',
        ]);

        $vendor = Vendor::create([
            'user_id' => $vendorUser->id,
            'shop_name' => 'Tech Haven',
            'status' => 'approved',
            'commission_rate' => 10.00,
        ]);

        // 3. Create Categories
        $electronics = Category::create(['name' => 'Electronics']);
        $fashion = Category::create(['name' => 'Fashion']);
        
        $phones = Category::create(['name' => 'Smartphones', 'parent_id' => $electronics->id]);
        $laptops = Category::create(['name' => 'Laptops', 'parent_id' => $electronics->id]);

        // 4. Create Products
        Product::create([
            'vendor_id' => $vendor->id,
            'category_id' => $phones->id,
            'name' => 'iPhone 15 Pro',
            'price' => 999.99,
            'stock' => 50,
            'description' => 'Experience the power of the new iPhone 15 Pro with a titanium design.',
            'status' => 'active',
        ]);

        Product::create([
            'vendor_id' => $vendor->id,
            'category_id' => $laptops->id,
            'name' => 'MacBook Air M2',
            'price' => 1199.00,
            'stock' => 30,
            'description' => 'The thinnest, lightest notebook, completely transformed by the Apple M2 chip.',
            'status' => 'active',
        ]);

        Product::create([
            'vendor_id' => $vendor->id,
            'category_id' => $fashion->id,
            'name' => 'Premium Cotton T-Shirt',
            'price' => 29.99,
            'stock' => 100,
            'description' => 'Soft, breathable 100% organic cotton t-shirt.',
            'status' => 'active',
        ]);
    }
}
