# 🚀 Complete E-commerce Website in Laravel 10
A full-fledged **eCommerce solution** built on **Laravel 10**, featuring a modern UI, powerful admin panel, seamless payment integration, and a user-friendly shopping experience.

---

## 🛠️ Installation Guide

### 🔹 **Step 1: Install Dependencies**
```sh
composer install --ignore-platform-reqs
npm install
```

### 🔹 **Step 2: Environment Setup**
```sh
cp .env.example .env
php artisan key:generate
```
Update `.env` with database credentials.

### 🔹 **Step 3: Database Configuration**
```sh
php artisan migrate --seed
```
Import `database/e-shop.sql` into your database manually (if needed).

### 🔹 **Step 4: Setup Storage**
```sh
php artisan storage:link
```

### 🔹 **Step 5: Run the Application**
```sh
php artisan serve
```
🔗 Open `http://localhost:8000`

### **Admin Login Credentials:**
📧 **Email:** `admin@gmail.com`  
🔑 **Password:** `1111`

---