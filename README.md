# Property Search Application

A modern property search application built with Laravel 12 (PHP 8.4) and Vue.js 3, featuring a powerful search API and responsive frontend interface.

## 🚀 Features

-   **Advanced Property Search API** - Search properties by name, bedrooms, bathrooms, storeys, garages, and price range
-   **Vue.js Frontend** - Reactive search form with real-time results
-   **Element Plus UI** - Beautiful, modern interface components
-   **Responsive Design** - Works perfectly on desktop and mobile devices
-   **CSV Data Import** - Automatic data seeding from CSV files
-   **RESTful API** - Clean JSON responses for all search operations

## 🛠️ Tech Stack

-   **Backend**: Laravel 12 (PHP 8.4)
-   **Frontend**: Vue.js 3 + Element Plus
-   **Database**: SQLite
-   **Build Tool**: Vite
-   **Styling**: Tailwind CSS + Element Plus

## 📋 Requirements

-   PHP 8.4+
-   Composer
-   Node.js 18+
-   NPM

## 🚀 Quick Start

### 1. Clone the repository

```bash
git clone <repository-url>
cd property-search
```

### 2. Install dependencies

```bash
# Install PHP dependencies
composer install

# Install Node.js dependencies
npm install
```

### 3. Environment setup

```bash
# Copy environment file
cp .env.example .env

# Generate application key
php artisan key:generate
```

### 4. Database setup

```bash
# Run migrations
php artisan migrate

# Seed the database with property data
php artisan db:seed
```

### 5. Build frontend assets

```bash
npm run build
```

### 6. Start the development server

```bash
# Option 1: Simple Laravel server
php artisan serve

# Option 2: Full development environment (recommended)
composer run dev
```

**Option 2** starts:

-   Laravel server (http://localhost:8000)
-   Vite dev server (http://localhost:5173)
-   Queue worker
-   Log tailing

Visit `http://localhost:8000` to see the application.

## 🔍 API Usage

### Search Properties

```
GET /api/properties/search
```

**Query Parameters:**

-   `name` (string) - Property name (partial match)
-   `bedrooms` (integer) - Number of bedrooms (exact match)
-   `bathrooms` (integer) - Number of bathrooms (exact match)
-   `storeys` (integer) - Number of storeys (exact match)
-   `garages` (integer) - Number of garages (exact match)
-   `price_min` (integer) - Minimum price
-   `price_max` (integer) - Maximum price

**Example:**

```
GET /api/properties/search?bedrooms=4&bathrooms=2&price_min=300000&price_max=500000
```

**Response:**

```json
{
    "success": true,
    "data": [
        {
            "id": 1,
            "name": "The Victoria",
            "price": 374662,
            "bedrooms": 4,
            "bathrooms": 2,
            "storeys": 2,
            "garages": 2,
            "created_at": "2025-10-20T14:54:31.000000Z",
            "updated_at": "2025-10-20T14:54:31.000000Z"
        }
    ],
    "count": 1
}
```

## 🧪 Testing

### Test the API

```bash
# Test basic search
curl "http://localhost:8000/api/properties/search"

# Test with parameters
curl "http://localhost:8000/api/properties/search?bedrooms=4&bathrooms=2"
```

### Test the frontend

Visit `http://localhost:8000/test.html` for a simple HTML test page.

## 📁 Project Structure

```
property-search/
├── app/
│   ├── Http/Controllers/
│   │   └── PropertyController.php    # API controller
│   └── Models/
│       └── Property.php              # Property model
├── database/
│   ├── data/
│   │   └── properties.csv            # Property data file
│   ├── migrations/
│   │   └── create_properties_table.php
│   └── seeders/
│       ├── PropertySeeder.php        # CSV data importer
│       └── DatabaseSeeder.php
├── resources/
│   ├── js/
│   │   ├── components/
│   │   │   └── PropertySearch.vue    # Vue.js component
│   │   └── app.js                    # Main JS file
│   └── views/
│       └── welcome.blade.php         # Main template
├── routes/
│   └── web.php                       # API routes
```

## 🎯 Features Implemented

-   ✅ **Optional Search Parameters** - All search criteria are optional
-   ✅ **Partial Name Matching** - Search by property name with partial matches
-   ✅ **Exact Numeric Matching** - Bedrooms, bathrooms, storeys, garages
-   ✅ **Price Range Search** - Min/max price filtering
-   ✅ **JSON API Response** - Clean, structured data
-   ✅ **Vue.js Frontend** - Reactive search interface
-   ✅ **Loading Indicators** - Spinner during search
-   ✅ **No Results Handling** - User-friendly empty state
-   ✅ **Responsive Design** - Mobile-friendly interface

## 🚀 Development

### Frontend Development

```bash
# Start Vite dev server
npm run dev

# Build for production
npm run build
```

### Database Management

```bash
# Reset and reseed database
php artisan migrate:fresh --seed

# Run specific seeder
php artisan db:seed --class=PropertySeeder
```

## 📝 License

This project is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
