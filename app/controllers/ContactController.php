<?php

declare(strict_types=1);

require_once __DIR__ . '/../db/Database.php';
require_once __DIR__ . '/../helpers.php';

class ContactController {
    public function submit(): void {
        // Public endpoint: no login required.
        $name = trim((string)($_POST['name'] ?? ''));
        $email = trim((string)($_POST['email'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $message = trim((string)($_POST['message'] ?? ''));
        $token = (string)($_POST['csrf_token'] ?? '');


        if (!verify_csrf($token)) {
            http_response_code(400);
            echo 'Invalid CSRF token';
            return;
        }

        if ($name === '' || $email === '' || $phone === '' || $message === '') {
            http_response_code(400);
            echo 'All fields are required';
            return;
        }




        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            http_response_code(400);
            echo 'Invalid email';
            return;
        }

        // Phone is required
        if ($phone === '') {
            http_response_code(400);
            echo 'Phone is required';
            return;
        }


        $pdo = Database::instance();
        $stmt = $pdo->prepare(
            'INSERT INTO contact_messages (name, email, phone, message, status, created_at) VALUES (?,?,?,?,?,CURRENT_TIMESTAMP)'
        );
        $stmt->execute([$name, $email, $phone, $message, 'unread']);


        redirect('/blog/index.php?path=contact&sent=1');
    }
}

