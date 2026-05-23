<?php
// Mganic Technology — single entry point + router
require __DIR__ . '/app/bootstrap.php';

$path = $_GET['path'] ?? '';
$path = trim($path, '/');

// Normalize default routes
if ($path === '') {
    $route = 'home';
} else {
    $route = $path;
}

// Basic routing table
switch ($route) {
    case '':
    case 'home':
        require __DIR__ . '/app/views/pages/home.php';
        break;

    case 'about':
        require __DIR__ . '/app/views/pages/about.php';
        break;

    case 'blog':
        require __DIR__ . '/app/views/pages/blog.php';
        break;

    case 'ai-tools':
        require __DIR__ . '/app/views/pages/ai_tools.php';
        break;

    case 'funny-tech-facts':
        require __DIR__ . '/app/views/pages/funny_facts.php';
        break;

    case 'cybersecurity':
        require __DIR__ . '/app/views/pages/cybersecurity.php';
        break;

    case 'contact':
        require __DIR__ . '/app/views/pages/contact.php';
        break;

    case 'contact-submit':
        require __DIR__ . '/app/controllers/ContactController.php';
        (new ContactController())->submit();
        break;

    case 'admin-messages':
        require __DIR__ . '/app/actions/admin/messages.php';
        break;

    case 'admin-comments':
        require __DIR__ . '/app/actions/admin/comments.php';
        break;

    case 'admin-likes':
        require __DIR__ . '/app/actions/admin/likes.php';
        break;



    case 'auth/login':
        require __DIR__ . '/app/views/auth/login.php';
        break;

    case 'auth/register':
        require __DIR__ . '/app/views/auth/register.php';
        break;

    case 'auth/logout':
        require __DIR__ . '/app/controllers/AuthController.php';
        (new AuthController())->logout();
        break;

    case 'auth/reset':
        // Handles both reset request and reset confirm based on query params.
        if (!empty($_GET['token'])) {
            require __DIR__ . '/app/views/auth/reset.php';
        } else {
            require __DIR__ . '/app/views/auth/reset_request.php';
        }
        break;



    case 'dashboard':
        require __DIR__ . '/app/views/dashboard.php';
        break;

    // Post pages: /post/{slug}
    default:
        if (preg_match('#^post/([a-zA-Z0-9\-]+)$#', $route, $m)) {
            $slug = $m[1];
            require __DIR__ . '/app/views/pages/post.php';
            break;
        }


        // Fallback
        http_response_code(404);
        require __DIR__ . '/app/views/errors/404.php';
        break;
}

