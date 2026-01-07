<?php
require_once "includes/database.php";
session_start();

// Fetch user details (replace with session user_id if available)
$stmt = $conn->prepare("SELECT user_id, username, email, role, created_at FROM users WHERE user_id = :user_id");
$stmt->execute(['user_id' => $_SESSION['user_id'] ?? 1]); // fallback to 1 if no session
$user = $stmt->fetch(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Profile - UNIMY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
</head>
<body style="font-family:'Poppins', sans-serif;">

<!-- Navigation Bar -->
<nav class="navbar navbar-expand-lg navbar-dark bg-navy">
  <div class="container">
    <a class="navbar-brand fw-bold" href="index.php">UNIMY Notice Board</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="notices.php">Notices</a></li>
        <li class="nav-item"><a class="nav-link" href="class.php">Classes</a></li>
        <li class="nav-item"><a class="nav-link" href="lecturer.php">Lecturers</a></li>
        <li class="nav-item"><a class="nav-link active" href="profile.php"><i class="bi bi-person-circle fs-4"></i></a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Profile Section -->
<section class="py-5 bg-light text-dark">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">My Profile</h2>
    <div class="row justify-content-center">
      <div class="col-md-6">
        <div class="card shadow text-center">
          <div class="card-body">
            <i class="bi bi-person-circle display-4 text-primary mb-3"></i>
            <h4 class="card-title fw-bold"><?= htmlspecialchars($user['username']); ?></h4>
            <p class="card-text text-muted mb-2"><?= htmlspecialchars($user['email']); ?></p>
            <ul class="list-group list-group-flush text-start">
              <li class="list-group-item"><strong>Role:</strong> <?= htmlspecialchars($user['role']); ?></li>
              <li class="list-group-item"><strong>Joined:</strong> <?= date("d M Y", strtotime($user['created_at'])); ?></li>
              <li class="list-group-item"><strong>User ID:</strong> <?= htmlspecialchars($user['user_id']); ?></li>
            </ul>
            <!-- Logout Button -->
            <a href="login.php" class="btn btn-danger mt-3">
              <i class="bi bi-box-arrow-right"></i> Logout
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-navy text-white text-center py-3">
    <p>&copy; <?= date("Y"); ?> UNIMY School Notice Board | Powered by PHP & MySQL</p>
</footer>

</body>
</html>