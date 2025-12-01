<?php
include "../config/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');

    $name = $_POST['name'];
    $department = $_POST['department'];

    $photo = "";
    if (!empty($_FILES['photo']['name'])) {
        $targetDir = "../uploads/";
        if (!is_dir($targetDir)) mkdir($targetDir);

        $photo = time() . "_" . basename($_FILES['photo']['name']);
        $targetFile = $targetDir . $photo;

        move_uploaded_file($_FILES['photo']['tmp_name'], $targetFile);
    }

    $stmt = $conn->prepare("INSERT INTO teachers (name, department, photo) VALUES (?, ?, ?)");
    $stmt->bind_param("sss", $name, $department, $photo);

    if ($stmt->execute()) {
        echo json_encode(['status' => 'success', 'message' => 'Teacher added successfully!']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Failed to add teacher.']);
    }
    $stmt->close();
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Add Teacher</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

</head>
<body>

<div class="form-card">
    <h2>Add Teacher</h2>
    <a class="back-link" href="dashboard.php"><i class="fas fa-arrow-left"></i> Back to Dashboard</a>

    <form id="addTeacherForm" action="" method="POST" enctype="multipart/form-data">

        <label for="teacherName">Teacher Name:</label>
        <input type="text" id="teacherName" name="name" placeholder="Enter teacher name" required>

        <label for="department">Department:</label>
        <input type="text" id="department" name="department" placeholder="Enter department" required>

        <label for="photo">Upload Photo:</label>
        <input type="file" id="photo" name="photo">

        <button type="submit"><i class="fas fa-user-plus"></i> Add Teacher</button>
    </form>
</div>

<script>
$(document).ready(function() {
    $('#addTeacherForm').on('submit', function(e) {
        e.preventDefault();

        const formData = new FormData(this);

        $.ajax({
            url: '',
            type: 'POST',
            data: formData,
            contentType: false,
            processData: false,
            dataType: 'json',
            success: function(response) {
                if (response.status === 'success') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Success!',
                        text: response.message,
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = 'dashboard.php';
                    });
                } else {
                    Swal.fire({
                        icon: 'error',
                        title: 'Error!',
                        text: response.message || 'Something went wrong.',
                    });
                }
            },
            error: function(xhr, status, error) {
                Swal.fire({
                    icon: 'error',
                    title: 'Network Error!',
                    text: 'Could not connect to the server.',
                });
            }
        });
    });
});
</script>

</body>
</html>
