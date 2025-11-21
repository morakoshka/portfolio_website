<?php
require __DIR__ . '/../src/config.php';

// Start the session
session_start();

// Include the header
include __DIR__ . '/../src/views/header.php';

// Determine the requested page
$page = isset($_GET['page']) ? $_GET['page'] : 'home';

// Route to the appropriate controller based on the requested page
switch ($page) {
    case 'upload':
        include __DIR__ . '/upload.php';
        break;
    case 'gallery':
        include __DIR__ . '/gallery.php';
        break;
    case 'about':
        include __DIR__ . '/about.php';
        break;
    case 'comments':
        include __DIR__ . '/comments.php';
        break;

    case 'home':
        include __DIR__ . '/home.php';
        break;

    default:
        include __DIR__ . '/home.php';
        break;
}

// Include the footer
include __DIR__ . '/../src/views/footer.php';
?>