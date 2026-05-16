<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .card-container { max-width: 600px; margin: 60px auto; }
  </style>
</head>
<body class="bg-light">
<div class="container card-container">
  <div class="card shadow-sm">
    <div class="card-body text-center">
      <h3 class="card-title text-secondary mb-4">Publishing Dashboard</h3>
      <p class="text-muted">Welcome to your publishing system. Choose an action below.</p>
      <div class="d-flex justify-content-around mt-4">
        <a href="books.php" class="btn btn-outline-secondary">View Books</a>
        <a href="add_book.php" class="btn btn-outline-success">Add Book</a>
        <a href="logout.php" class="btn btn-outline-danger">Logout</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
