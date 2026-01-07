<?php
require_once "includes/database.php";
session_start();

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);

    // Fetch user by username
    $stmt = $conn->prepare("SELECT user_id, username, email, password, role 
                            FROM users 
                            WHERE username = :username");
    $stmt->execute(['username' => $username]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    // Direct comparison (no hashing)
    if ($user && $password === $user['password']) {
        $_SESSION['user_id'] = $user['user_id'];
        $_SESSION['username'] = $user['username'];
        $_SESSION['role'] = $user['role'];

        // Redirect to homepage
        header("Location: index.php");
        exit;
    } else {
        $error = "Invalid username or password.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - UNIMY Notice Board</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="font-family:'Poppins', sans-serif;">

<nav class="navbar navbar-expand-lg navbar-dark bg-navy">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">UNIMY Notice Board</a>
  </div>
</nav>

<section class="py-5 bg-light text-dark">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Login</h2>
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow">
          <div class="card-body">
            <?php if (!empty($error)): ?>
              <div class="alert alert-danger"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>
            <form method="POST" action="login.php">
              <div class="mb-3">
                <label for="username" class="form-label fw-bold">Username</label>
                <input type="text" class="form-control" id="username" name="username" required>
              </div>
              <div class="mb-3">
                <label for="password" class="form-label fw-bold">Password</label>
                <input type="password" class="form-control" id="password" name="password" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">Login</button>
            </form>
            <div class="mt-3 text-center">
              <a href="forgot_password.php" class="text-decoration-none">Forgot Password?</a>
            </div>
          </div>
        </div>
        <p class="text-center mt-3">
          Don’t have an account? <a href="register.php">Register here</a>
        </p>
      </div>
    </div>
  </div>
</section>

<footer class="bg-navy text-white text-center py-3">
    <p>&copy; <?= date("Y"); ?> UNIMY School Notice Board | Powered by PHP & MySQL</p>
</footer>

</body>
</html>