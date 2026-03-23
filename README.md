# MVC PHP Project

This is a custom MVC (Model-View-Controller) PHP project.

## How to Run Locally
Run the following commands in your terminal:
```bash
mysql -u root < database.sql
```
```bash
php -S localhost:8080 -t public/
```

**Default Login Credentials:**
- **Username:** `admin`
- **Password:** `admin`

## Project Structure

- `app/` - Contains Controllers and Models.
- `Core/` - Core components like routing and database connection management.
- `public/` - The document root containing `index.php`. It also stores static assets like CSS, images, and JavaScript files.
- `views/` - Contains the presentation logic (HTML/PHP templates).
- `routes.php` - Map URLs to specific controllers and actions.
- `database.sql` - Dump of the database structure to get started.
