<?php
require_once "includes/database.php";

// --- Fetch Lecturers ---
$stmt = $conn->query("SELECT id, name, subject FROM lecturers ORDER BY name ASC");
$lecturers = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Lecturers - UNIMY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <!-- Bootstrap Icons -->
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
        <li class="nav-item"><a class="nav-link active" href="lecturer.php">Lecturers</a></li>
        <li class="nav-item"><a class="nav-link" href="search.php">Search</a></li>
        <li class="nav-item"><a class="nav-link" href="profile.php"><i class="bi bi-person-circle fs-4"></i></a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<header class="hero d-flex align-items-center text-center text-white">
  <div class="container">
    <h1 class="fw-bold">Our Lecturers</h1>
    <p class="lead">Meet the dedicated educators guiding UNIMY students.</p>
  </div>
</header>

<!-- Lecturers List -->
<section class="py-5 bg-light text-dark">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Lecturer Directory</h2>
    <div class="row">
      <?php if (!empty($lecturers)): ?>
        <?php foreach ($lecturers as $lecturer): ?>
          <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
              <div class="card-body text-center">
                <i class="bi bi-person-circle display-4 text-primary mb-3"></i>
                <h5 class="card-title fw-bold"><?= htmlspecialchars($lecturer['name']); ?></h5>
                <?php if (!empty($lecturer['subject'])): ?>
                  <p class="card-text text-muted"><?= htmlspecialchars($lecturer['subject']); ?></p>
                <?php else: ?>
                  <p class="card-text text-muted">Subject not specified</p>
                <?php endif; ?>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center">No lecturers found in the database.</p>
      <?php endif; ?>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="bg-navy text-white text-center py-3">
    <p>&copy; <?= date("Y"); ?> UNIMY School Notice Board | Powered by PHP & MySQL</p>
</footer>

</body>
</html>