<?php
session_start();
include 'db.php';
if (!isset($_SESSION['user_id'])) { header("Location: login.php"); exit(); }

$stmt = $pdo->query("SELECT b.*, u.first_name AS creator, u2.first_name AS updater 
                     FROM books b 
                     JOIN users u ON b.created_by=u.id 
                     LEFT JOIN users u2 ON b.updated_by=u2.id");
$books = $stmt->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
  <title>Books</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>.card-container { max-width: 800px; margin: 60px auto; }</style>
</head>
<body class="bg-light">
<div class="container card-container">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="card-title text-secondary mb-4 text-center">Books List</h3>
      <table class="table table-bordered">
        <thead class="table-light">
          <tr><th>Title</th><th>Author</th><th>Genre</th><th>Created By</th><th>Updated By</th><th>Actions</th></tr>
        </thead>
        <tbody>
          <?php foreach($books as $book): ?>
            <tr>
              <td><?= $book['title'] ?></td>
              <td><?= $book['author'] ?></td>
              <td><?= $book['genre'] ?></td>
              <td><?= $book['creator'] ?></td>
              <td><?= $book['updater'] ?? '—' ?></td>
              <td>
                <a href="edit_book.php?id=<?= $book['id'] ?>" class="btn btn-outline-warning btn-sm">Edit</a>
                <a href="delete_book.php?id=<?= $book['id'] ?>" class="btn btn-outline-danger btn-sm"
                   onclick="return confirm('Are you sure you want to delete this book?');">Delete</a>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
      <div class="text-center mt-3">
        <a href="index.php" class="btn btn-outline-secondary">Back to Dashboard</a>
      </div>
    </div>
  </div>
</div>
</body>
</html>
