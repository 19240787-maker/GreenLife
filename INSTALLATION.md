# GreenLife Plant Shop - Installation Guide

## Prerequisites

- PHP 8.2 or higher
- Composer
- Node.js & NPM
- SQLite (default) or MySQL/PostgreSQL

## Installation Steps

### 1. Clone or Setup Project

The project is already set up in your current directory.

### 2. Install Dependencies

```bash
# Install PHP dependencies
composer install

# Install JavaScript dependencies
npm install
```

### 3. Environment Configuration

```bash
# Copy environment file (if not exists)
copy .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database Setup

The project is configured to use SQLite by default. The database file should already exist at `database/database.sqlite`.

```bash
# Run migrations
php artisan migrate

# Seed the database with sample data
php artisan db:seed
```

### 5. Storage Link

```bash
# Create symbolic link for storage
php artisan storage:link
```

### 6. Build Assets

```bash
# Build frontend assets
npm run build

# Or for development with hot reload
npm run dev
```

### 7. Start Development Server

```bash
# Start Laravel development server
php artisan serve
```

Visit `http://localhost:8000` in your browser.

## Default Admin Credentials

- **Email:** admin@greenlife.com
- **Password:** password

## Project Structure

```
greenlife/
├── app/
│   ├── Http/Controllers/
│   │   ├── Admin/          # Admin panel controllers
│   │   └── ...             # Frontend controllers
│   └── Models/             # Eloquent models
├── database/
│   ├── migrations/         # Database migrations
│   └── seeders/           # Database seeders
├── resources/
│   └── views/
│       ├── admin/         # Admin panel views
│       ├── frontend/      # Frontend views
│       └── layouts/       # Layout templates
└── routes/
    └── web.php            # Application routes
```

## Features

### Frontend
- Landing page with hero section
- Product listing with filters
- Product detail pages
- Service pages
- About us page
- Contact form
- Service request form

### Admin Panel
- Dashboard with statistics
- Product management (CRUD)
- Category management (CRUD)
- Service management (CRUD)
- Gallery management (CRUD)
- Order management
- Service request management

## Database Schema

### Main Tables
- `users` - User accounts
- `roles` - User roles
- `permissions` - User permissions
- `categories` - Product categories
- `products` - Plant products
- `product_images` - Product images
- `services` - Installation services
- `service_requests` - Service inquiries
- `orders` - Customer orders
- `order_items` - Order line items
- `galleries` - Portfolio images
- `contacts` - Contact form submissions

## Customization

### Colors
The project uses a nature-themed color palette defined in Tailwind config:
- `nature-green`: #2ecc71
- `dark-green`: #145a32
- `earth-brown`: #7a5f36

### Adding Products
1. Login to admin panel at `/admin/dashboard`
2. Navigate to Products > Add Product
3. Fill in product details
4. Upload images (optional)

### Managing Services
1. Go to Services in admin panel
2. Create/edit service packages
3. Add portfolio images in Gallery section

## Troubleshooting

### Database Issues
```bash
# Reset database
php artisan migrate:fresh --seed
```

### Permission Issues
```bash
# Fix storage permissions (Linux/Mac)
chmod -R 775 storage bootstrap/cache

# Windows - run as administrator
```

### Asset Issues
```bash
# Clear cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear

# Rebuild assets
npm run build
```

## Production Deployment

1. Set `APP_ENV=production` in `.env`
2. Set `APP_DEBUG=false`
3. Configure proper database credentials
4. Run `composer install --optimize-autoloader --no-dev`
5. Run `npm run build`
6. Run `php artisan config:cache`
7. Run `php artisan route:cache`
8. Run `php artisan view:cache`
9. Set proper file permissions
10. Configure web server (Apache/Nginx)

## Support

For issues or questions, please refer to the Laravel documentation:
- https://laravel.com/docs
