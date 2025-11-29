<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
}
include 'function.php';

// Ambil data user dari database
$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT username, email, created_at FROM user WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
$stmt->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Dashboard - SIMBS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        :root {
            --bs-primary: #ff68b3;
            --bs-primary-rgb: 255, 104, 179;
            --bs-pink-100: #f8d7da;
        }
        body { 
            background: linear-gradient(135deg, #ffe0ec 0%, #f8d7da 100%);
        }
        .card { 
            margin: 20px;
            border-color: #ff68b3;
            box-shadow: 0 4px 6px rgba(255, 104, 179, 0.1);
        }
        .navbar {
            background-color: #ff68b3 !important;
        }
        .btn-primary {
            background-color: #ff68b3;
            border-color: #ff68b3;
        }
        .btn-primary:hover {
            background-color: #e84a92;
            border-color: #e84a92;
        }
        h1 {
            color: #ff68b3;
        }
        .user-info-btn {
            background: none;
            border: none;
            color: white;
            cursor: pointer;
            text-decoration: underline;
            padding: 0;
        }
        .user-info-btn:hover {
            color: #f0f0f0;
        }
        .modal-header {
            background-color: #ff68b3;
            color: white;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">SIMBS</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    <button class="user-info-btn" data-bs-toggle="modal" data-bs-target="#userModal">
                        Selamat datang, <?php echo htmlspecialchars($_SESSION['username']); ?>!
                    </button>
                </span>
                <a class="nav-link" href="buku.php">Buku</a>
                <a class="nav-link" href="kategori.php">Kategori</a>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
    <div class="container">
        <h1 class="text-center mt-4">Selamat Datang di SIMBS</h1>
        <p class="text-center">Sistem Informasi Manajemen Buku Sederhana</p>
        <div class="row">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Kelola Buku</h5>
                        <p class="card-text">Tambah, edit, dan hapus data buku.</p>
                        <a href="buku.php" class="btn btn-primary">Lihat Buku</a>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Kelola Kategori</h5>
                        <p class="card-text">Tambah, edit, dan hapus kategori buku.</p>
                        <a href="kategori.php" class="btn btn-primary">Lihat Kategori</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal User Info -->
    <div class="modal fade" id="userModal" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Profil Pengguna</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="alert alert-info" role="alert">
                        <strong>Username:</strong> <?php echo htmlspecialchars($user_data['username']); ?><br>
                        <strong>Email:</strong> <?php echo htmlspecialchars($user_data['email']); ?><br>
                        <strong>Bergabung:</strong> <?php echo htmlspecialchars($user_data['created_at']); ?><br>
                        <strong>Status:</strong> <span class="badge bg-primary">Admin</span>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>