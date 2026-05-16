<?php include 'db.php'; ?>
<!DOCTYPE html>
<html>
<head>
  <title>Register</title>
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
      <h3 class="card-title text-secondary text-center mb-4">Register</h3>
      <form method="POST">
        <div class="mb-2"><input type="text" name="first_name" class="form-control" placeholder="First Name" required></div>
        <div class="mb-2"><input type="text" name="last_name" class="form-control" placeholder="Last Name" required></div>
        <div class="mb-2"><input type="text" name="address" class="form-control" placeholder="Address"></div>
        <div class="mb-2"><input type="number" name="age" class="form-control" placeholder="Age"></div>
        <div class="mb-2"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
        <div class="mb-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
        <div class="d-flex justify-content-between">
          <button type="submit" class="btn btn-outline-success">Register</button>
          <a href="login.php" class="btn btn-outline-secondary">Back to Login</a>
        </div>
      </form>
    </div>
  </div>
</div>
</body>
</html>

<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $pdo->prepare("INSERT INTO users (first_name,last_name,address,age,email,password,created_at) 
                           VALUES (?,?,?,?,?,?,NOW())");
    $stmt->execute([
        $_POST['first_name'],
        $_POST['last_name'],
        $_POST['address'],
        $_POST['age'],
        $_POST['email'],
        password_hash($_POST['password'], PASSWORD_DEFAULT)
    ]);
    header("Location: login.php");
}
?>
