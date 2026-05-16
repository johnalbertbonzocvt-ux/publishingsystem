<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM books WHERE id=?");
$stmt->execute([$id]);
$book = $stmt->fetch();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("UPDATE books SET title=?, author=?, genre=?, updated_by=?, updated_at=NOW() WHERE id=?");
    $stmt->execute([$_POST['title'], $_POST['author'], $_POST['genre'], $_SESSION['user_id'], $id]);
    header("Location: books.php");
}
?>
<!DOCTYPE html>
<html>
<head>
  <title>Edit Book</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container card-container">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="card-title text-secondary mb-4 text-center">Edit Book</h3>
      <form method="POST">
        <div class="mb-2"><input type="text" name="title" class="form-control" placeholder="Title" required></div>
        <div class="mb-2"><input type="text" name="author" class="form-control" placeholder="Author" required></div>
        <div class="mb-2"><input type="text" name="genre" class="form-control" placeholder="Genre"></div>
        <div class="d-flex justify-content-between mt-3">
          <button type="submit" class="btn btn-outline-success">Save</button>
          <a href="books.php" class="btn btn-outline-secondary">Back to Books</a>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>
