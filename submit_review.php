<?php
include 'config/db.php';

header('Content-Type: application/json; charset=utf-8');

$teacher_id = isset($_POST['teacher_id']) ? (int)$_POST['teacher_id'] : 0;
$rating = isset($_POST['rating']) ? (int)$_POST['rating'] : 0;
$review = isset($_POST['review']) ? trim($_POST['review']) : null;
$username = isset($_POST['username']) ? trim($_POST['username']) : null;

if ($teacher_id <= 0 || $rating < 1 || $rating > 5) {
    echo json_encode(['status'=>'error','message'=>'Invalid data']);
    exit;
}

$stmt = $conn->prepare("INSERT INTO reviews (teacher_id, rating, review, username) VALUES (?, ?, ?, ?)");
$stmt->bind_param("iiss", $teacher_id, $rating, $review, $username);
if ($stmt->execute()) {
    echo json_encode(['status'=>'success']);
} else {
    echo json_encode(['status'=>'error','message'=>'DB error']);
}
$stmt->close();
?>
