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
## Screenshots
## Login Page
<img width="1919" height="911" alt="image" src="https://github.com/user-attachments/assets/2a8ad88f-70af-4441-aa78-cc3ce0b0d90f" />

## After Login
<img width="1919" height="908" alt="image" src="https://github.com/user-attachments/assets/49816982-c045-473e-a65a-b48603c125b1" />

## Companies Page
<img width="1905" height="912" alt="image" src="https://github.com/user-attachments/assets/1d11c07d-bc24-40a0-8483-a9d582ba0e48" />

## Company Creation Page
<img width="1904" height="911" alt="image" src="https://github.com/user-attachments/assets/4d5cb321-b17c-4b92-8878-3e8f100e8a95" />

## Company Edit Page
<img width="1904" height="908" alt="image" src="https://github.com/user-attachments/assets/7f60280b-75c2-4016-bba8-c28da4b3e3ba" />

## Company Deletion
<img width="1915" height="984" alt="image" src="https://github.com/user-attachments/assets/d11a3d84-a81e-467d-ad4d-ecbc306a596d" />
<img width="1919" height="909" alt="image" src="https://github.com/user-attachments/assets/d69a1739-7f79-4551-9e16-a74dfda9d285" />

## Employees Page
<img width="1905" height="910" alt="image" src="https://github.com/user-attachments/assets/3904287b-863f-441d-ac88-391be5bd1630" />

## Employee Creation Page
<img width="1918" height="910" alt="image" src="https://github.com/user-attachments/assets/922c2305-6fea-4200-95de-90b415982fcd" />

## Employee Edit Page
<img width="1915" height="909" alt="image" src="https://github.com/user-attachments/assets/2de4e185-4e62-438d-9e12-5ba672ed18ad" />

## Employee Deletion
<img width="1904" height="985" alt="image" src="https://github.com/user-attachments/assets/d116da68-21f9-4ac3-b1bc-274ab7db95a7" />
<img width="1902" height="911" alt="image" src="https://github.com/user-attachments/assets/b0da83e1-59e0-463a-a169-73cb1d7890b0" />

# API Test
<img width="1914" height="944" alt="image" src="https://github.com/user-attachments/assets/c12f8a66-034f-4bf2-9a40-7fc0a6f619cf" />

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
