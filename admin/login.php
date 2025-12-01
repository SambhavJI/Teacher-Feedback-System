<?php
session_start();
include '../config/db.php';

$msg = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    $stmt = $conn->prepare("SELECT id,username,password FROM admins WHERE username = ? LIMIT 1");
    $stmt->bind_param("s",$username);
    $stmt->execute();
    $res = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($res && $password === $res['password']) {
        $_SESSION['admin'] = $res['username'];
        header("Location: dashboard.php");
        exit;
    } else {
        $msg = "Invalid username or password";
    }
}
?>

<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Admin Login</title>
<link rel="stylesheet" href="../assets/css/style.css">

<style>
body {
    background: linear-gradient(135deg, #1e3a8a, #1d4ed8, #3b82f6);
    height: 100vh;
    margin: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    font-family: "Segoe UI", sans-serif;
}

.login-card {
    width: 380px;
    background: white;
    padding: 35px 40px;
    border-radius: 14px;
    box-shadow: 0 6px 30px rgba(0,0,0,0.25);
    text-align: center;
}

.login-card h2 {
    margin-bottom: 20px;
    color: #1e3a8a;
    font-weight: 600;
}

.login-card input {
    width: 100%;
    padding: 12px;
    margin: 12px 0;
    font-size: 16px;
    border: 2px solid #d1d5db;
    border-radius: 8px;
    transition: 0.25s ease;
}

.login-card input:focus {
    border-color: #2563eb;
    box-shadow: 0 0 6px rgba(37,99,235,0.4);
}

.login-card button {
    width: 100%;
    padding: 12px;
    margin-top: 10px;
    background: #1d4ed8;
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 17px;
    cursor: pointer;
    transition: 0.25s ease;
}

.login-card button:hover {
    background: #1e40af;
}

.error-box {
    background: #fee2e2;
    color: #b91c1c;
    padding: 10px;
    border-radius: 6px;
    margin-top: 15px;
    font-size: 14px;
}

.back-link {
    margin-top: 18px;
    display: block;
    text-decoration: none;
    color: #1d4ed8;
    font-weight: 500;
}
.back-link:hover {
    text-decoration: underline;
}
</style>

</head>
<body>

<div class="login-card">
    <h2>Admin Login</h2>

    <form method="post">
        <input name="username" placeholder="Enter username" required>
        <input name="password" type="password" placeholder="Enter password" required>
        <button type="submit">Login</button>
    </form>

    <?php if($msg): ?>
        <div class="error-box"><?= htmlspecialchars($msg) ?></div>
    <?php endif; ?>

    <a class="back-link" href="../index.php">← Back to Website</a>
</div>

</body>
</html>
