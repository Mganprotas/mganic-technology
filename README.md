# Mganic Technology (Plain PHP)
A modern, futuristic, responsive tech blogging website.

## Tech
- PHP (plain)
- SQLite (initial)
- Bootstrap (CDN)

## Requirements
- PHP 8+
- PDO + MySQL extension enabled (this project uses MySQL via PDO)
- Apache (Namecheap shared hosting)

## Install / Run (local XAMPP)
1. Put this folder in: `C:\xampp\htdocs\blog`
2. Start Apache
3. Create/prepare your MySQL database and update DB settings in `app/config.php`
4. Open browser:
   - `http://localhost/blog/index.php?path=home`


## Admin credentials (seeded)
- Username: `mganicadmin`
- Password: `Admin@123`

After login, open Dashboard and manage posts/categories via the admin links.

## Database (MySQL)
Schema is created automatically on first request (runs `app/db/migrate.php`).

You must set these in `app/config.php` or via your hosting environment variables:
- `DB_HOST`
- `DB_NAME`
- `DB_USER`
- `DB_PASS`

(Defaults in `app/config.php` target XAMPP local development.)


## Notes
- This is a demo implementation. For production, add proper file upload handling,
  CSRF hardening, rate limiting, and escaping/validation review.

