# Project Management System (Laravel)

A simple **Project Management System** built using **Laravel 13**, PHP 8.3, and MySQL/SQLite.  
This application allows users to manage projects and tasks efficiently with alert notifications using SweetAlert.

---

## Features

- Create, update, delete projects
- Manage tasks under each project
- Assign tasks to users
- Track task status (pending, in-progress, completed)
- Track project status (active/completed)
- SweetAlert2 for alert messages
- Clean MVC structure using Laravel

---

## Tech Stack

- Backend: Laravel 13
- Language: PHP 8.3
- Database: SQLite / MySQL
- Frontend: Blade + Vite
- Alerts: SweetAlert2

---

## Installation & Setup

### 1. Clone the Repository

```bash
git clone https://github.com/Madhyika/project-management-system
cd project-management-system
```

---

### 2. Install Dependencies

```bash
composer install
npm install
```

---

### 3. Setup Environment File

```bash
cp .env.example .env
```

---

### 4. Generate Application Key

```bash
php artisan key:generate
```

---

### 5. Configure Database

#### Option A: SQLite (Quick Setup) if you don't have database/database.sqlite file

```bash
touch database/database.sqlite
```

#### Option B: MySQL (Quick Setup) if you want MySql database configure .env file like this

````bash
DB_CONNECTION=mysql
DB_HOST=
DB_PORT=
DB_DATABASE=
DB_USERNAME=
DB_PASSWORD=
```

### 6. Run Migrations

```bash
php artisan migrate
````

---

### Fix Common Error

If you see this error:

```
could not find driver (sqlite)
```

Run:

```bash
sudo apt install php-sqlite3
```

---

### 7. Run the Application

```bash
php artisan serve
```

---

### 8. Run Frontend

```bash
npm run dev
```

---

## One Command Setup (Optional)

```bash
composer run setup
```

This will automatically:

- Install dependencies
- Create `.env`
- Generate key
- Run migrations
- Install frontend dependencies

---

## Run Tests

```bash
php artisan test
```

---

## Useful Commands

```bash
php artisan migrate:fresh
php artisan serve
npm run dev
```

---

## Author

Madhyika Adhikari

---
