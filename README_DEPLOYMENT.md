# Sawah - Travel Guide Application

## About
Sawah is a Laravel-based travel guide application that allows users to browse trips, destinations, and travel recommendations. The application includes user authentication, trip booking requests, messaging system, and admin panel for managing content.

## Features
- User registration and authentication
- Browse travel destinations and trips
- Request trip bookings
- Travel recommendations
- Contact messaging system
- Admin panel for content management
- Responsive Arabic interface

## Requirements
- PHP 8.2 or higher
- Composer
- Node.js and npm
- SQLite (included with PHP)

## Installation

### Quick Setup
1. Extract the project files
2. Navigate to the project directory
3. Run the deployment script:
   ```bash
   ./deploy.sh
   ```

### Manual Setup
1. Install PHP dependencies:
   ```bash
   composer install
   ```

2. Install Node.js dependencies:
   ```bash
   npm install
   ```

3. Build assets:
   ```bash
   npm run build
   ```

4. Copy environment file:
   ```bash
   cp .env.example .env
   ```

5. Generate application key:
   ```bash
   php artisan key:generate
   ```

6. Create SQLite database:
   ```bash
   touch database/database.sqlite
   ```

7. Run migrations:
   ```bash
   php artisan migrate
   ```

## Running the Application

### Development Server
```bash
php artisan serve
```
The application will be available at http://localhost:8000

### Production Deployment
For production deployment, configure a web server (Apache/Nginx) to serve the application from the `public` directory.

## Default Admin Account
To create an admin account, use the following command:
```bash
php artisan tinker
```
Then run:
```php
$user = new App\Models\User();
$user->name = 'Admin';
$user->email = 'admin@sawah.com';
$user->password = Hash::make('password');
$user->role = 'admin';
$user->save();
```

## Project Structure
- `app/` - Application logic (Controllers, Models, Middleware)
- `resources/views/` - Blade templates
- `routes/web.php` - Web routes
- `database/migrations/` - Database schema
- `public/` - Public assets and entry point

## Key Features Implemented
1. **Authentication System** - Login, registration, logout
2. **Trip Management** - Browse and request trips
3. **Destination Management** - Travel destinations catalog
4. **Recommendations** - Travel tips and recommendations
5. **Messaging System** - Contact form and admin replies
6. **Admin Panel** - Complete content management system

## Technologies Used
- Laravel 12.x
- PHP 8.2+
- SQLite Database
- Bootstrap CSS Framework
- Vite for asset compilation
- Arabic RTL Support

## License
This project is open-sourced software licensed under the MIT license.

