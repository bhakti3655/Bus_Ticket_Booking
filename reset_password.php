<?php
session_start();
require_once 'config/database.php';

$database = new Database();
$conn = $database->getConnection();

$errors = [];
$success = "";

// Step 0: Check token from URL
if (!isset($_GET['token'])) {
    die("Invalid password reset link.");
}

$token = $_GET['token'];

// Step 1: Verify token in DB
$stmt = $conn->prepare("SELECT * FROM users WHERE reset_token = ? AND reset_expires > NOW() LIMIT 1");
$stmt->execute([$token]);
$user = $stmt->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("This reset link is invalid or has expired.");
}

// Step 2: Handle form submit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $password = $_POST['password'] ?? '';
    $confirm  = $_POST['confirm'] ?? '';

    if (empty($password) || empty($confirm)) {
        $errors[] = "All fields are required.";
    } elseif ($password !== $confirm) {
        $errors[] = "Passwords do not match.";
    } elseif (strlen($password) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (empty($errors)) {
        // Hash password
        $hashed = password_hash($password, PASSWORD_DEFAULT);

        // Update password and clear reset_token
        $update = $conn->prepare("UPDATE users SET password = ?, reset_token = NULL, reset_expires = NULL WHERE id = ?");
        $update->execute([$hashed, $user['id']]);

        $success = "✅ Your password has been reset successfully. <a href='login.php'>Login here</a>.";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Reset Password</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<section class="section" style="margin-top:100px;">
    <div class="container">
        <div class="form-container">
            <h2 class="section-title">Reset Password</h2>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-danger">
                    <ul>
                        <?php foreach ($errors as $e): ?>
                            <li><?php echo htmlspecialchars($e); ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
            <?php else: ?>
                <form method="POST">
                    <div class="form-group">
                        <label>New Password *</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="form-group">
                        <label>Confirm Password *</label>
                        <input type="password" name="confirm" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Reset Password</button>
                </form>
            <?php endif; ?>
        </div>
    </div>
</section>
</body>
</html>
