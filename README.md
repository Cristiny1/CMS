# Pure PHP CMS

Pure PHP CMS with MVC architecture, PDO, Bootstrap 5, session authentication, CSRF protection, post/category/comment management, and public-facing pages.

## Project Structure

- `config/` application and database configuration
- `controllers/` route handlers
- `core/` router, controller, model, view, and database classes
- `helpers/` shared utility functions
- `models/` data access layer
- `views/` Bootstrap 5 UI templates
- `public/` front controller, assets, and rewrite rules
- `uploads/` uploaded images
- `database/schema.sql` database schema and sample data

## Setup

1. Create a database by importing [database/schema.sql](/abs/path/c:/xampp/htdocs/CMS1/database/schema.sql:1) into phpMyAdmin.
2. Adjust [config/database.php](/abs/path/c:/xampp/htdocs/CMS1/config/database.php:1) if your MySQL credentials differ.
3. Make sure Apache `mod_rewrite` is enabled in XAMPP.
4. Open `http://localhost/CMS1/public`.

## Demo Accounts

- Admin: `admin@example.com` / `password123`
- User: `editor@example.com` / `password123`
