<?php
require_once "includes/database.php";

// --- Add Class ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_class'])) {
    $day          = $_POST['day'];
    $exam_date    = $_POST['exam_date'];
    $time         = $_POST['time'];
    $programme    = $_POST['programme'];
    $subject_code = $_POST['subject_code'];
    $subject_name = $_POST['subject_name'];
    $lecturer     = $_POST['lecturer'];
    $student_count= $_POST['student_count'];
    $venue        = $_POST['venue'];

    $stmt = $conn->prepare("INSERT INTO exam_schedule 
        (day, exam_date, time, programme, subject_code, subject_name, lecturer, student_count, venue) 
        VALUES (:day, :exam_date, :time, :programme, :subject_code, :subject_name, :lecturer, :student_count, :venue)");
    $stmt->execute([
        'day' => $day,
        'exam_date' => $exam_date,
        'time' => $time,
        'programme' => $programme,
        'subject_code' => $subject_code,
        'subject_name' => $subject_name,
        'lecturer' => $lecturer,
        'student_count' => $student_count,
        'venue' => $venue
    ]);

    header("Location: class.php?msg=Class+Added");
    exit;
}

// --- Delete Class ---
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM exam_schedule WHERE id = :id");
    $stmt->execute(['id' => $id]);

    header("Location: class.php?msg=Class+Deleted");
    exit;
}

// --- Fetch Classes ---
$stmt = $conn->query("SELECT id, day, exam_date, time, programme, subject_code, subject_name, lecturer, student_count, venue 
                      FROM exam_schedule ORDER BY exam_date ASC, time ASC");
$classes = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Classes - UNIMY</title>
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
        <li class="nav-item"><a class="nav-link active" href="class.php">Classes</a></li>
        <li class="nav-item"><a class="nav-link" href="search.php">Search</a></li>
        <li class="nav-item"><a class="nav-link" href="profile.php"><i class="bi bi-person-circle fs-4"></i></a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero Section -->
<header class="hero d-flex align-items-center text-center text-white">
  <div class="container">
    <h1 class="fw-bold">Exam & Class Schedule</h1>
    <p class="lead">View and manage upcoming classes and exams.</p>
  </div>
</header>

<!-- Add Class Form -->
<section class="py-5 bg-light">
  <div class="container">
    <h2 class="fw-bold mb-4">Add New Class</h2>
    <form method="post">
      <input type="hidden" name="add_class" value="1">
      <div class="row">
        <div class="col-md-6 mb-3"><label class="form-label">Day</label><input type="text" name="day" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Date</label><input type="date" name="exam_date" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Time</label><input type="text" name="time" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Programme</label><input type="text" name="programme" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Subject Code</label><input type="text" name="subject_code" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Subject Name</label><input type="text" name="subject_name" class="form-control" required></div>
        <div class="col-md-6 mb-3"><label class="form-label">Lecturer</label><input type="text" name="lecturer" class="form-control" required></div>
        <div class="col-md-3 mb-3"><label class="form-label">No. of Students</label><input type="number" name="student_count" class="form-control" required></div>
        <div class="col-md-9 mb-3"><label class="form-label">Venue</label><input type="text" name="venue" class="form-control" required></div>
      </div>
      <button type="submit" class="btn btn-success">Add Class</button>
    </form>
  </div>
</section>

<!-- Classes List -->
<section class="py-5 bg-light text-dark">
  <div class="container">
    <h2 class="fw-bold text-center mb-4">Scheduled Classes</h2>
    <div class="row">
      <?php if (!empty($classes)): ?>
        <?php foreach ($classes as $class): ?>
          <div class="col-md-6 mb-4">
            <div class="card shadow h-100">
              <div class="card-body">
                <h5 class="card-title fw-bold">
                  <?= htmlspecialchars($class['subject_name']); ?> 
                  <span class="badge bg-primary"><?= htmlspecialchars($class['programme']); ?></span>
                </h5>
                <p class="card-text">
                  <strong>Code:</strong> <?= htmlspecialchars($class['subject_code']); ?><br>
                  <strong>Lecturer:</strong> <?= htmlspecialchars($class['lecturer']); ?><br>
                  <strong>Day:</strong> <?= htmlspecialchars($class['day']); ?> | 
                  <strong>Date:</strong> <?= date("d M Y", strtotime($class['exam_date'])); ?><br>
                  <strong>Time:</strong> <?= htmlspecialchars($class['time']); ?><br>
                  <strong>Students:</strong> <?= htmlspecialchars($class['student_count']); ?><br>
                  <strong>Venue:</strong> <?= htmlspecialchars($class['venue']); ?>
                </p>
                <a href="class.php?delete=<?= $class['id']; ?>" 
                   class="btn btn-sm btn-danger"
                   onclick="return confirm('Delete this class?');">
                   Delete
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      <?php else: ?>
        <p class="text-center">No classes scheduled at the moment.</p>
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