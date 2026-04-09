# Task Management System (Laravel + PHP + Blade)

A simple and reliable task management system built with **Laravel 12**, **PHP 8.2+**, and **Blade**.

It allows a team to:

- View all tasks in a clean dashboard
- Create, edit, and delete tasks
- Track task status (`pending`, `in_progress`, `completed`)
- Optionally set due dates

The project focuses on clean code structure, maintainability, and basic reliability through automated tests.

---

## Technologies Used

- PHP 8.2+
- Laravel 12
- Blade templating
- Eloquent ORM
- MySQL (default application database)
- SQL export/import support (`database/task-management-system.sql`)
- PHPUnit (feature + unit tests)
- Tailwind CSS (via Laravel Vite pipeline)

---

## Setup Instructions

### 1) Clone and install dependencies

```bash
git clone <your-repository-url>
cd task-management-system
composer install
npm install
```

### 2) Environment setup

```bash
copy .env.example .env
php artisan key:generate
```

> On non-Windows systems, use `cp .env.example .env`.

### 3) Database setup (MySQL)

This project is configured to use **MySQL** in `.env.example`.

Create a MySQL database (example):

```sql
CREATE DATABASE task_management_system;
```

Make sure your `.env` DB credentials are correct:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=task_management_system
DB_USERNAME=root
DB_PASSWORD=
```

If you have the SQL export file at `database/task-management-system.sql`, import it:

```bash
mysql -u root -p task_management_system < database/task-management-system.sql
```

If you are not importing the SQL file, run migrations instead:

```bash
php artisan migrate
```

### 4) Run the app

You can run backend and frontend separately:

```bash
php artisan serve
npm run dev
```

Or use the combined dev workflow:

```bash
composer run dev
```

Open: `http://127.0.0.1:8000`

---

## Application Overview

### Main Features

- Task list page with:
  - Status summary cards
  - Task table (title, status, due date)
  - Edit/Delete actions
- Task create form
- Task edit form
- Server-side validation for all task create/update actions

### Task Data Model

`tasks` table fields:

- `id`
- `title` (required)
- `description` (nullable)
- `status` (required: `pending`, `in_progress`, `completed`)
- `due_date` (nullable date)
- `created_at`, `updated_at`

---

## Testing Approach

The project includes a reliability-focused baseline test suite.

### What is tested

- Root URL redirects to tasks index
- Tasks index loads and displays task data
- Task creation works
- Task update works
- Task deletion works
- Validation failure paths (invalid status, missing title, invalid date)

### Run tests

```bash
php artisan test
```

> Tests run on in-memory SQLite (configured in `phpunit.xml`) and do not affect your MySQL database.

Current result: **all tests passing**.

---

## Assumptions & Decisions

- No authentication was added (client brief did not require user accounts/roles).
- Status options are intentionally fixed to keep workflow predictable.
- UI is Blade-first and server-rendered for simplicity and maintainability.
- Pagination was not required for this scope; tasks are shown in a single list.
- Feature tests are prioritized over deep unit tests because behavior/reliability of core flows is the primary concern.

---

## Notes

- If frontend assets are not built yet, the layout gracefully skips Vite asset tags in non-built environments (useful for test runs).
- For production usage, run:

```bash
npm run build
```
