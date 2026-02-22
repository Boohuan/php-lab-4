<?php
// public/index.php
// Front controller

// Start output buffering - allows headers to be sent even after content is generated
ob_start();

session_start();

require __DIR__ . '/../app/config.php';
require __DIR__ . '/../app/db.php';
require __DIR__ . '/../app/products.php';
require __DIR__ . '/../app/cart.php';
require __DIR__ . '/../app/auth.php';

$action = $_GET['action'] ?? 'home';

require __DIR__ . '/../app/views/header.php';

//This block of code basically handles a session timeout, which is set to 30 mins.
//It checks which user the session is tied to as well as their previous session activity the substracts the difference to get the remaining time
//If the remaining time is bigger than the session's given time, it ends the session.
if (isset($_SESSION['user']) && isset($_SESSION['last_activity'])) {
 $inactive = time() - $_SESSION['last_activity'];
 if ($inactive > SESSION_TIMEOUT) {
 $_SESSION = [];
 session_destroy();
 session_start();
 $_SESSION['timeout_message'] = 'Your session expired. Please login again.';
 header('Location: index.php?action=login');
 exit;
 }
}

//It checks the user's last activity and makes that the new time value.
if (isset($_SESSION['user'])) {
 $_SESSION['last_activity'] = time();
}

switch ($action) {
  case 'home':
    show_products();
    break;

  case 'add_to_cart':
    add_to_cart();
    break;

  case 'remove_from_cart':
    remove_from_cart();
    break;

  case 'cart':
    show_cart();
    break;

  case 'login':
    login();
    break;

  case 'register':
    register();
    break;

  case 'logout':
    logout();
    break;

  default:
    echo '<p>Page not found</p>';
}

require __DIR__ . '/../app/views/footer.php';

// Send the buffered output
ob_end_flush();
