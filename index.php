<?php
require_once "includes/database.php";

// Fetch latest notices
$stmt = $conn->query("SELECT title, content, created_at, expiry_date, priority 
                      FROM notices 
                      ORDER BY created_at DESC LIMIT 5");
$notices = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>School Notice Board - UNIMY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Poppins font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    <link rel="stylesheet" href="assets/css/style.css">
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
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="notices.php">Notices</a></li>
        <li class="nav-item"><a class="nav-link" href="class.php">My Classes</a></li>
        <li class="nav-item"><a class="nav-link" href="search.php">Search</a></li>
        <!-- Profile Icon -->
        <li class="nav-item">
          <a class="nav-link" href="profile.php">
            <i class="bi bi-person-circle fs-4"></i>
          </a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section with Background Image -->
<header class="hero d-flex align-items-center text-center text-white">
  <div class="container">
    <h1 class="fw-bold">Welcome to UNIMY School Notice Board</h1>
    <p class="lead">Stay updated with announcements, exams, and class schedules.</p>
    <!-- New Button -->
    <a href="classes.php" class="btn btn-primary btn-lg mt-3">
      <i class="bi bi-journal-bookmark"></i> My Classes
    </a>
  </div>
</header>

<!-- About UNIMY Section -->
<section class="about py-5 bg-light">
  <div class="container">
    <div class="row align-items-center">
      <!-- Image -->
      <div class="col-md-6 mb-4 mb-md-0">
        <img src="assets/images/unimy-campus.jpg" alt="UNIMY Campus" class="img-fluid rounded shadow">
      </div>
      <!-- Text -->
      <div class="col-md-6">
        <h2 class="fw-bold">About UNIMY</h2>
        <p class="text-dark">
          University Malaysia of Computer Science & Engineering (UNIMY) is a premier institution 
          dedicated to nurturing future leaders in technology. With a strong focus on computer science, 
          engineering, and cybersecurity, UNIMY provides students with hands-on experience, modern facilities, 
          and industry-driven learning to prepare them for the digital future.
        </p>
        <p class="text-dark">
          Our mission is to empower students with knowledge, creativity, and innovation, ensuring they 
          are ready to meet the challenges of tomorrow’s world.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Video Section -->
<section class="py-5 bg-dark text-white text-center">
  <div class="container">
    <h2 class="fw-bold mb-4">UNIMY2024</h2>
    <video class="w-100 rounded shadow" controls>
      <source src="assets/images/videoplayback.mp4" type="video/mp4">
      Your browser does not support the video tag.
    </video>
    <p class="mt-3">Celebrating innovation and excellence at UNIMY in 2024.</p>
  </div>
</section>

<!-- Footer -->
<footer class="bg-navy text-white text-center py-3">
    <p>&copy; <?= date("Y"); ?> UNIMY School Notice Board | Powered by PHP & MySQL</p>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>