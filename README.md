# Smart Attendance System

A unified staff and student attendance tracking web app built with PHP and SQLite.

## Features

- Single landing page for both staff and student login
- Role-based dashboards with different controls and workflows
- Staff dashboard: add students, mark daily attendance, and review recent records
- Student dashboard: personal attendance summary and history
- Secure password hashing using PHP `password_hash`
- SQLite backend with auto-created schema and attendance records

## Run locally

1. Open a terminal in the project root
2. Run:

```bash
php -S localhost:8000
```

3. Visit `http://localhost:8000/index.php`

## Notes

- `index.html` and `student.html` now redirect to `index.php`
- Use PHP 7.4+ for built-in server and PDO SQLite support
