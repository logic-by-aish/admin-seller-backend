# Prominno Project

This project implements an API for managing sellers, products, and brands, with distinct roles for Admin and Seller users.

## Project Structure

The core project is a Laravel application with the following key components:

-   **`app/Http/Controllers/API/`**: Contains the API controllers for `AuthController`, `SellerController`, and `ProductController`.
-   **`app/Models/`**: Defines the Eloquent models for `User`, `Seller`, `Product`, and `Brand`, including their relationships.
-   **`database/migrations/`**: Database migration files for `users`, `sellers`, `products`, `brands`, and Laravel Sanctum.
-   **`database/seeders/`**: Includes `AdminUserSeeder` to create an initial admin user.
-   **`routes/api.php`**: Defines all API routes, including authentication, seller management, and product management.
-   **`resources/views/pdf/product.blade.php`**: Blade template for generating product PDF.
-   **`.env`**: Environment configuration file.
-   **`postman_collection.json`**: Postman collection for testing the API endpoints.
-   **`prominno.sql`**: SQL dump of the database schema and seeded data.

## Getting Started

Follow these steps to set up and run the project locally.

### Prerequisites

-   PHP >= 8.2
-   Composer
-   MySQL Database
-   XAMPP (or any other Apache/MySQL server)

### Installation

1.  **Clone the repository:**
    ```bash
    git clone <repository_url> prominno-app
    cd prominno-app
    ```
    
2.  **Install Composer dependencies:**
    ```bash
    composer install
    ```

3.  **Configure Environment Variables:**
    Copy the `.env.example` file to `.env` and update the database credentials.
    ```bash
    cp .env.example .env
    ```
    Edit the `.env` file with your database configuration:
    ```
    DB_CONNECTION=mysql
    DB_HOST=127.0.0.1
    DB_PORT=3306
    DB_DATABASE=prominno
    DB_USERNAME=root
    DB_PASSWORD=
    ```

4.  **Create Database and Import SQL:**
    Create a new MySQL database named `prominno`.
    ```sql
    CREATE DATABASE prominno;
    ```
    Import the `prominno.sql` file into the newly created database. You can do this using phpMyAdmin or the MySQL command line:
    ```bash
    mysql -u root -p prominno < prominno.sql
    ```

5.  **Generate Application Key:**
    ```bash
    php artisan key:generate
    ```

6.  **Run Migrations and Seeders:**
    ```bash
    php artisan migrate --seed
    ```
    This will create all necessary tables and seed the initial admin user (`admin@prominno.com` with password `password`).

7.  **Create Storage Link:**
    ```bash
    php artisan storage:link
    ```

## Running the Project

1.  **Start the Laravel Development Server:**
    ```bash
    php artisan serve
    ```
    This will typically start the server at `http://localhost:8000`.

2.  **Access the API:**
    The API endpoints can be accessed at `http://localhost:8000/api/`.

## Postman Collection

A Postman collection named `postman_collection.json` is included in the project root. You can import this file into Postman to easily test all the defined API endpoints.

**Before using the Postman collection:**

-   Set the `base_url` variable in Postman to `http://localhost:8000`.
-   Perform the Admin Login and Seller Login requests to obtain `admin_token` and `seller_token` respectively, and set these as environment variables in Postman for subsequent authenticated requests.

## API Endpoints

### Admin APIs

-   **Admin Login:** `POST /api/admin/login`
-   **Create Seller:** `POST /api/admin/sellers` (Authenticated by Admin)
-   **Listing of Sellers with Pagination:** `GET /api/admin/sellers` (Authenticated by Admin)

### Seller APIs

-   **Seller Login:** `POST /api/seller/login`
-   **Add Product:** `POST /api/seller/products` (Authenticated by Seller)
-   **Product Listing with Pagination:** `GET /api/seller/products` (Authenticated by Seller)
-   **View PDF for Product:** `GET /api/seller/products/{product}/pdf` (Authenticated by Seller)
-   **Delete Product:** `DELETE /api/seller/products/{product}` (Authenticated by Seller)