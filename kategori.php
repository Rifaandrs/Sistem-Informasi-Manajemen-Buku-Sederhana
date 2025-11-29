<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'function.php';

$user_id = $_SESSION['user_id'];
$stmt = $conn->prepare("SELECT username, email, created_at FROM user WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user_data = $result->fetch_assoc();
$stmt->close();

// Paginasi
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Pencarian
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// CRUD dengan prepared statements
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $nama_kategori = $_POST['nama_kategori'];
        $deskripsi = $_POST['deskripsi'];

        $stmt = $conn->prepare("INSERT INTO kategori (nama_kategori, deskripsi) VALUES (?, ?)");
        $stmt->bind_param("ss", $nama_kategori, $deskripsi);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $nama_kategori = $_POST['nama_kategori'];
        $deskripsi = $_POST['deskripsi'];

        $stmt = $conn->prepare("UPDATE kategori SET nama_kategori=?, deskripsi=? WHERE id=?");
        $stmt->bind_param("ssi", $nama_kategori, $deskripsi, $id);
        $stmt->execute();
        $stmt->close();
    }
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM kategori WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: kategori.php?page=$page&search=$search");
    exit();
}

// Query dengan pencarian, paginasi, dan urutan terbaru
$query = "SELECT * FROM kategori WHERE nama_kategori LIKE ? ORDER BY created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);
$search_param = "%$search%";
$stmt->bind_param("sii", $search_param, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

// Total untuk paginasi
$total_stmt = $conn->prepare("SELECT COUNT(*) as total FROM kategori WHERE nama_kategori LIKE ?");
$total_stmt->bind_param("s", $search_param);
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_row = $total_result->fetch_assoc();
$total_pages = ceil($total_row['total'] / $limit);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Kategori - SIMBS</title>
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
            color: #333;
        }

        .navbar {
            background-color: var(--bs-primary) !important;
        }

        h2 {
            color: var(--bs-primary);
        }

        /* Table header */
        .table {
            background-color: transparent;
            border-collapse: separate;
            border-spacing: 0;
        }
        .table thead th {
            background-color: var(--bs-primary);
            color: #ffffff;
            border-color: var(--bs-primary);
        }
        .table th, .table td {
            border-top: 1px solid rgba(255,104,179,0.15);
        }

        /* Gunakan variasi pink untuk baris (ganti grey default) */
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #fff0f6; /* very light pink */
        }
        .table-striped tbody tr:nth-of-type(even) {
            background-color: #ffe6f4; /* slightly deeper light pink */
        }
        .table-striped tbody tr:hover {
            background-color: #ffd6ec; /* hover pink */
        }

        /* Tombol-pink konsisten */
        .btn-primary,
        .btn-secondary,
        .btn-success,
        .btn-warning,
        .btn-danger {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
            color: #ffffff;
        }
        .btn-primary:hover,
        .btn-secondary:hover,
        .btn-success:hover,
        .btn-warning:hover,
        .btn-danger:hover {
            background-color: var(--bs-primary-700);
            border-color: var(--bs-primary-700);
            color: #ffffff;
        }

        /* Pagination: teks putih, background pink */
        .pagination .page-link {
            color: #ffffff;
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }
        .pagination .page-link:hover {
            background-color: var(--bs-primary-700);
            border-color: var(--bs-primary-700);
            color: #ffffff;
        }
        .pagination .page-item.active .page-link {
            background-color: var(--bs-primary-700);
            border-color: var(--bs-primary-700);
            color: #ffffff;
        }

        .modal-header {
            background-color: var(--bs-primary);
            color: #ffffff;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 0.2rem rgba(255,104,179,0.18);
        }

        /* User info button */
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
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="index.php">SIMBS</a>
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
    <div class="container mt-4">
        <h2>Data Kategori</h2>
        <form method="GET" class="mb-3">
            <input type="text" name="search" placeholder="Cari nama kategori..." value="<?php echo htmlspecialchars($search); ?>" class="form-control d-inline w-50">
            <button type="submit" class="btn btn-secondary">Cari</button>
        </form>
        <button class="btn btn-success mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Kategori</button>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Nama Kategori</th>
                    <th>Deskripsi</th>
                    <th>Tanggal Input</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['nama_kategori']); ?></td>
                    <td><?php echo htmlspecialchars($row['deskripsi'] ?? ''); ?></td>
                    <td><?php echo $row['created_at']; ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#editModal" onclick="editCategory(<?php echo $row['id']; ?>, '<?php echo addslashes($row['nama_kategori']); ?>', '<?php echo addslashes($row['deskripsi'] ?? ''); ?>')">Edit</button>
                        <a href="?delete=<?php echo $row['id']; ?>&search=<?php echo urlencode($search); ?>&page=<?php echo $page; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Hapus?')">Hapus</a>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
        <!-- Paginasi -->
        <nav>
            <ul class="pagination">
                <?php for ($i = 1; $i <= $total_pages; $i++): ?>
                <li class="page-item <?php if ($i == $page) echo 'active'; ?>">
                    <a class="page-link" href="?page=<?php echo $i; ?>&search=<?php echo urlencode($search); ?>"><?php echo $i; ?></a>
                </li>
                <?php endfor; ?>
            </ul>
        </nav>
    </div>

    <!-- Modal Tambah -->
    <div class="modal fade" id="addModal">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5>Tambah Kategori</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="nama_kategori" placeholder="Nama Kategori" class="form-control mb-2" required>
                    <textarea name="deskripsi" placeholder="Deskripsi (opsional)" class="form-control"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="add" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Modal Edit -->
    <div class="modal fade" id="editModal">
        <div class="modal-dialog">
            <form method="POST" class="modal-content">
                <div class="modal-header">
                    <h5>Edit Kategori</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    <input type="text" name="nama_kategori" id="editNama" class="form-control mb-2" required>
                    <textarea name="deskripsi" id="editDeskripsi" placeholder="Deskripsi (opsional)" class="form-control"></textarea>
                </div>
                <div class="modal-footer">
                    <button type="submit" name="edit" class="btn btn-primary">Update</button>
                </div>
            </form>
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
    <script>
        function editCategory(id, nama, deskripsi) {
            document.getElementById('editId').value = id;
            document.getElementById('editNama').value = nama;
            document.getElementById('editDeskripsi').value = deskripsi;
        }
    </script>
</body>
</html>