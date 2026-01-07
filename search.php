<?php
require_once "includes/database.php";

$results = [];
$query = "";

if (isset($_GET['q']) && !empty($_GET['q'])) {
    $query = trim($_GET['q']);
    $stmt = $conn->prepare("SELECT title, content, created_at, expiry_date, priority 
                            FROM notices 
                            WHERE title LIKE :search OR content LIKE :search 
                            ORDER BY created_at DESC");
    $stmt->execute(['search' => "%$query%"]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Search Notices - UNIMY</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Poppins font -->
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
        <li class="nav-item"><a class="nav-link" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="notices.php">Notices</a></li>
        <li class="nav-item"><a class="nav-link active" href="search.php">Search</a></li>
        <li class="nav-item">
          <a class="nav-link" href="profile.php"><i class="bi bi-person-circle fs-4"></i></a>
        </li>
      </ul>
    </div>
  </div>
</nav>

<!-- Search Section -->
<section class="py-5 bg-light text-dark">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Search Notices</h2>
    <form method="get" class="mb-5">
      <div class="input-group">
        <input type="text" name="q" class="form-control" placeholder="Enter keyword..." value="<?= htmlspecialchars($query); ?>">
        <button class="btn btn-primary" type="submit"><i class="bi bi-search"></i> Search</button>
      </div>
    </form>

    <div class="row">
      <?php if (!empty($results)): ?>
        <?php foreach ($results as $notice): ?>
          <div class="col-md-4 mb-4">
            <div class="card shadow h-100">
              <div class="card-body">
                <h5 class="card-title fw-bold">
                  <?= htmlspecialchars($notice['title']); ?>
                  <?php if ($notice['priority'] == 'High'): ?>
                    <span class="badge bg-danger ms-2">High Priority</span>
                  <?php endif; ?>
                </h5>
                <p class="card-text"><?= nl2br(htmlspecialchars($notice['content'])); ?></p>
                <p class="text-muted small">
                  Posted: <?= date("d M Y", strtotime($notice['created_at'])); ?><br>
                  <?php if (!empty($notice['expiry_date'])): ?>
                    Expires: <?= date("d M Y", strtotime($notice['expiry_date'])); ?>
                  <?php endif; ?>
                </p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php elseif (!empty($query)): ?>
        <p class="text-center">No notices found for "<strong><?= htmlspecialchars($query); ?></strong>".</p>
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