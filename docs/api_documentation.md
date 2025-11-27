# Smart Attendance System - API Documentation

## Overview

This documentation provides detailed information about the RESTful API for the Smart Attendance System. The API is built with Laravel and provides endpoints for student authentication, attendance processing, and administrative functions.

## Base URL

```
http://localhost:8000/api
```

## Authentication

The API uses Laravel Sanctum for authentication. After successful login, a token is returned which must be included in the `Authorization` header for all protected endpoints:

```
Authorization: Bearer <token>
```

## Response Format

All API responses follow a consistent JSON structure:

```json
{
  "success": true,
  "message": "Description of the operation result",
  "data": {}
}
```

For paginated responses:
```json
{
  "success": true,
  "message": "Description of the operation result",
  "data": {},
  "meta": {},
  "links": {}
}
```

## HTTP Status Codes

| Status Code | Description |
|-------------|-------------|
| 200 | Successful GET, PUT, PATCH or DELETE request |
| 201 | Successful POST request |
| 400 | Bad request - request could not be understood |
| 401 | Unauthorized - authentication failed |
| 403 | Forbidden - insufficient permissions |
| 404 | Not found - resource doesn't exist |
| 409 | Conflict - request conflicts with current state |
| 422 | Unprocessable entity - validation errors |
| 500 | Internal server error |

## Rate Limiting

The API implements rate limiting to prevent abuse:
- 60 requests per minute for authenticated users
- 30 requests per minute for unauthenticated users

## Error Responses

Error responses follow this format:

```json
{
  "success": false,
  "message": "Error description",
  "errors": {} // Validation errors (if applicable)
}
```

### Validation Errors (422)

When a request fails validation, the API returns a 422 status code with detailed error information:

```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "field_name": [
      "Error message for the field"
    ]
  }
}
```

### Authentication Errors (401)

When authentication fails, the API returns a 401 status code:

```json
{
  "success": false,
  "message": "Unauthenticated."
}
```

### Authorization Errors (403)

When a user doesn't have permission to access a resource, the API returns a 403 status code:

```json
{
  "success": false,
  "message": "Unauthorized. Student access only."
}
```

or

```json
{
  "success": false,
  "message": "Unauthorized. Teacher/Admin access only."
}
```

### Not Found Errors (404)

When a requested resource doesn't exist, the API returns a 404 status code:

```json
{
  "success": false,
  "message": "Class not found"
}
```

### Conflict Errors (409)

When a request conflicts with the current state (e.g., duplicate attendance), the API returns a 409 status code:

```json
{
  "success": false,
  "message": "Attendance already recorded for today."
}
```

### Server Errors (500)

When an unexpected error occurs on the server, the API returns a 500 status code:

```json
{
  "success": false,
  "message": "Server Error"
}
```

## Setup and Installation Guide

### Prerequisites

- PHP 8.2 or higher
- MySQL 5.7 or higher
- Composer
- Node.js and npm (for frontend assets if needed)

### Installation Steps

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd backend_absen_cerdas
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Create environment file**
   ```bash
   cp .env.example .env
   ```

4. **Configure database**
   Update the `.env` file with your database credentials:
   ```env
   DB_CONNECTION=mysql
   DB_HOST=127.0.0.1
   DB_PORT=3306
   DB_DATABASE=absen_cerdas
   DB_USERNAME=your_username
   DB_PASSWORD=your_password
   ```

5. **Generate application key**
   ```bash
   php artisan key:generate
   ```

6. **Run database migrations**
   ```bash
   php artisan migrate
   ```

7. **Seed the database (optional)**
   ```bash
   php artisan db:seed --class=SampleDataSeeder
   ```

8. **Install Laravel Sanctum**
   ```bash
   composer require laravel/sanctum
   php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider"
   php artisan migrate
   ```

9. **Start the development server**
   ```bash
   php artisan serve
   ```

### Database Seeding

The application includes a sample data seeder that creates:
- Two classes: "XII RPL A" and "XII RPL B"
- Three students with sample NIS numbers
- Two users (one teacher and one admin)

To seed the database:
```bash
php artisan db:seed --class=SampleDataSeeder
```

Sample credentials after seeding:
- Student: NIS `1234567890`, Password `password123`
- Teacher: Email `supriyanto@school.edu`, Password `password123`
- Admin: Email `admin@school.edu`, Password `password123`

### API Testing

You can test the API endpoints using tools like Postman or curl. Here's an example using curl:

```bash
# Student login
curl -X POST http://localhost:8000/api/student/login \
  -H "Content-Type: application/json" \
  -d '{"nis":"1234567890","password":"password123"}'

# Teacher login
curl -X POST http://localhost:8000/api/teacher/login \
  -H "Content-Type: application/json" \
  -d '{"email":"supriyanto@school.edu","password":"password123"}'
```

## Authentication Endpoints

### Student Login

Authenticate a student using their NIS and password.

**Endpoint:** `POST /student/login`

**Request Body:**
```json
{
  "nis": "string",
  "password": "string"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "student": {
      "id": 1,
      "nis": "1234567890",
      "name": "Ahmad Rifai",
      "class_id": 1,
      "created_at": "2025-11-27T03:26:18.000000Z",
      "updated_at": "2025-11-27T03:26:18.000000Z",
      "class": {
        "id": 1,
        "name": "XII RPL A",
        "created_at": "2025-11-27T03:26:18.000000Z",
        "updated_at": "2025-11-27T03:26:18.000000Z"
      }
    },
    "token": "1|PE5TIUuu6aHZqzSmAjrAMS3KjeeLDZWnSNgmKeyMn534a0066"
  }
}
```

**Validation Errors (422):**
```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "nis": [
      "The nis field is required."
    ],
    "password": [
      "The password field is required."
    ]
  }
}
```

**Authentication Error (401):**
```json
{
  "success": false,
  "message": "The provided credentials are incorrect."
}
```

### Teacher/Admin Login

Authenticate a teacher or admin using their email and password.

**Endpoint:** `POST /teacher/login`

**Request Body:**
```json
{
  "email": "string",
  "password": "string"
}
```

**Response:**
```json
{
  "success": true,
  "message": "Login successful",
  "data": {
    "user": {
      "id": 1,
      "name": "Dr. Supriyanto",
      "email": "supriyanto@school.edu",
      "role": "guru",
      "created_at": "2025-11-27T03:26:18.000000Z",
      "updated_at": "2025-11-27T03:26:18.000000Z"
    },
    "token": "2|aBcDeFgHiJkLmNoPqRsTuVwXyZ1234567890"
  }
}
```

**Validation Errors (422):**
```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "email": [
      "The email field is required."
    ],
    "password": [
      "The password field is required."
    ]
  }
}
```

**Authentication Error (401):**
```json
{
  "success": false,
  "message": "The provided credentials are incorrect."
}
```

## Student Endpoints

All student endpoints require authentication with a student token.

### Process Attendance

Process attendance using face recognition.

**Endpoint:** `POST /attendance/process`

**Headers:**
```
Authorization: Bearer <student_token>
Content-Type: multipart/form-data
```

**Request Body:**
```
image: (file) - Image file for face recognition (jpeg, png, jpg, max 2MB)
```

**Response (Success):**
```json
{
  "success": true,
  "message": "Attendance recorded successfully",
  "data": {
    "id": 1,
    "student_id": 1,
    "date": "2025-11-27",
    "time": "10:30:45",
    "status": "Hadir",
    "device_info": "127.0.0.1",
    "created_at": "2025-11-27T10:30:45.000000Z",
    "updated_at": "2025-11-27T10:30:45.000000Z"
  }
}
```

**Validation Errors (422):**
```json
{
  "success": false,
  "message": "Validation error",
  "errors": {
    "image": [
      "The image field is required.",
      "The image must be an image.",
      "The image must be a file of type: jpeg, png, jpg."
    ]
  }
}
```

**Face Recognition Error (401):**
```json
{
  "success": false,
  "message": "Face not recognized. Please try again."
}
```

**Duplicate Attendance Error (409):**
```json
{
  "success": false,
  "message": "Attendance already recorded for today."
}
```

### Get Student Profile

Retrieve the authenticated student's profile information.

**Endpoint:** `GET /student/profile`

**Headers:**
```
Authorization: Bearer <student_token>
```

**Response:**
```json
{
  "success": true,
  "message": "Profile retrieved successfully",
  "data": {
    "id": 1,
    "nis": "1234567890",
    "name": "Ahmad Rifai",
    "class_id": 1,
    "created_at": "2025-11-27T03:26:18.000000Z",
    "updated_at": "2025-11-27T03:26:18.000000Z",
    "class": {
      "id": 1,
      "name": "XII RPL A",
      "created_at": "2025-11-27T03:26:18.000000Z",
      "updated_at": "2025-11-27T03:26:18.000000Z"
    }
  }
}
```

### Get Attendance History

Retrieve the authenticated student's attendance history.

**Endpoint:** `GET /student/attendance/history`

**Headers:**
```
Authorization: Bearer <student_token>
```

**Query Parameters:**
- `page` (optional) - Page number for pagination

**Response:**
```json
{
  "success": true,
  "message": "Attendance history retrieved successfully",
  "data": [
    {
      "id": 1,
      "student_id": 1,
      "date": "2025-11-27",
      "time": "10:30:45",
      "status": "Hadir",
      "device_info": "127.0.0.1",
      "created_at": "2025-11-27T10:30:45.000000Z",
      "updated_at": "2025-11-27T10:30:45.000000Z"
    }
  ],
  "links": {
    "first": "http://localhost:8000/api/student/attendance/history?page=1",
    "last": "http://localhost:8000/api/student/attendance/history?page=1",
    "prev": null,
    "next": null
  },
  "meta": {
    "current_page": 1,
    "from": 1,
    "last_page": 1,
    "links": [
      {
        "url": null,
        "label": "&laquo; Previous",
        "active": false
      },
      {
        "url": "http://localhost:8000/api/student/attendance/history?page=1",
        "label": "1",
        "active": true
      },
      {
        "url": null,
        "label": "Next &raquo;",
        "active": false
      }
    ],
    "path": "http://localhost:8000/api/student/attendance/history",
    "per_page": 20,
    "to": 1,
    "total": 1
  }
}
```

## Teacher/Admin Endpoints

All teacher/admin endpoints require authentication with a teacher/admin token.

### Get All Classes

Retrieve a list of all classes.

**Endpoint:** `GET /classes`

**Headers:**
```
Authorization: Bearer <teacher_token>
```

**Response:**
```json
{
  "success": true,
  "message": "Classes retrieved successfully",
  "data": [
    {
      "id": 1,
      "name": "XII RPL A",
      "created_at": "2025-11-27T03:26:18.000000Z",
      "updated_at": "2025-11-27T03:26:18.000000Z"
    },
    {
      "id": 2,
      "name": "XII RPL B",
      "created_at": "2025-11-27T03:26:18.000000Z",
      "updated_at": "2025-11-27T03:26:18.000000Z"
    }
  ]
}
```

### Get Students in Class

Retrieve a list of all students in a specific class.

**Endpoint:** `GET /classes/{id}/students`

**Headers:**
```
Authorization: Bearer <teacher_token>
```

**Response:**
```json
{
  "success": true,
  "message": "Students retrieved successfully",
  "data": [
    {
      "id": 1,
      "nis": "1234567890",
      "name": "Ahmad Rifai",
      "class_id": 1,
      "created_at": "2025-11-27T03:26:18.000000Z",
      "updated_at": "2025-11-27T03:26:18.000000Z"
    },
    {
      "id": 2,
      "nis": "1234567891",
      "name": "Budi Santoso",
      "class_id": 1,
      "created_at": "2025-11-27T03:26:18.000000Z",
      "updated_at": "2025-11-27T03:26:18.000000Z"
    }
  ]
}
```

**Class Not Found Error (404):**
```json
{
  "success": false,
  "message": "Class not found"
}
```

### Get Attendance Report

Retrieve an attendance report for a specific class.

**Endpoint:** `GET /classes/{id}/attendance`

**Headers:**
```
Authorization: Bearer <teacher_token>
```

**Query Parameters:**
- `date` (optional) - Date for the report (format: YYYY-MM-DD), defaults to current date

**Response:**
```json
{
  "success": true,
  "message": "Attendance report retrieved successfully",
  "data": {
    "class": {
      "id": 1,
      "name": "XII RPL A",
      "created_at": "2025-11-27T03:26:18.000000Z",
      "updated_at": "2025-11-27T03:26:18.000000Z"
    },
    "date": "2025-11-27",
    "report": [
      {
        "student_id": 1,
        "nis": "1234567890",
        "name": "Ahmad Rifai",
        "status": "Hadir",
        "time": "10:30:45"
      },
      {
        "student_id": 2,
        "nis": "1234567891",
        "name": "Budi Santoso",
        "status": "Tidak Hadir",
        "time": null
      }
    ]
  }
}
```

**Class Not Found Error (404):**
```json
{
  "success": false,
  "message": "Class not found"
}
```

## Data Models and Relationships

### Class Model

Represents a school class/grade.

**Table:** `classes`

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (unsigned, auto-increment) | Primary key |
| name | VARCHAR(100) | Class name (unique) |
| created_at | TIMESTAMP | Record creation timestamp |
| updated_at | TIMESTAMP | Record last update timestamp |

**Relationships:**
- Has many Students (one-to-many)

### Student Model

Represents a student user.

**Table:** `students`

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (unsigned, auto-increment) | Primary key |
| nis | VARCHAR(20) | Student identification number (unique) |
| name | VARCHAR(255) | Student full name |
| class_id | BIGINT (unsigned) | Foreign key to classes table |
| password | VARCHAR(255) | Hashed password |
| created_at | TIMESTAMP | Record creation timestamp |
| updated_at | TIMESTAMP | Record last update timestamp |

**Relationships:**
- Belongs to Class (many-to-one)
- Has one FaceTemplate (one-to-one)
- Has many Attendances (one-to-many)

### User Model (Teacher/Admin)

Represents teacher or admin users.

**Table:** `users`

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (unsigned, auto-increment) | Primary key |
| name | VARCHAR(255) | User full name |
| email | VARCHAR(100) | User email (unique) |
| password | VARCHAR(255) | Hashed password |
| role | ENUM('admin', 'guru') | User role |
| created_at | TIMESTAMP | Record creation timestamp |
| updated_at | TIMESTAMP | Record last update timestamp |

### FaceTemplate Model

Stores face recognition data for students.

**Table:** `face_templates`

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (unsigned, auto-increment) | Primary key |
| student_id | BIGINT (unsigned) | Foreign key to students table (unique) |
| face_encoding | TEXT | Face encoding data |
| image_path | VARCHAR(255) | Path to original face image (nullable) |
| created_at | TIMESTAMP | Record creation timestamp |
| updated_at | TIMESTAMP | Record last update timestamp |

**Relationships:**
- Belongs to Student (one-to-one)

### Attendance Model

Records student attendance.

**Table:** `attendances`

| Column | Type | Description |
|--------|------|-------------|
| id | BIGINT (unsigned, auto-increment) | Primary key |
| student_id | BIGINT (unsigned) | Foreign key to students table |
| date | DATE | Attendance date |
| time | TIME | Attendance time |
| status | ENUM('Hadir', 'Terlambat', 'Izin', 'Sakit') | Attendance status |
| device_info | VARCHAR(255) | Device information (nullable) |
| created_at | TIMESTAMP | Record creation timestamp |
| updated_at | TIMESTAMP | Record last update timestamp |

**Relationships:**
- Belongs to Student (many-to-one)

**Indexes:**
- Unique index on (student_id, date) to prevent duplicate attendance

### Model Relationships Diagram

```mermaid
erDiagram
    CLASSES ||--o{ STUDENTS : "has many"
    STUDENTS ||--|| FACE_TEMPLATES : "has one"
    STUDENTS ||--o{ ATTENDANCES : "has many"
    USERS {
        enum role "admin, guru"
    }
```