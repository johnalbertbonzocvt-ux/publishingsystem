<?php
session_start();
include 'db.php';
?>
<!DOCTYPE html>
<html>
<head>
  <title>Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    .form-container {
      max-width: 400px;
      margin: 60px auto;
    }
  </style>
</head>
<body class="bg-light">
<div class="container form-container">
  <div class="card shadow-sm">
    <div class="card-body">
      <h3 class="card-title text-secondary text-center mb-4">Login</h3>
      <form method="POST">
        <div class="mb-3">
          <input type="email" name="email" class="form-control" placeholder="Email" required>
        </div>
        <div class="mb-3">
          <input type="password" name="password" class="form-control" placeholder="Password" required>
        </div>
        <div class="d-flex justify-content-between">
          <button type="submit" class="btn btn-outline-primary">Login</button>
          <a href="register.php" class="btn btn-outline-success">Register</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("SELECT * FROM users WHERE email=?");
    $stmt->execute([$_POST['email']]);
    $user = $stmt->fetch();
    if ($user && password_verify($_POST['password'], $user['password'])) {
        $_SESSION['user_id'] = $user['id'];
        header("Location: index.php");
    } else {
        echo "<div class='alert alert-danger text-center mt-3'>Invalid credentials!</div>";
    }
}
?>
