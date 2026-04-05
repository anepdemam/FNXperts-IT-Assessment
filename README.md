# Mini-CRM IT Assessment

This is a Laravel-based Mini-CRM application developed as part of an IT Developer Assessment. It handles the management of companies and their employees.

## Features

- **Authentication**: Secure administrator login (registration disabled).
- **CRUD Operations**: Complete management for Companies and Employees.
- **Company Management**:
    - Fields: Name (required), Email, Logo (min 100x100), Website.
    - File storage for logos in `storage/app/public`.
- **Employee Management**:
    - Fields: First Name (required), Last Name (required), Company (linked), Email, Phone.
- **Validation**: Strict validation using Laravel Request classes.
- **Pagination**: 10 entries per page for lists.
- **API Endpoint**: 
    - `GET /api/companies/{id}`: Returns company details, employee list, and total employee count.
- **Database**: Seeding for initial admin user and sample data.

## Installation

1. **Clone the repository**:
   ```bash
   git clone <repository-url>
   cd <project-folder>
   ```

2. **Install dependencies**:
   ```bash
   composer install
   npm install
   npm run build
   ```

3. **Environment Setup**:
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

4. **Database Configuration**:
   Update your `.env` file with your database credentials.
   ```bash
   # Default is SQLite for this assessment
   DB_CONNECTION=sqlite
   ```

5. **Run Migrations and Seeders**:
   ```bash
   php artisan migrate:fresh --seed
   ```

6. **Storage Link**:
   ```bash
   php artisan storage:link
   ```

7. **Start the Application**:
   ```bash
   php artisan serve
   ```

## Credentials

- **Admin Login**: [admin@admin.com](mailto:admin@admin.com)
- **Password**: `password`

## API Usage

To test the API endpoint, use the following URL:
`GET http://localhost:8000/api/companies/{id}`

Example with `curl`:
```bash
curl http://localhost:8000/api/companies/1
```

## Requirements Checklist Verification

- [x] Basic Laravel Authentication
- [x] Database Seeds (Initial admin user)
- [x] CRUD Functionality (Companies & Employees)
- [x] Companies Table schema & validation
- [x] Employees Table schema & validation
- [x] Database Migrations & Eloquent Relationships
- [x] Logo Storage in `public` disk
- [x] Validation using Request classes
- [x] Pagination (10 per page)
- [x] Resource Controllers
- [x] Starter Kit (Breeze) with registration disabled
- [x] API and Web routes
- [x] API Response with `employee_count`
- [x] README file included
