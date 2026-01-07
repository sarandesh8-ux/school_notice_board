<?php
require_once "includes/database.php";

// Fetch all notices
$stmt = $conn->query("SELECT title, content, created_at, expiry_date, priority FROM notices ORDER BY created_at DESC");
$notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notices - School Notice Board</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Poppins font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body style="font-family:'Poppins', sans-serif; background-color:#121212; color:#e5e5e5;">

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
        <li class="nav-item"><a class="nav-link active" href="notices.php">Notices</a></li>
        <li class="nav-item"><a class="nav-link" href="search.php">Search</a></li>
        <li class="nav-item"><a class="nav-link" href="login.php">Login</a></li>
        <li class="nav-item"><a class="nav-link" href="register.php">Register</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Notices Section -->
<section class="container my-5">
    <h2 class="text-light mb-4">📢 All Notices</h2>
    <div class="row">
        <?php foreach ($notices as $notice): ?>
            <div class="col-md-6 mb-4">
                <div class="card bg-dark text-light shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title text-accent"><?= htmlspecialchars($notice['title']); ?></h5>
                        <p class="card-text"><?= nl2br(htmlspecialchars($notice['content'])); ?></p>
                        <p class="small text-muted">
                            Posted: <?= date("d M Y", strtotime($notice['created_at'])); ?> |
                            Expires: <?= date("d M Y", strtotime($notice['expiry_date'])); ?>
                        </p>
                        <span class="badge 
                            <?= ($notice['priority'] == 'High') ? 'bg-danger' : 
                               (($notice['priority'] == 'Medium') ? 'bg-warning text-dark' : 'bg-secondary'); ?>">
                            <?= $notice['priority']; ?> Priority
                        </span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- Footer -->
<footer class="bg-navy text-white text-center py-3">
    <p>&copy; <?= date("Y"); ?> UNIMY School Notice Board</p>
</footer>

</body>
</html>