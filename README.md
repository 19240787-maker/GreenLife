# 🌿 GreenLife - Plant Shop & Installation Services

A modern, clean Laravel e-commerce application for selling plants and offering installation services with a nature-themed design.

## ✨ Features

### 🛒 **E-commerce Functionality**
- **Product Catalog** - Browse plants by categories with detailed information
- **Shopping Cart** - Add, update, remove items with real-time cart count
- **Multiple Payment Methods** - Credit Card, PayPal, Bank Transfer
- **Order Management** - Complete order processing and tracking
- **Email Receipts** - Automatic professional receipts sent to customers

### 🏢 **Service Booking**
- **Installation Services** - Office and residential plant installation
- **Service Requests** - Customer inquiry system for installations
- **Portfolio Gallery** - Showcase of past installation work

### 👨‍💼 **Admin Dashboard**
- **Order Management** - View, update order status with automatic email notifications
- **Product Management** - CRUD operations for plants and categories
- **Service Management** - Handle installation service requests
- **Gallery Management** - Manage portfolio images
- **Dashboard Analytics** - Sales overview and recent activity

### 📧 **Email System**
- **Order Receipts** - Sent immediately after purchase
- **Status Updates** - Automatic notifications when order status changes
- **Professional Templates** - Branded HTML emails with plant care tips

## 🚀 Quick Start

### **Installation**
```bash
# Install dependencies
composer install

# Set up environment
cp .env.example .env
php artisan key:generate

# Set up database
php artisan migrate
php artisan db:seed

# Start the server
php artisan serve
```

### **Email Configuration**
Update your `.env` file with Gmail SMTP settings:
```env
MAIL_MAILER=smtp
MAIL_HOST=smtp.gmail.com
MAIL_PORT=587
MAIL_USERNAME=your-email@gmail.com
MAIL_PASSWORD=your-app-password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS="your-email@gmail.com"
MAIL_FROM_NAME="GreenLife Plant Shop"
```

## 🎯 Usage

### **Customer Experience**
1. **Browse Products** - Visit `/products` to see available plants
2. **Add to Cart** - Select quantity and add plants to cart
3. **Checkout** - Choose payment method and complete purchase
4. **Receive Receipt** - Get immediate email confirmation
5. **Track Order** - Receive status updates via email

### **Admin Management**
1. **Login** - Access admin panel at `/admin/dashboard`
2. **Manage Orders** - Update order status (triggers automatic emails)
3. **Manage Products** - Add/edit plants and categories
4. **Handle Services** - Process installation requests

## 🛠️ Technical Stack

- **Framework:** Laravel 11
- **Database:** SQLite (easily configurable for MySQL/PostgreSQL)
- **Frontend:** Tailwind CSS via CDN
- **Email:** SMTP (Gmail recommended)
- **Authentication:** Laravel built-in
- **File Storage:** Local storage

## 📱 Payment Methods

### **Credit Card**
- Full validation and immediate processing
- Secure form with card details

### **PayPal**
- Ready for PayPal integration
- Streamlined checkout process

### **Bank Transfer**
- Complete bank account details provided
- Order created with pending status until payment confirmed

## 🎨 Design Features

- **Nature Theme** - Green color palette with plant-focused design
- **Responsive Design** - Works on desktop, tablet, and mobile
- **Professional UI** - Clean, modern interface
- **Accessibility** - Proper form labels and semantic HTML

## 📊 Database Schema

**Core Tables:**
- `products` - Plant inventory with categories
- `orders` & `order_items` - E-commerce order system
- `services` & `service_requests` - Installation service system
- `galleries` - Portfolio image management
- `users` & `roles` - Authentication and authorization

## 🔧 Configuration

### **Environment Variables**
- `DB_CONNECTION=sqlite` - Database configuration
- `MAIL_*` - Email settings for receipts and notifications
- `APP_URL` - Application URL for email links

### **Key Features Enabled**
- ✅ Shopping cart with session storage
- ✅ Multiple payment method support
- ✅ Automatic email notifications
- ✅ Admin order management
- ✅ Real-time cart count updates
- ✅ Professional email templates

## 📞 Support

For questions or issues:
- Check the application logs in `storage/logs/laravel.log`
- Ensure email configuration is correct for notifications
- Verify database migrations are complete

---

**GreenLife - Bringing nature to your space with quality plants and professional service.**
