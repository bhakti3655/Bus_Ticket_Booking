<?php
session_start();
require_once 'config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $database = new Database();
    $conn = $database->getConnection();

    $email = trim($_POST['email']);
    $errors = [];

    if (empty($email)) {
        $errors[] = "Email is required";
    } else {
        $check = $conn->prepare("SELECT * FROM users WHERE email = ?");
        $check->execute([$email]);

        if ($check->rowCount() > 0) {
            $user = $check->fetch(PDO::FETCH_ASSOC);

            // Generate token
            $token = bin2hex(random_bytes(32));
            $expires = date("Y-m-d H:i:s", strtotime("+1 hour"));

            // Store token in DB
            $stmt = $conn->prepare("UPDATE users SET reset_token = ?, reset_expires = ? WHERE id = ?");
            $stmt->execute([$token, $expires, $user['id']]);

            // Send reset link (here just display, in real project use PHPMailer)
            $resetLink = "http://localhost/bus/reset_password.php?token=" . $token;
            $_SESSION['success'] = "Password reset link has been sent! (For demo: <a href='$resetLink'>Click here</a>)";
        } else {
            $errors[] = "Email not found in system";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Forgot Password</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <section class="section" style="margin-top:100px;">
        <div class="container">
            <div class="form-container">
                <h2 class="section-title">Forgot Password</h2>

                <?php if (!empty($errors)): ?>
                    <div class="alert alert-danger">
                        <ul>
                            <?php foreach ($errors as $e): ?>
                                <li><?php echo $e; ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <?php if (isset($_SESSION['success'])): ?>
                    <div class="alert alert-success">
                        <?php echo $_SESSION['success']; unset($_SESSION['success']); ?>
                    </div>
                <?php endif; ?>

                <form method="POST" action="">
                    <div class="form-group">
                        <label>Email Address *</label>
                        <input type="email" name="email" class="form-control" required>
                    </div>
                    <button type="submit" class="btn btn-primary" style="width:100%;">Send Reset Link</button>
                </form>
            </div>
        </div>
    </section>
</body>
</html>
