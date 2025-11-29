<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
include 'function.php';

// Ambil data user dari database
$user_id = $_SESSION['user_id'];
$stmt_user = $conn->prepare("SELECT username, email, created_at FROM user WHERE id = ?");
$stmt_user->bind_param("i", $user_id);
$stmt_user->execute();
$result_user = $stmt_user->get_result();
$user_data = $result_user->fetch_assoc();
$stmt_user->close();

// Fungsi untuk upload gambar
function uploadImage($file) {
    $target_dir = "uploads/";
    if (!is_dir($target_dir)) {
        mkdir($target_dir, 0755, true);
    }
    $file_name = basename($file["name"]);
    $file_type = strtolower(pathinfo($file_name, PATHINFO_EXTENSION));
    $new_file_name = time() . "_" . uniqid() . "." . $file_type;
    $target_file = $target_dir . $new_file_name;

    $allowed_types = ['jpg', 'jpeg', 'png'];
    if (!in_array($file_type, $allowed_types)) {
        return false;
    }
    if ($file["size"] > 2000000) {
        return false;
    }
    if (move_uploaded_file($file["tmp_name"], $target_file)) {
        return $target_file;
    }
    return false;
}

// Paginasi
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Pencarian
$search = isset($_GET['search']) ? trim($_GET['search']) : '';

// CRUD dengan prepared statements
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    if (isset($_POST['add'])) {
        $judul = $_POST['judul'];
        $penulis = $_POST['penulis'];
        $tahun = (int)$_POST['tahun'];
        $halaman = (int)$_POST['halaman'];
        $bahasa = $_POST['bahasa'];
        $sinopsis = $_POST['sinopsis'];
        $gambar = '';
        if (!empty($_FILES['gambar']['name'])) {
            $gambar = uploadImage($_FILES['gambar']);
            if (!$gambar) {
                echo "<script>alert('Upload gambar gagal. Pastikan file gambar valid dan ukuran < 2MB.');</script>";
                $gambar = '';
            }
        }
        $kategori_id = (int)$_POST['kategori_id'];

        $stmt = $conn->prepare("INSERT INTO buku (judul, penulis, tahun_terbit, halaman, bahasa, sinopsis, gambar, kategori_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("sssisssi", $judul, $penulis, $tahun, $halaman, $bahasa, $sinopsis, $gambar, $kategori_id);
        $stmt->execute();
        $stmt->close();
    } elseif (isset($_POST['edit'])) {
        $id = (int)$_POST['id'];
        $judul = $_POST['judul'];
        $penulis = $_POST['penulis'];
        $tahun = (int)$_POST['tahun'];
        $halaman = (int)$_POST['halaman'];
        $bahasa = $_POST['bahasa'];
        $sinopsis = $_POST['sinopsis'];
        $gambar = $_POST['existing_gambar'];
        if (!empty($_FILES['gambar']['name'])) {
            $new_gambar = uploadImage($_FILES['gambar']);
            if ($new_gambar) {
                $gambar = $new_gambar;
                if (!empty($_POST['existing_gambar']) && file_exists($_POST['existing_gambar'])) {
                    unlink($_POST['existing_gambar']);
                }
            } else {
                echo "<script>alert('Upload gambar gagal. Gambar lama tetap digunakan.');</script>";
            }
        }
        $kategori_id = (int)$_POST['kategori_id'];

        $stmt = $conn->prepare("UPDATE buku SET judul=?, penulis=?, tahun_terbit=?, halaman=?, bahasa=?, sinopsis=?, gambar=?, kategori_id=? WHERE id=?");
        $stmt->bind_param("sssisssii", $judul, $penulis, $tahun, $halaman, $bahasa, $sinopsis, $gambar, $kategori_id, $id);
        $stmt->execute();
        $stmt->close();
    }
}
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt_select = $conn->prepare("SELECT gambar FROM buku WHERE id=?");
    $stmt_select->bind_param("i", $id);
    $stmt_select->execute();
    $result_select = $stmt_select->get_result();
    if ($row = $result_select->fetch_assoc()) {
        if (!empty($row['gambar']) && file_exists($row['gambar'])) {
            unlink($row['gambar']);
        }
    }
    $stmt_select->close();

    $stmt = $conn->prepare("DELETE FROM buku WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: buku.php?page=$page&search=$search");
    exit();
}

// Query dengan pencarian, paginasi, dan urutan terbaru
$query = "SELECT buku.*, kategori.nama_kategori, kategori.deskripsi AS kategori_deskripsi FROM buku LEFT JOIN kategori ON buku.kategori_id = kategori.id WHERE buku.judul LIKE ? OR buku.penulis LIKE ? ORDER BY buku.created_at DESC LIMIT ? OFFSET ?";
$stmt = $conn->prepare($query);
$search_param = "%$search%";
$stmt->bind_param("ssii", $search_param, $search_param, $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();

// Total untuk paginasi
$total_stmt = $conn->prepare("SELECT COUNT(*) as total FROM buku WHERE judul LIKE ? OR penulis LIKE ?");
$total_stmt->bind_param("ss", $search_param, $search_param);
$total_stmt->execute();
$total_result = $total_stmt->get_result();
$total_row = $total_result->fetch_assoc();
$total_pages = ceil($total_row['total'] / $limit);

$categories = $conn->query("SELECT * FROM kategori");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Buku - SIMBS</title>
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
        }
        .navbar {
            background-color: var(--bs-primary) !important;
        }
        h2 {
            color: var(--bs-primary);
        }
        .table {
            background-color: transparent;
            border-collapse: separate;
            border-spacing: 0;
        }
        .table thead th {
            background-color: var(--bs-primary);
            color: white;
            border-color: var(--bs-primary);
        }
        .table th, .table td {
            border-top: 1px solid rgba(255,104,179,0.15);
        }
        /* Gunakan variasi pink untuk baris */
        .table-striped tbody tr:nth-of-type(odd) {
            background-color: #fff0f6;
        }
        .table-striped tbody tr:nth-of-type(even) {
            background-color: #ffe6f4;
        }
        .table-striped tbody tr:hover {
            background-color: #ffd6ec;
        }
        .btn-primary {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
            color: white;
        }
        .btn-primary:hover {
            background-color: var(--bs-primary-700);
            border-color: var(--bs-primary-700);
        }
        .btn-warning {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
            color: white;
        }
        .btn-warning:hover {
            background-color: var(--bs-primary-700);
            border-color: var(--bs-primary-700);
        }
        .btn-danger {
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
            color: white;
        }
        .btn-danger:hover {
            background-color: var(--bs-primary-700);
            border-color: var(--bs-primary-700);
        }
        .pagination .page-link {
            color: white;
            background-color: var(--bs-primary);
            border-color: var(--bs-primary);
        }
        .pagination .page-link:hover {
            color: white;
            background-color: var(--bs-primary-700);
            border-color: var(--bs-primary-700);
        }
        .pagination .page-item.active .page-link {
            background-color: var(--bs-primary-700);
            border-color: var(--bs-primary-700);
        }
        .modal-header {
            background-color: var(--bs-primary);
            color: white;
        }
        .form-control:focus {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 0.2rem rgba(255, 104, 179, 0.25);
        }
        .form-select:focus {
            border-color: var(--bs-primary);
            box-shadow: 0 0 0 0.2rem rgba(255, 104, 179, 0.25);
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
        <h2>Data Buku</h2>
        <form method="GET" class="mb-3">
            <input type="text" name="search" placeholder="Cari judul atau penulis..." value="<?php echo htmlspecialchars($search); ?>" class="form-control d-inline w-50">
            <button type="submit" class="btn btn-primary">Cari</button>
        </form>
        <button class="btn btn-primary mb-3" data-bs-toggle="modal" data-bs-target="#addModal">Tambah Buku</button>
        <table class="table table-striped">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Tahun</th>
                    <th>Halaman</th>
                    <th>Bahasa</th>
                    <th>Sinopsis</th>
                    <th>Gambar</th>
                    <th>Kategori</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['id']; ?></td>
                    <td><?php echo htmlspecialchars($row['judul']); ?></td>
                    <td><?php echo htmlspecialchars($row['penulis']); ?></td>
                    <td><?php echo $row['tahun_terbit']; ?></td>
                    <td><?php echo $row['halaman']; ?></td>
                    <td><?php echo htmlspecialchars($row['bahasa']); ?></td>
                    <td><?php echo htmlspecialchars(substr($row['sinopsis'], 0, 500)) . '...'; ?></td>
                    <td><?php echo $row['gambar'] ? '<img src="' . htmlspecialchars($row['gambar']) . '" width="100" alt="Gambar Buku">' : 'Tidak ada'; ?></td>
                    <td><?php echo htmlspecialchars($row['nama_kategori'] ?? 'Tidak ada'); ?></td>
                    <td>
                        <button class="btn btn-warning btn-sm me-2" data-bs-toggle="modal" data-bs-target="#editModal" onclick="editBook(<?php echo $row['id']; ?>, '<?php echo addslashes($row['judul']); ?>', '<?php echo addslashes($row['penulis']); ?>', <?php echo $row['tahun_terbit']; ?>, <?php echo $row['halaman']; ?>, '<?php echo addslashes($row['bahasa']); ?>', '<?php echo addslashes($row['sinopsis']); ?>', '<?php echo addslashes($row['gambar']); ?>', <?php echo $row['kategori_id']; ?>)">Edit</button>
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
            <form method="POST" enctype="multipart/form-data" class="modal-content">
                <div class="modal-header">
                    <h5>Tambah Buku</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="text" name="judul" placeholder="Judul" class="form-control mb-2" required>
                    <input type="text" name="penulis" placeholder="Penulis" class="form-control mb-2" required>
                    <input type="number" name="tahun" placeholder="Tahun" class="form-control mb-2" required min="1000" max="2100">
                    <input type="number" name="halaman" placeholder="Halaman" class="form-control mb-2" min="1">
                    <input type="text" name="bahasa" placeholder="Bahasa" class="form-control mb-2">
                    <textarea name="sinopsis" placeholder="Sinopsis" class="form-control mb-2"></textarea>
                    <input type="file" name="gambar" accept="image/*" class="form-control mb-2">
                    <select name="kategori_id" class="form-select" required>
                        <option value="">Pilih Kategori</option>
                        <?php while ($cat = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nama_kategori']); ?></option>
                        <?php endwhile; ?>
                    </select>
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
            <form method="POST" enctype="multipart/form-data" class="modal-content">
                <div class="modal-header">
                    <h5>Edit Buku</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <input type="hidden" name="id" id="editId">
                    <input type="hidden" name="existing_gambar" id="editExistingGambar">
                    <input type="text" name="judul" id="editJudul" class="form-control mb-2" required>
                    <input type="text" name="penulis" id="editPenulis" class="form-control mb-2" required>
                    <input type="number" name="tahun" id="editTahun" class="form-control mb-2" required min="1000" max="2100">
                    <input type="number" name="halaman" id="editHalaman" class="form-control mb-2" min="1">
                    <input type="text" name="bahasa" id="editBahasa" class="form-control mb-2">
                    <textarea name="sinopsis" id="editSinopsis" class="form-control mb-2"></textarea>
                    <div class="mb-2">
                        <label>Gambar Lama:</label><br>
                        <img id="editGambarPreview" src="" width="50" alt="Tidak ada" style="display: none;">
                        <p id="noGambarText">Tidak ada gambar</p>
                    </div>
                    <input type="file" name="gambar" accept="image/*" class="form-control mb-2">
                    <select name="kategori_id" id="editKategori" class="form-select" required>
                        <?php $categories->data_seek(0); while ($cat = $categories->fetch_assoc()): ?>
                        <option value="<?php echo $cat['id']; ?>"><?php echo htmlspecialchars($cat['nama_kategori']); ?></option>
                        <?php endwhile; ?>
                    </select>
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
        function editBook(id, judul, penulis, tahun, halaman, bahasa, sinopsis, gambar, kategoriId) {
            document.getElementById('editId').value = id;
            document.getElementById('editJudul').value = judul;
            document.getElementById('editPenulis').value = penulis;
            document.getElementById('editTahun').value = tahun;
            document.getElementById('editHalaman').value = halaman;
            document.getElementById('editBahasa').value = bahasa;
            document.getElementById('editSinopsis').value = sinopsis;
            document.getElementById('editExistingGambar').value = gambar;
            document.getElementById('editKategori').value = kategoriId;

            const preview = document.getElementById('editGambarPreview');
            const noGambar = document.getElementById('noGambarText');
            if (gambar) {
                preview.src = gambar;
                preview.style.display = 'block';
                noGambar.style.display = 'none';
            } else {
                preview.style.display = 'none';
                noGambar.style.display = 'block';
            }
        }
    </script>
</body>
</html>