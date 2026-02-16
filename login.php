<?php
session_start();
include 'db_connect.php';

// Check which role was clicked (Admin or User)
$role = isset($_GET['role']) ? $_GET['role'] : 'user';
$title = ($role == 'admin') ? "Admin Login" : "Donor Login";

if(isset($_POST['login'])) {
    $username = $_POST['username'];
    $password = $_POST['password'];

    if ($role == 'admin') {
        // Admin Login Logic
        $sql = "SELECT * FROM Admin_Users WHERE username='$username' AND password='$password'";
        $result = $conn->query($sql);
        if($result->num_rows > 0){
            $_SESSION['user'] = $username;
            header("location: dashboard.php"); // Go to Admin Dashboard
        } else {
            $error = "Invalid Admin Credentials!";
        }
    } else {
        // User/Donor Login Logic (Dummy for now, or link to donor table)
        // For this project, we can just redirect users to the Request page
        $_SESSION['user_role'] = 'donor';
        header("location: request_blood.php");
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title><?php echo $title; ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f6f9; height: 100vh; display: flex; align-items: center; justify-content: center; }
        .login-card { width: 400px; padding: 40px; background: white; border-radius: 15px; box-shadow: 0 10px 30px rgba(0,0,0,0.1); }
        .btn-custom { background: #e63946; color: white; border: none; }
        .btn-custom:hover { background: #d62828; }
    </style>
</head>
<body>
    <div class="login-card text-center">
        <h2 class="mb-3 text-danger fw-bold"><?php echo $title; ?></h2>
        <p class="text-muted mb-4">Please sign in to continue</p>

        <?php if(isset($error)) { echo "<div class='alert alert-danger'>$error</div>"; } ?>

        <form method="POST">
            <div class="mb-3 text-start">
                <label>Username / ID</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3 text-start">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" name="login" class="btn btn-custom w-100 py-2">Login</button>
        </form>
        
        <div class="mt-3">
            <a href="index.php" class="text-decoration-none text-muted">← Back to Home</a>
        </div>
    </div>
</body>
</html>