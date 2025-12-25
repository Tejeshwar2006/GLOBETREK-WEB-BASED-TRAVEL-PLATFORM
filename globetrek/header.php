<?php
include_once "db.php";
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>GlobeTrek</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
<nav class="navbar navbar-expand-lg navbar-dark bg-primary">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">GlobeTrek</a>

    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">

      
        <li class="nav-item">
          <a class="nav-link" href="packages.php">Packages</a>
        </li>

    
        <?php if(!isset($_SESSION['customer_id'])): ?>
          <li class="nav-item">
            <a class="nav-link" href="register.php">Register</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="login.php">Login</a>
          </li>

        <?php else: ?>
          <li class="nav-item">
            <a class="nav-link" href="bookings.php">My Bookings</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="feedback.php">Feedback</a>
          </li>

          <li class="nav-item">
            <a class="nav-link" href="logout.php">Logout</a>
          </li>
        <?php endif; ?>

        
        <li class="nav-item">
          <a class="nav-link" href="admin_login.php">Staff</a>
        </li>

      </ul>
    </div>
  </div>
</nav>

<div class="container py-4">

<?php
if (isset($_SESSION['flash'])) {
    echo '<div class="alert alert-'.($_SESSION['flash_type'] ?? 'info').' mb-3">
            '.htmlspecialchars($_SESSION['flash']).'
          </div>';
    unset($_SESSION['flash'], $_SESSION['flash_type']);
}
?>
