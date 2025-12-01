<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header("Location: login.php"); exit;
}
include '../config/db.php';

$sql = "SELECT t.id, t.name, AVG(r.rating) AS avg_rating, COUNT(r.id) AS total_reviews
        FROM teachers t
        LEFT JOIN reviews r ON t.id = r.teacher_id
        GROUP BY t.id ORDER BY t.name";
$res = $conn->query($sql);

$allReviews = $conn->query("
    SELECT r.id, r.teacher_id, r.rating, r.review, r.username, r.created_at,
           t.name AS teacher_name
    FROM reviews r
    JOIN teachers t ON r.teacher_id = t.id
    ORDER BY r.created_at DESC
");
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Dashboard</title>
<link rel="stylesheet" href="../assets/css/style.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>

<body>

<div class="container">
    
    <div class="dashboard-container">
        <h1>Admin Dashboard</h1>

        <p class="admin-welcome">
            Logged in as: <b><?= htmlspecialchars($_SESSION['admin']) ?></b> 
            | <a href="logout.php" class="admin-logout-link">Logout</a>
        </p>

        <a href="add_teacher.php" class="admin-add-button">
           <i class="fas fa-plus-circle"></i> Add New Teacher
        </a>

        <hr class="admin-hr">
        
        <h2>Teacher Statistics</h2>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Teacher</th>
                        <th>Average Rating</th>
                        <th>Total Reviews</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($row = $res->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td>
                            <?= $row['avg_rating'] ? number_format($row['avg_rating'],2) . ' <i class="fas fa-star"></i>' : 'N/A' ?>
                        </td>
                        <td><?= $row['total_reviews'] ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

        <hr class="admin-hr">

        <h2>All Reviews</h2>

        <div class="table-responsive">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Teacher</th>
                        <th>Rating</th>
                        <th>Review</th>
                        <th>Student</th>
                        <th>Date</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($r = $allReviews->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($r['teacher_name']) ?></td>
                        <td><?= intval($r['rating']) ?> <i class="fas fa-star"></i></td>
                        <td><?= nl2br(htmlspecialchars($r['review'])) ?></td>
                        <td><?= htmlspecialchars($r['username']) ?></td>
                        <td><?= htmlspecialchars($r['created_at']) ?></td>
                        <td>
                            <a href="delete_review.php?id=<?= intval($r['id']) ?>"
                               class="delete-review-link"
                               onclick="return confirm('Delete this review permanently?')">
                                Delete
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

</body>
</html>
