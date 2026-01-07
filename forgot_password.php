<?php
require_once "includes/database.php";
session_start();

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);

    // Check if email exists
    $stmt = $conn->prepare("SELECT user_id FROM users WHERE email = :email");
    $stmt->execute(['email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($user) {
        // In a real system, generate a reset token and send email
        $message = "Password reset instructions have been sent to your email.";
    } else {
        $message = "No account found with that email.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password - UNIMY Notice Board</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body style="font-family:'Poppins', sans-serif;">

<nav class="navbar navbar-expand-lg navbar-dark bg-navy">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">UNIMY Notice Board</a>
  </div>
</nav>

<section class="py-5 bg-light text-dark">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Forgot Password</h2>
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow">
          <div class="card-body">
            <?php if (!empty($message)): ?>
              <div class="alert alert-info"><?= htmlspecialchars($message); ?></div>
            <?php endif; ?>
            <form method="POST" action="forgot_password.php">
              <div class="mb-3">
                <label for="email" class="form-label fw-bold">Enter your email</label>
                <input type="email" class="form-control" id="email" name="email" required>
              </div>
              <button type="submit" class="btn btn-primary w-100">Reset Password</button>
            </form>
          </div>
        </div>
        <p class="text-center mt-3">
          <a href="login.php">Back to Login</a>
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