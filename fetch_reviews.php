<?php
include 'config/db.php';
header('Content-Type: application/json; charset=utf-8');

$teacher_id = isset($_GET['teacher_id']) ? (int)$_GET['teacher_id'] : 0;
if ($teacher_id <= 0) {
    echo json_encode(['status'=>'error','message'=>'Invalid teacher']);
    exit;
}

$stmt = $conn->prepare("SELECT id,rating,review,username,created_at FROM reviews WHERE teacher_id = ? ORDER BY created_at DESC");
$stmt->bind_param("i", $teacher_id);
$stmt->execute();
$res = $stmt->get_result();
$reviews = $res->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$stmt2 = $conn->prepare("SELECT AVG(rating) as avg_rating, COUNT(*) as cnt FROM reviews WHERE teacher_id = ?");
$stmt2->bind_param("i",$teacher_id);
$stmt2->execute();
$r2 = $stmt2->get_result()->fetch_assoc();
$stmt2->close();

echo json_encode(['status'=>'success','reviews'=>$reviews,'avg'=>round((float)$r2['avg_rating'],2),'count'=> (int)$r2['cnt'] ]);
?>
