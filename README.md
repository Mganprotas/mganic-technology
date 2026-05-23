# Mganic Technology (Plain PHP)
A modern, futuristic, responsive tech blogging website.

## Tech
- PHP (plain)
- SQLite (initial)
- Bootstrap (CDN)

## Requirements
- PHP 8+ with PDO SQLite enabled
- Apache (XAMPP) with URL access to `/blog/index.php`

## Install / Run (XAMPP)
1. Put this folder in: `C:\xampp\htdocs\blog`
2. Start Apache
3. Open browser:
   - `http://localhost/blog/index.php?path=home`

## Admin credentials (seeded)
- Username: `mganicadmin`
- Password: `Admin@123`

After login, open Dashboard and manage posts/categories via the admin links.

## Database
SQLite file is auto-created at:
- `blog/database/mganic_technology.sqlite`

Schema is created automatically on first request.

## Notes
- This is a demo implementation. For production, add proper file upload handling,
  CSRF hardening, rate limiting, and escaping/validation review.

