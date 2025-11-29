<?php
session_start();
include 'function.php';  // Diperbarui dari db.php

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT id, username, password FROM user WHERE username = ?");
    $stmt->bind_param("s", $username);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['username'] = $user['username'];
            header("Location: index.php");
            exit;
        } else {
            $error = "password salah";
        }
    } else {
        $error = "username salah";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Login - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root{
            --bs-primary: #ff68b3;
            --bs-primary-700: #e84a92;
            --bs-pink-100: #fff0f6;
        }
        body {
            background: linear-gradient(135deg, #fff5fb 0%, #fde8f2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, "Helvetica Neue", Arial;
        }
        .container {
            max-width: 400px;
            margin: 0;
            background: #ffffff;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 8px 30px rgba(255,104,179,0.08);
            border: 1px solid rgba(255,104,179,0.12);
        }
        h2 { color: var(--bs-primary); text-align: center; margin-bottom: 18px; }

        /* Buttons pink */
        .btn-primary {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
            color: #fff;
        }
        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--bs-primary-700);
            border-color: var(--bs-primary-700);
            color: #fff;
        }

        /* Links */
        a { color: var(--bs-primary); }
        a:hover { color: var(--bs-primary-700); text-decoration: none; }

        /* Input focus pink */
        .form-control:focus {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 0.2rem rgba(255,104,179,0.18);
        }

        /* Alerts use pink variant */
        .alert-danger {
            background-color: #ffe6f0;
            color: #8a0033;
            border-color: rgba(255,104,179,0.2);
        }

        /* Full-width login button */
        .w-100 { width: 100% !important; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Login SIMBS</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>
        <form method="POST">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn btn-primary w-100">Login</button>
        </form>
        <p class="text-center mt-3"><a href="register.php">Belum punya akun? Register</a></p>
    </div>
</body>
</html>