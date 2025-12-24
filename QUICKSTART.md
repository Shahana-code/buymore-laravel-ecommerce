# 🚀 Quick Start Guide - BuyMore Platform

## Step-by-Step Setup (5 minutes)

### 1️⃣ Create Database (1 min)
Open phpMyAdmin and run:
```sql
CREATE DATABASE buymore;
```

### 2️⃣ Install Dependencies (2 min)
```bash
cd C:\Users\Admin\.gemini\antigravity\scratch\BuyMore
composer install
npm install
```

### 3️⃣ Setup Database (1 min)
```bash
php artisan migrate
php artisan storage:link
```

### 4️⃣ Build Frontend (1 min)
```bash
npm run dev
```
Keep this running in one terminal.

### 5️⃣ Start Server (in new terminal)
```bash
php artisan serve
```

### 6️⃣ Visit Application
Open browser: **http://127.0.0.1:8000**

---

## 🎯 First Steps After Setup

### Create Admin Account
```bash
php artisan tinker
```
Then run:
```php
\App\Models\User::create([
    'name' => 'Admin',
    'email' => 'admin@buymore.com',
    'password' => bcrypt('password'),
    'role' => 'admin'
]);
exit
```

### Create Sample Categories
```bash
php artisan tinker
```
```php
\App\Models\Category::create(['name' => 'Electronics']);
\App\Models\Category::create(['name' => 'Fashion']);
\App\Models\Category::create(['name' => 'Home & Garden']);
exit
```

### Create Vendor Account
1. Register a new user at `/register`
2. Login and note the user ID
3. Run in tinker:
```php
\App\Models\Vendor::create([
    'user_id' => 2, // Replace with actual user ID
    'shop_name' => 'My Test Shop',
    'status' => 'pending',
    'commission_rate' => 10
]);
exit
```

### Approve Vendor (as Admin)
1. Login as admin (admin@buymore.com / password)
2. Go to `/admin/dashboard`
3. Click "Approve" on pending vendor

### Add Products (as Vendor)
1. Login as vendor
2. Go to `/vendor/dashboard`
3. Click "Add New Product"
4. Fill form and upload image

---

## 🔑 Test Accounts

After setup, you'll have:

**Admin**
- Email: admin@buymore.com
- Password: password
- Access: Full system control

**Vendor** (after registration & approval)
- Access: Product management, dashboard

**Customer** (any registered user)
- Access: Shopping, cart, orders

---

## 📍 Important URLs

| Page | URL | Access |
|------|-----|--------|
| Home | `/` | Public |
| Products | `/products` | Public |
| Login | `/login` | Public |
| Register | `/register` | Public |
| Cart | `/cart` | Customer |
| Orders | `/orders` | Customer |
| Vendor Dashboard | `/vendor/dashboard` | Vendor |
| Admin Dashboard | `/admin/dashboard` | Admin |

---

## ⚡ Common Commands

```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Reset database
php artisan migrate:fresh

# Generate new app key
php artisan key:generate

# Create symbolic link for storage
php artisan storage:link

# Run development server
php artisan serve

# Build assets
npm run dev        # Development
npm run build      # Production
```

---

## 🐛 Troubleshooting

**Issue: "No application encryption key"**
```bash
php artisan key:generate
```

**Issue: Images not showing**
```bash
php artisan storage:link
```

**Issue: Migration errors**
```bash
php artisan migrate:fresh
```

**Issue: Styles not loading**
```bash
npm run dev
```

---

## 📱 Testing the Platform

1. **As Customer:**
   - Browse products
   - Add to cart
   - Checkout
   - View orders

2. **As Vendor:**
   - Add products
   - Upload images
   - View dashboard

3. **As Admin:**
   - Approve vendors
   - Manage categories
   - View statistics

---

## 🎉 You're All Set!

The BuyMore platform is now running. Explore the features and customize as needed!

For detailed documentation, see `README.md`
For implementation details, see `IMPLEMENTATION.md`
