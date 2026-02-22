<?php
// app/auth.php

function login() {
  $error = null;

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $db = db();
    $stmt = $db->prepare('SELECT * FROM users WHERE email = ?');
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($password, $user['password_hash'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = $user; 

        $stmt = $db->prepare('SELECT product_id, quantity FROM saved_carts WHERE user_id = ?');
        $stmt->execute([$user['id']]);
        $savedItems = $stmt->fetchAll();

        if ($savedItems) {
            foreach ($savedItems as $item) {
                $_SESSION['cart'][$item['product_id']] = $item['quantity'];
            }
            $stmt = $db->prepare('DELETE FROM saved_carts WHERE user_id = ?');
            $stmt->execute([$user['id']]);
        }
      
        header('Location: index.php');
        exit;
    }

    $error = 'Invalid email or password.';
  }

  require __DIR__ . '/views/login.php';
}

function register() {
  $error = null;

  if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $pattern = '/^(?=.*[a-z])(?=.*[A-Z])(?=.*\d)(?=.*[^a-zA-Z0-9]).{8,}$/';
    if (!preg_match($pattern, $password)) {
      $error = 'Password must be at least 8 characters and include upper, lower,number, and symbol.';
    }  else {
      $db = db();
      $hash = password_hash($password, PASSWORD_DEFAULT);

      try {
        $stmt = $db->prepare('INSERT INTO users (email, password_hash) VALUES (?, ?)');
        $stmt->execute([$email, $hash]);

        // Redirect to login page
        header('Location: index.php?action=login');
        exit;

      } catch (PDOException $e) {
        $error = 'That email is already registered.';
      }
    }
  }

  require __DIR__ . '/views/register.php';
}

function logout() {
  // Clear session data
  $_SESSION = [];
  
  // Destroy the session cookie
  if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
  }
  
  if (!empty('cart') && !empty('user')) {
    
  }


  // Destroy session
  session_destroy();
  
  // Start fresh session
  session_start();
  
  // Redirect to home page
  header('Location: index.php');
  exit;
}
