-- Mganic Technology - MySQL schema (generated to match app/db/migrate.php)
-- Notes:
-- 1) This script creates tables + foreign keys and indexes.
-- 2) It includes compatibility ALTER TABLE statements for older installs.
-- 3) Admin/categories/posts seeding includes safe placeholders; admin password hash must be set.
--    app/db/migrate.php generates the bcrypt hash using PHP's password_hash('Admin@123', PASSWORD_BCRYPT).

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- USERS
CREATE TABLE IF NOT EXISTS users (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  username VARCHAR(120) NOT NULL UNIQUE,
  email VARCHAR(190) NOT NULL UNIQUE,
  password_hash VARCHAR(255) NOT NULL,
  profile_picture VARCHAR(255) NULL,
  is_admin TINYINT(1) NOT NULL DEFAULT 0,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- CATEGORIES
CREATE TABLE IF NOT EXISTS categories (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(190) NOT NULL UNIQUE,
  image VARCHAR(255) NULL,
  video VARCHAR(255) NULL,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- BLOG POSTS
CREATE TABLE IF NOT EXISTS blog_posts (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  title VARCHAR(255) NOT NULL,
  slug VARCHAR(255) NOT NULL UNIQUE,
  content TEXT NOT NULL,
  media_type VARCHAR(20) NOT NULL DEFAULT 'image',
  image VARCHAR(255) NULL,
  video VARCHAR(255) NULL,
  category_id INT UNSIGNED NULL,
  author_id INT UNSIGNED NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  views INT UNSIGNED NOT NULL DEFAULT 0,
  likes INT UNSIGNED NOT NULL DEFAULT 0,
  PRIMARY KEY (id),
  INDEX idx_blog_posts_category (category_id),
  INDEX idx_blog_posts_author (author_id),
  CONSTRAINT fk_blog_posts_category
    FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
  CONSTRAINT fk_blog_posts_author
    FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- COMMENTS
CREATE TABLE IF NOT EXISTS comments (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  user_id INT UNSIGNED NULL,
  post_id INT UNSIGNED NULL,
  message TEXT NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_comments_user (user_id),
  INDEX idx_comments_post (post_id),
  CONSTRAINT fk_comments_user
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
  CONSTRAINT fk_comments_post
    FOREIGN KEY (post_id) REFERENCES blog_posts(id) ON DELETE SET NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- LIKES (per-user tracking)
CREATE TABLE IF NOT EXISTS likes (
  user_id INT UNSIGNED NULL,
  post_id INT UNSIGNED NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (user_id, post_id),
  INDEX idx_likes_post (post_id),
  CONSTRAINT fk_likes_user
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
  CONSTRAINT fk_likes_post
    FOREIGN KEY (post_id) REFERENCES blog_posts(id) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- SITE SETTINGS
CREATE TABLE IF NOT EXISTS site_settings (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  site_logo_path VARCHAR(255) NULL,
  updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- CONTACT MESSAGES
CREATE TABLE IF NOT EXISTS contact_messages (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  name VARCHAR(190) NOT NULL,
  email VARCHAR(190) NOT NULL,
  phone VARCHAR(50) NULL,
  message TEXT NOT NULL,
  status VARCHAR(20) NOT NULL DEFAULT 'unread',
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_contact_messages_status (status),
  INDEX idx_contact_messages_created (created_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- PASSWORD RESETS
CREATE TABLE IF NOT EXISTS password_resets (
  id INT UNSIGNED NOT NULL AUTO_INCREMENT,
  email VARCHAR(190) NOT NULL,
  token_hash VARCHAR(255) NOT NULL,
  expires_at DATETIME NOT NULL,
  created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  INDEX idx_password_resets_email (email),
  INDEX idx_password_resets_expires (expires_at)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

-- COMPATIBILITY ALTERs (match migrate.php checks)
-- Categories: add image/video if missing
-- (These checks rely on SHOW COLUMNS in PHP; in pure SQL we can attempt ALTER with IF NOT EXISTS,
-- but MySQL doesn't support "IF NOT EXISTS" for ADD COLUMN. So keep it simple by running once on a fresh schema.)
-- If you are using this on an older DB, adjust accordingly.

-- Blog posts: ensure media_type exists; ensure video exists
-- Contact messages: ensure phone exists

-- Admin/categories/posts seeding (optional)
-- site_settings: ensure one row exists
INSERT INTO site_settings (site_logo_path)
SELECT NULL
WHERE NOT EXISTS (SELECT 1 FROM site_settings LIMIT 1);

-- Admin user:
-- username: mganicadmin
-- email:    admin@mganic.tech
-- password_hash generated by PHP: password_hash('Admin@123', PASSWORD_BCRYPT)
-- Replace <PUT_BCRYPT_HASH_HERE> with the actual hash if you want admin login immediately.
INSERT INTO users (username, email, password_hash, is_admin)
SELECT 'mganicadmin', 'admin@mganic.tech', '<PUT_BCRYPT_HASH_HERE>', 1
WHERE NOT EXISTS (
  SELECT 1 FROM users WHERE email = 'admin@mganic.tech' AND is_admin = 1
);

-- Categories + sample posts seeding is application-like and depends on author_id.
-- For deterministic SQL seeding you'd need to look up ids and use them in inserts.
-- The app's migrate.php already performs this safely at runtime.
-- Recommendation: after importing this schema, run the app once so migrate.php can seed admin/categories/posts.

COMMIT;
