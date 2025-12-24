# BuyMore – Multi-Vendor E-Commerce Platform

A full-featured multi-vendor e-commerce platform built with Laravel 9, MySQL, and Tailwind CSS.

## 🚀 Features

### Customer Features
- ✅ Browse products with search and category filters
- ✅ Product details with images and reviews
- ✅ Shopping cart with quantity management
- ✅ Secure checkout process (COD payment)
- ✅ Order history and tracking
- ✅ User authentication (Login/Register)
- ✅ Wishlist functionality (coming soon)

### Vendor Features
- ✅ Vendor dashboard with sales overview
- ✅ Product management (Add/Edit/Delete)
- ✅ Product image upload
- ✅ Inventory tracking
- ✅ Order management
- ✅ Earnings and payout tracking (coming soon)
- ✅ Shop profile customization

### Admin Features
- ✅ Admin dashboard with statistics
- ✅ Vendor approval system
- ✅ Category management
- ✅ Product moderation
- ✅ User management
- ✅ Commission and coupon management (coming soon)
- ✅ Reports and analytics (coming soon)

## 📋 Prerequisites

- PHP 8.0+
- Composer
- Node.js & npm
- MySQL Database
- phpMyAdmin (optional but recommended)

## 🛠️ Installation & Setup

### 1. Database Setup
Open **phpMyAdmin** and create a new database:
```sql
CREATE DATABASE buymore;
```

### 2. Environment Configuration
The `.env` file is already configured with:
- App Name: BuyMore
- Database: buymore
- Database User: root (change if needed)

### 3. Install Dependencies
```bash
# Install PHP dependencies
composer install

# Install Node dependencies
npm install
```

### 4. Run Migrations
Create all database tables:
```bash
php artisan migrate
```

### 5. Create Storage Link
Link storage for product images:
```bash
php artisan storage:link
```

### 6. Build Frontend Assets
```bash
# Development mode (with hot reload)
npm run dev

# Or build for production
npm run build
```

### 7. Start the Application
```bash
php artisan serve
```

Visit: **http://127.0.0.1:8000**

## 📊 Database Schema

The platform includes 14 tables:
- **users** - User accounts (customers, vendors, admin)
- **vendors** - Vendor shop information
- **categories** - Product categories (hierarchical)
- **products** - Product listings
- **product_images** - Product images
- **carts** - Shopping carts
- **cart_items** - Cart contents
- **orders** - Customer orders
- **order_items** - Order line items
- **payments** - Payment records
- **reviews** - Product reviews
- **coupons** - Discount coupons
- **commissions** - Vendor commissions
- **payouts** - Vendor payouts

See `database/schema.sql` for detailed structure.

## 👥 User Roles

### Customer (Default)
- Browse and purchase products
- Manage cart and orders
- Leave reviews

### Vendor
- Requires admin approval
- Manage own products
- View sales and earnings

### Admin
- Full system access
- Approve vendors
- Manage categories
- Moderate content

## 🎨 Frontend Technologies

- **HTML5** - Semantic markup
- **CSS3** - Modern styling
- **Tailwind CSS** - Utility-first framework
- **JavaScript (ES6)** - Interactive features
- **Blade Templates** - Laravel templating
- **Responsive Design** - Mobile-friendly

## 🔧 Backend Technologies

- **PHP 8.0+** - Server-side language
- **Laravel 9** - PHP framework
- **MySQL** - Database
- **Eloquent ORM** - Database abstraction
- **Laravel Breeze** - Authentication scaffolding
- **RESTful APIs** - API architecture

## 🔐 Security Features

- ✅ Password hashing (bcrypt)
- ✅ CSRF protection
- ✅ SQL injection prevention (Eloquent)
- ✅ Role-based access control
- ✅ Prepared statements
- ✅ XSS protection

## 📁 Project Structure

```
BuyMore/
├── app/
│   ├── Http/Controllers/     # Application controllers
│   └── Models/               # Eloquent models
├── database/
│   ├── migrations/           # Database migrations
│   └── schema.sql           # Database reference
├── resources/
│   └── views/               # Blade templates
│       ├── home.blade.php
│       ├── products/
│       ├── cart/
│       ├── orders/
│       ├── vendor/
│       └── admin/
├── routes/
│   └── web.php              # Application routes
└── public/
    └── storage/             # Uploaded images
```

## 🚦 Routes

### Public Routes
- `/` - Home page
- `/products` - Product listing
- `/products/{id}` - Product details

### Customer Routes (Auth Required)
- `/cart` - Shopping cart
- `/checkout` - Checkout process
- `/orders` - Order history

### Vendor Routes
- `/vendor/dashboard` - Vendor dashboard
- `/vendor/products` - Manage products
- `/vendor/products/create` - Add new product

### Admin Routes
- `/admin/dashboard` - Admin dashboard
- `/admin/categories` - Manage categories
- `/admin/vendor/{id}/approve` - Approve vendor

## 🎯 Next Steps

1. **Payment Integration**
   - Add Stripe/PayPal gateway
   - Implement payment verification

2. **Email Notifications**
   - Order confirmations
   - Vendor approval notifications
   - Password reset emails

3. **Advanced Features**
   - Product reviews and ratings
   - Wishlist functionality
   - Advanced search filters
   - Vendor analytics
   - Commission calculations
   - Payout management

4. **Performance Optimization**
   - Image optimization
   - Caching implementation
   - Database indexing

## 📝 Creating Test Data

### Create Admin User
```bash
php artisan tinker
```
```php
User::create([
    'name' => 'Admin',
    'email' => 'admin@buymore.com',
    'password' => bcrypt('password'),
    'role' => 'admin'
]);
```

### Create Sample Categories
```php
Category::create(['name' => 'Electronics']);
Category::create(['name' => 'Fashion']);
Category::create(['name' => 'Home & Garden']);
```

## 🐛 Troubleshooting

### Migration Issues
```bash
php artisan migrate:fresh
```

### Cache Issues
```bash
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Permission Issues (Linux/Mac)
```bash
chmod -R 775 storage bootstrap/cache
```

## 📄 License

This project is open-source and available for educational purposes.

## 🤝 Contributing

Contributions, issues, and feature requests are welcome!

## 📧 Support

For support, email support@buymore.com or open an issue in the repository.

---

**Built with ❤️ using Laravel & Tailwind CSS**
