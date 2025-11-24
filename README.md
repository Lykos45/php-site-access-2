# PHP Site Access (Role-Based User Management)

This project is a small PHP MVC-style application built for a web development class.  
It demonstrates:

- User registration and login using PDO and MySQL  
- Profile viewing and editing (with sticky forms and validation)  
- Soft deactivation and hard deletion of users  
- An admin-only dashboard for managing all users  
- Basic role-based access control using PHP sessions

## Technologies

- PHP 8+ (procedural + simple MVC structure)
- MySQL (via PDO)
- Bootstrap 5 for layout and styling

## Database Notes

The app expects a `users` table with at least the following columns:

- `id` (INT, primary key, auto-increment)
- `username` (VARCHAR)
- `password` (VARCHAR) — stored in **plain text for class testing only**
- `name` (VARCHAR)
- `email` (VARCHAR)
- `role` (ENUM or VARCHAR) — e.g. `'user'` or `'admin'`
- `is_blocked` (TINYINT(1)) — `0` for active, `1` for blocked

> In this class project, passwords are intentionally stored in plain text to keep the PHP code easy to follow.  
> In real applications you must always hash passwords (for example, using `password_hash()`).

To give yourself admin access, set one user row so that:

```sql
UPDATE users SET role = 'admin' WHERE id = 1;
```

(or any other user id you want as the admin).

## Main Entry Points

- `index.php` – simple home / landing page
- `register.php` – user registration
- `login.php` – user login
- `profile.php` – view/edit profile (owner or admin only)
- `deactivate.php` – soft deactivate a profile (owner or admin only)
- `delete.php` – hard delete a user (admin only)
- `admin/dashboard.php` – admin-only list and management for all users

## Access Rules (Summary)

- **Admin dashboard**: only users with `role = 'admin'`
- **Profile view/edit**: the profile owner or an admin
- **Deactivate**: the profile owner or an admin
- **Delete**: admin only

These checks are implemented with small helper functions in `config/init.php`:

- `isLoggedIn()`
- `isAdmin()`
- `isUser($id)`

## AI Assistance

Some of the structure and boilerplate code for this project was created with the
help of AI tools (such as ChatGPT).  
All generated code was reviewed and adapted to match the assignment requirements
and class conventions.

The HTML `<head>` section includes this meta tag, as requested in the syllabus:

```html
<meta name="description" content="This page includes content assisted by AI tools.">
```

## How to Run

1. Visit:

   ```text
   https://mywebtraining.net/webdev/Lykos45/php-site-access-2/index.php
   ```

2. Register a new user, then (optionally) promote that user to admin using
   phpMyAdmin so you can test the admin dashboard.
