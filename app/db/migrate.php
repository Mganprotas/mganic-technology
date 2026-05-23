<?php

declare(strict_types=1);

require_once __DIR__ . '/Database.php';

// For safety: disable emulated prepares and require strict errors is handled in Database.php


$pdo = Database::instance();

// MySQL schema

// Note: if you already have SQLite db files, they will no longer be used after this change.


$schema = [
    // Users (admins only login)
    "CREATE TABLE IF NOT EXISTS users (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        username VARCHAR(120) NOT NULL UNIQUE,
        email VARCHAR(190) NOT NULL UNIQUE,
        password_hash VARCHAR(255) NOT NULL,
        profile_picture VARCHAR(255) NULL,
        is_admin TINYINT(1) NOT NULL DEFAULT 0,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // Categories
    "CREATE TABLE IF NOT EXISTS categories (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        name VARCHAR(190) NOT NULL UNIQUE,
        image VARCHAR(255) NULL,
        video VARCHAR(255) NULL,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",


    // Blog posts
    "CREATE TABLE IF NOT EXISTS blog_posts (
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
        CONSTRAINT fk_blog_posts_category FOREIGN KEY (category_id) REFERENCES categories(id) ON DELETE SET NULL,
        CONSTRAINT fk_blog_posts_author FOREIGN KEY (author_id) REFERENCES users(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",


    // Comments
    "CREATE TABLE IF NOT EXISTS comments (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        user_id INT UNSIGNED NULL,
        post_id INT UNSIGNED NULL,
        message TEXT NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        INDEX idx_comments_user (user_id),
        INDEX idx_comments_post (post_id),
        CONSTRAINT fk_comments_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL,
        CONSTRAINT fk_comments_post FOREIGN KEY (post_id) REFERENCES blog_posts(id) ON DELETE SET NULL
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // Likes (per-user tracking)
    "CREATE TABLE IF NOT EXISTS likes (
        user_id INT UNSIGNED NULL,
        post_id INT UNSIGNED NOT NULL,

        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (user_id, post_id),
        INDEX idx_likes_post (post_id),
        CONSTRAINT fk_likes_user FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        CONSTRAINT fk_likes_post FOREIGN KEY (post_id) REFERENCES blog_posts(id) ON DELETE CASCADE
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // Site settings (admin-managed logo)
    "CREATE TABLE IF NOT EXISTS site_settings (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        site_logo_path VARCHAR(255) NULL,
        updated_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
        PRIMARY KEY (id)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",

    // Contact messages (customer messages from contact page)
    "CREATE TABLE IF NOT EXISTS contact_messages (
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
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",


    // Password resets
    "CREATE TABLE IF NOT EXISTS password_resets (
        id INT UNSIGNED NOT NULL AUTO_INCREMENT,
        email VARCHAR(190) NOT NULL,
        token_hash VARCHAR(255) NOT NULL,
        expires_at DATETIME NOT NULL,
        created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
        PRIMARY KEY (id),
        INDEX idx_password_resets_email (email),
        INDEX idx_password_resets_expires (expires_at)
    ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4",
];


foreach ($schema as $sql) {
    $pdo->exec($sql);
}

// --- Compatibility migration (older DBs) ---
// Some existing installations may have a `categories` table without `image` and/or `video` columns.
// Add them if they are missing to avoid runtime SQL errors.
try {
    $colStmt = $pdo->query("SHOW COLUMNS FROM categories LIKE 'image'");
    $hasImage = (bool)$colStmt->fetch();

    $colStmt = $pdo->query("SHOW COLUMNS FROM categories LIKE 'video'");
    $hasVideo = (bool)$colStmt->fetch();

    if (!$hasImage) {
        $pdo->exec('ALTER TABLE categories ADD COLUMN image VARCHAR(255) NULL');
    }
    if (!$hasVideo) {
        $pdo->exec('ALTER TABLE categories ADD COLUMN video VARCHAR(255) NULL');
    }
} catch (Throwable $e) {
    // If `SHOW COLUMNS` is not supported by the current DB driver, ignore.
    // The CREATE TABLE above covers fresh installs.
}


// Ensure admin exists
$adminEmail = 'admin@mganic.tech';
$adminUsername = 'mganicadmin';
$adminPasswordHash = password_hash('Admin@123', PASSWORD_BCRYPT);

$adminCheck = $pdo->prepare('SELECT id FROM users WHERE email = ? AND is_admin = 1 LIMIT 1');
$adminCheck->execute([$adminEmail]);
$adminRow = $adminCheck->fetch();

if (!$adminRow) {
    $pdo->beginTransaction();

    $stmt = $pdo->prepare('INSERT INTO users (username,email,password_hash,is_admin) VALUES (?,?,?,1)');
    $stmt->execute([$adminUsername, $adminEmail, $adminPasswordHash]);
    $adminId = (int)$pdo->lastInsertId();

    $pdo->commit();
} else {
    $adminId = (int)$adminRow['id'];
}

// Seed categories + sample posts if empty
$count = (int)$pdo->query('SELECT COUNT(*) AS c FROM blog_posts')->fetch()['c'];

    if ($count === 0) {
    $pdo->beginTransaction();

    // Compatibility: ensure blog_posts has media_type/video columns
    try {
        $colStmt = $pdo->query("SHOW COLUMNS FROM blog_posts LIKE 'media_type'");
        $hasMediaType = (bool)$colStmt->fetch();
        if (!$hasMediaType) {
            $pdo->exec("ALTER TABLE blog_posts ADD COLUMN media_type VARCHAR(20) NOT NULL DEFAULT 'image'");
        }
        $colStmt = $pdo->query("SHOW COLUMNS FROM blog_posts LIKE 'video'");
        $hasVideo = (bool)$colStmt->fetch();
        if (!$hasVideo) {
            $pdo->exec('ALTER TABLE blog_posts ADD COLUMN video VARCHAR(255) NULL');
        }
    } catch (Throwable $e) {
        // ignore
    }

    $categories = [

        'Smartphones',
        'AI Tools',
        'Funny Tech Facts',
        'Cybersecurity',
        'Tech News',
        'Tech Tutorials'
    ];

    $catIds = [];
    $catStmt = $pdo->prepare('INSERT INTO categories (name) VALUES (?) ON DUPLICATE KEY UPDATE name=name');
    foreach ($categories as $name) {
        $catStmt->execute([$name]);
        $idStmt = $pdo->prepare('SELECT id FROM categories WHERE name=? LIMIT 1');
        $idStmt->execute([$name]);
        $catIds[$name] = (int)($idStmt->fetch()['id'] ?? 0);
    }

    $now = date('Y-m-d H:i:s');

    $posts = [
        [
            'title' => 'Best Smartphone Tips for 2026: Battery, Camera & Storage',
            'slug' => 'best-smartphone-tips-2026-battery-camera-storage',
            'category' => 'Smartphones',
            'image' => '/blog/public/images/placeholder-smartphone.jpg',
            'content' => 'Smartphones are powerful… but small habits make a huge difference. In this guide, you’ll learn practical settings to save battery, protect your camera sensor, and manage storage like a pro.\n\nYou will also find quick troubleshooting for overheating and app lag.'
        ],
        [
            'title' => 'AI Tools You Can Use Today (Beginner Friendly)',
            'slug' => 'ai-tools-you-can-use-today-beginner-friendly',
            'category' => 'AI Tools',
            'image' => '/blog/public/images/placeholder-ai.jpg',
            'content' => 'AI is now everywhere—write better, summarize faster, and brainstorm ideas. This article lists useful AI tools and how to use them ethically and efficiently.'
        ],
        [
            'title' => 'Funny Tech Fact: Your Keyboard Collects More Germs Than You Think',
            'slug' => 'funny-tech-fact-your-keyboard-collects-germs',
            'category' => 'Funny Tech Facts',
            'image' => '/blog/public/images/placeholder-keyboard.jpg',
            'content' => 'Tech is fun… and sometimes surprisingly disgusting. Let’s break down a few lighthearted tech facts and simple cleaning tips.'
        ],
        [
            'title' => 'Cybersecurity Tip: Stop Reusing Passwords (Here’s an Easy Fix)',
            'slug' => 'cybersecurity-tip-stop-reusing-passwords-easy-fix',
            'category' => 'Cybersecurity',
            'image' => '/blog/public/images/placeholder-security.jpg',
            'content' => 'Password reuse is a major risk. Learn how to use a password manager or create a simple passphrase strategy for safer logins.'
        ],
        [
            'title' => 'Tech News Roundup: What’s Trending This Week',
            'slug' => 'tech-news-roundup-whats-trending-this-week',
            'category' => 'Tech News',
            'image' => '/blog/public/images/placeholder-news.jpg',
            'content' => 'From AI updates to smartphone launches, here’s a quick roundup of the biggest tech stories and what they mean for you.'
        ],
        [
            'title' => 'Technology Tutorial: Build a Simple Blog Search in PHP',
            'slug' => 'technology-tutorial-build-a-simple-blog-search-in-php',
            'category' => 'Tech Tutorials',
            'image' => '/blog/public/images/placeholder-tutorial.jpg',
            'content' => 'This tutorial walks you through building a search feature using PHP + SQLite, with prepared statements and clean UI patterns.'
        ],
    ];

    $postStmt = $pdo->prepare(
        'INSERT INTO blog_posts (title,slug,content,media_type,image,video,category_id,author_id,created_at,updated_at)
         VALUES (?,?,?,?,?,?,?, ?,?,?,?)'
    );

    foreach ($posts as $p) {
        // Seed as image posts by default
        $mediaType = 'image';
        $video = null;

        $postStmt->execute([
            $p['title'],
            $p['slug'],
            $p['content'],
            $mediaType,
            $p['image'],
            $video,
            $catIds[$p['category']] ?? null,
            $adminId,
            $now,
            $now,
        ]);
    }


    $pdo->commit();
}

// Compatibility: ensure contact_messages has `phone`
try {
    $colStmt = $pdo->query("SHOW COLUMNS FROM contact_messages LIKE 'phone'");
    $hasPhone = (bool)$colStmt->fetch();
    if (!$hasPhone) {
        $pdo->exec('ALTER TABLE contact_messages ADD COLUMN phone VARCHAR(50) NULL');
    }
} catch (Throwable $e) {
    // ignore
}

// Ensure one settings row exists

$settingsCount = (int)$pdo->query('SELECT COUNT(*) AS c FROM site_settings')->fetch()['c'];
if ($settingsCount === 0) {
    $pdo->exec("INSERT INTO site_settings (site_logo_path) VALUES (NULL)");
}

