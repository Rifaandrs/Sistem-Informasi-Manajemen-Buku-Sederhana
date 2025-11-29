<?php
session_start();
include 'function.php';  // Diperbarui dari db.php

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    // Validasi panjang password
    if (strlen($password) < 8) {
        $error = "password harus mengandung minimal 8 karakter";
    } else {
        // Cek duplikasi username atau email
        $stmt = $conn->prepare("SELECT id FROM user WHERE username = ? OR email = ?");
        $stmt->bind_param("ss", $username, $email);
        $stmt->execute();
        $result = $stmt->get_result();
        if ($result->num_rows > 0) {
            $error = "username atau email sudah terdaftar, gunakan yang lain";
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO user (username, password, email) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $hashed_password, $email);
            if ($stmt->execute()) {
                header("Location: login.php");
                exit;
            } else {
                $error = "Registrasi gagal!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Register - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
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
            margin: 0;
        }

        .container {
            max-width: 420px;
            margin: 24px;
            background: #ffffff;
            padding: 28px;
            border-radius: 10px;
            box-shadow: 0 10px 30px rgba(255,104,179,0.08);
            border: 1px solid rgba(255,104,179,0.12);
        }

        h2 {
            color: var(--bs-primary);
            text-align: center;
            margin-bottom: 18px;
        }

        /* Tombol pink */
        .btn-primary {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
            color: #ffffff;
        }
        .btn-primary:hover,
        .btn-primary:focus {
            background-color: var(--bs-primary-700);
            border-color: var(--bs-primary-700);
            color: #ffffff;
        }

        /* Fokus input */
        .form-control:focus {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 0.2rem rgba(255,104,179,0.18);
        }

        /* Alerts pink variant */
        .alert-danger {
            background-color: #ffe6f4;
            color: #7a0a3a;
            border-color: rgba(255,104,179,0.18);
        }

        /* Link warna pink */
        a { color: var(--bs-primary); }
        a:hover { color: var(--bs-primary-700); text-decoration: none; }

        /* Full-width button */
        .w-100 { width: 100% !important; }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">Register SIMBS</h2>
        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
        <?php endif; ?>
        <form method="POST" onsubmit="return validateForm()">
            <div class="mb-3">
                <label>Username</label>
                <input type="text" name="username" class="form-control" required autocomplete="username">
            </div>
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required autocomplete="email">
            </div>
            <div class="mb-3">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary w-100">Register</button>
        </form>
        <p class="text-center mt-3"><a href="login.php">Sudah punya akun? Login</a></p>
    </div>
    <script>
        function validateForm() {
            const password = document.querySelector('input[name="password"]').value;
            if (password.length < 8) {
                alert("password harus mengandung minimal 8 karakter");
                return false;
            }
            return true;
        }
    </script>
</body>
</html>