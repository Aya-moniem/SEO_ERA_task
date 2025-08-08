# Laravel Posts API & Admin Panel

## Description
This Laravel project allows users to register and log in using  email and password, create posts with title, description, and contact phone number, and view posts from other users. It includes a JWT-based API and an Admin Panel (built with AdminLTE) for managing users and posts.

## Features
- User registration with mobile number, email, username, and password
- JWT authentication for secure API access
- CRUD operations for users and posts via Admin Panel
- Authenticated users can create posts with a description limit of 2 KB
- Paginated listing of posts with description limited to 512 characters
- Dashboard showing statistics like total users, total posts, total admins, and recent posts
- Laravel Telescope installed for logging all actions and errors

## Requirements
- PHP >= 8.1
- Composer
- MySQL or any supported database
- Laravel 12.x
  
 ## Installation

1. Clone the repository:
   git clone https://github.com/Aya-moniem/SEO_ERA_task
   cd SEO_ERA_task
2. Install dependencies:
   composer install
3. Set up environment variables:
    Copy .env.example to .env
    Update database credentials and other config values as needed
4. Generate application key:
   php artisan key:generate
5. Run migrations and seeders (or run the custom install command if available):
  php artisan migrate --seed
  or
  php artisan app:install-project
6. Start the development server:
   php artisan serve
## Postman Collection
Download Postman Collection:  (https://drive.google.com/file/d/1XcU_HbhqM_MS0C7zkfu4H4XCJ1kfarSA/view?usp=sharing)

## Database Dump
You can import the database from an SQL file located in: 
https://drive.google.com/file/d/1x9smgxxgqrUMBkge_QPHXXSYieI7iNJV/view?usp=sharing

## How to Access the Admin Dashboard
1. Log in using the admin credentials at:  
   `http://localhost:8000/admin/login`
   email: admin@gmail.com
   password: 12345678
2. After successful login, you will be redirected to the admin dashboard at:  
   `http://localhost:8000/dashboard`
3. From the dashboard, you can manage users and posts with full CRUD operations.


