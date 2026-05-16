<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'];

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("DELETE FROM books WHERE id=?");
    $stmt->execute([$id]);
    header("Location: books.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <title>Confirm Delete</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container card-container">
  <div class="card shadow-sm">
    <div class="card-body text-center">
      <h3 class="card-title text-danger mb-4">Confirm Deleti    on</h3>
      <p class="text-muted">Are you sure you want to delete this book?</p>
      <form method="POST">
        <button type="submit" class="btn btn-outline-danger">Yes, Delete</button>
        <a href="books.php" class="btn btn-outline-secondary">Cancel</a>
      </form>
    </div>
  </div>
</div>
</body>
</html>
