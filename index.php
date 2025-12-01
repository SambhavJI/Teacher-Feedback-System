<?php
include 'config/db.php';
$teachers = $conn->query("SELECT * FROM teachers");
?>
<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>Teacher Feedback System</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>
  <div class="container">
    <header>
      <h1>Teacher Feedback System</h1>
      <a class="admin-link" href="admin/login.php">Admin Login</a>
    </header>
    <div class="intro-box">
  <h2>Welcome to the Teacher Feedback System</h2>
  <p>
    This platform allows students to rate teachers and write reviews anonymously.
    Your feedback helps improve teaching quality and overall academic experience.
  </p>
</div>


    <section class="teacher-list">
      <?php while($t = $teachers->fetch_assoc()): ?>
        <div class="teacher-card" data-id="<?= $t['id'] ?>">
          <img src="uploads/<?= $t['photo'] ? htmlspecialchars($t['photo']) : 'download.jpg' ?>" 
     alt="<?= htmlspecialchars($t['name']) ?>'s photo">


          <h3><?= htmlspecialchars($t['name']) ?></h3>
          <p class="dept"><?= htmlspecialchars($t['department']) ?></p>
          <div class="meta">
            <button class="rate-btn" data-id="<?= $t['id'] ?>">Rate Now</button>
            <button class="view-btn" data-id="<?= $t['id'] ?>">View Reviews</button>
            <div class="avg" id="avg-<?= $t['id'] ?>">
              <span class="avg-stars">
                <i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i><i class="far fa-star"></i>
              </span>
              Loading...
            </div>
          </div>
        </div>
      <?php endwhile; ?>
    </section>
  </div>

<div class="modal-overlay" id="rateModal">
    <div class="rating-modal">

        <span class="close-btn" onclick="closeModal()">×</span>

        <h2>Rate Teacher</h2>

        <div class="stars" id="starContainer">
            <i class="far fa-star" data-rating="1"></i>
            <i class="far fa-star" data-rating="2"></i>
            <i class="far fa-star" data-rating="3"></i>
            <i class="far fa-star" data-rating="4"></i>
            <i class="far fa-star" data-rating="5"></i>
        </div>

        <textarea id="reviewText" placeholder="Write a short review (optional)"></textarea>

        <input type="text" id="reviewName" placeholder="Your name (optional)">

        <button onclick="submitReview()">Submit</button>

    </div>
</div>

  <div id="reviewsPane" class="reviews-pane">
    <button id="closeReviews">Close</button>
    <h3 id="reviewsTitle">Reviews for <span id="teacherNameReviews"></span></h3>
    <div id="reviewsList"></div>
  </div>

  <script src="assets/js/script.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
</body>
</html>
