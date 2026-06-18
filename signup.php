<?php
require_once 'config.php';
$msg = "";
$msg_class = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $names = trim($_POST['names']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $national_id = trim($_POST['national_id']);
    $password = password_hash(trim($_POST['password']), PASSWORD_BCRYPT);

    $stmt = $conn->prepare("INSERT INTO admins (names, email, phone, national_id, password) VALUES (?, ?, ?, ?, ?)");
    $stmt->bind_param("sssss", $names, $email, $phone, $national_id, $password);

    if ($stmt->execute()) {
        $msg = "Account created successfully! <a href='index.php'>Login here</a>";
        $msg_class = "alert-success";
    } else {
        $msg = "Error processing sign up. ID or Email might already exist.";
        $msg_class = "alert-danger";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>MAGERWA - Admin Sign Up</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: linear-gradient(135deg, #1e3c72, #2a5298); min-height: 100vh; display: flex; align-items: center; }
        .card { border-radius: 15px; }
    </style>
</head>
<body>
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card p-4 shadow">
                <h3 class="text-center fw-bold text-primary mb-3">Admin Registration</h3>
                <?php if($msg): ?>
                    <div class="alert <?= $msg_class ?>"><?= $msg ?></div>
                <?php endif; ?>
                <form action="" method="POST">
                    <div class="mb-3"><label class="form-label">Full Names</label><input type="text" name="names" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Phone Number</label><input type="text" name="phone" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">National ID</label><input type="text" name="national_id" class="form-control" required></div>
                    <div class="mb-3"><label class="form-label">Password</label><input type="password" name="password" class="form-control" required></div>
                    <button type="submit" class="btn btn-success w-100 py-2 fw-bold">Register Admin</button>
                    <div class="text-center mt-3"><a href="index.php" class="text-decoration-none small fw-bold">Back to Login</a></div>
                </form>
            </div>
        </div>
    </div>
</div>
</body>
</html>