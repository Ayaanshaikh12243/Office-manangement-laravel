# Office Management System (Laravel 11)

A simple Office Management System built with **Laravel 11**, **PHP 8+**, **MySQL**, **Bootstrap 5**, **jQuery**, and **jQuery DataTables**.

## Features

- **Company Module (CRUD)**
  - Create, list, edit, delete companies
  - Fields: name, email, website, address

- **Employee Module (CRUD + Self Join)**
  - Create, list, edit, delete employees
  - Fields: first_name, last_name, email, phone, company_id, manager_id, country, state, city
  - Employee belongs to a company and optionally a manager (self reference)
  - Employee can have subordinates

- **Relationships**
  - Company has many employees
  - Employee belongs to company
  - Employee belongs to manager (employee)
  - Employee has many subordinates (employees)

- **Routes**
  - `Route::resource('companies', CompanyController::class);`
  - `Route::resource('employees', EmployeeController::class);`

- **Layout**
  - Bootstrap 5 layout with navbar and content container
  - jQuery + DataTables + Bootstrap included via CDN

- **Employee List with DataTables**
  - Pagination, search, sorting
  - Filter by company (client-side DataTables search on Company column)
  - Shows manager name using self join

- **Country → State → City (Universal Tutorial API)**
  - Employee create/edit forms load:
    - Countries on page load
    - States when a country is selected
    - Cities when a state is selected
  - Uses Universal Tutorial API endpoints:
    - `https://www.universal-tutorial.com/api/countries/`
    - `https://www.universal-tutorial.com/api/states/{country}`
    - `https://www.universal-tutorial.com/api/cities/{state}`
  - Selected country, state, city are stored in the employees table

- **Validation**
  - Required fields for company and employee
  - Email format validation
  - Unique email for employees
  - Existing `company_id` and `manager_id` enforced by validation and foreign keys

---

## Project Setup

### 1. Requirements

- PHP 8+
- Composer
- MySQL
- Laravel 11 (installed via `composer create-project`)

This project is designed to be used within a standard Laravel 11 application.

### 2. Clone / Copy into a Laravel 11 Project

1. Create a new Laravel 11 project (example):

   ```bash
   composer create-project laravel/laravel office-management "11.*"
   ```

2. Copy the following files/directories from this code into your Laravel project root:

   - `app/Models/Company.php`
   - `app/Models/Employee.php`
   - `app/Http/Controllers/CompanyController.php`
   - `app/Http/Controllers/EmployeeController.php`
   - `routes/web.php` (merge with existing routes if necessary)
   - `database/migrations/*create_companies_table.php`
   - `database/migrations/*create_employees_table.php`
   - `resources/views/layouts/app.blade.php`
   - `resources/views/companies/*.blade.php`
   - `resources/views/employees/*.blade.php`
   - `config/services.php` (merge with existing services config)

3. Ensure your project structure matches a standard Laravel 11 app.

### 3. Configure Database

Edit your `.env` file in the Laravel project root:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=office_management
DB_USERNAME=your_mysql_user
DB_PASSWORD=your_mysql_password
```

Then run:

```bash
php artisan migrate
```

This will create the `companies` and `employees` tables.

---

## Universal Tutorial API Setup

The Country → State → City dropdowns rely on the Universal Tutorial API.

1. Go to: https://www.universal-tutorial.com/
2. Register and obtain:
   - API Token
   - User Email

3. In your `.env` file, add:

```env
UNIVERSAL_TUTORIAL_API_TOKEN=your_api_token_here
UNIVERSAL_TUTORIAL_USER_EMAIL=your_registered_email_here
```

4. In `config/services.php` ensure this section exists (merge if needed):

```php
'universal_tutorial' => [
    'api_token' => env('UNIVERSAL_TUTORIAL_API_TOKEN'),
    'user_email' => env('UNIVERSAL_TUTORIAL_USER_EMAIL'),
],
```

> Note: API requests are made client-side using jQuery AJAX with headers including `api-token`, `user-email`, and `Authorization: Bearer` token as per the Universal Tutorial docs.

---

## Running the Project

From your Laravel project root:

```bash
php artisan serve
```

Visit:

- `http://127.0.0.1:8000/companies` – Company CRUD
- `http://127.0.0.1:8000/employees` – Employee CRUD with DataTables and location dropdowns

The root `/` redirects to `companies.index`.

---

## Git & GitHub

1. Initialize Git in your Laravel project root:

   ```bash
   git init
   git add .
   git commit -m "Initial commit: Laravel 11 base"
   ```

2. After copying/creating these Office Management files, commit them:

   ```bash
   git add .
   git commit -m "Add Office Management System (companies & employees modules)"
   ```

3. Create a new repository on GitHub (e.g. `office-management-laravel`).

4. Add the remote and push:

   ```bash
   git remote add origin https://github.com/your-username/office-management-laravel.git
   git branch -M main
   git push -u origin main
   ```

Now your full Office Management System is versioned on GitHub.
