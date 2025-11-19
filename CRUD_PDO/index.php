<?php
session_start();
include 'config.php';

$database = new Database();
$db = $database->getConnection();

// Pesan sukses
if (isset($_SESSION['success_message'])) {
    echo "<div class='alert alert-success'>" . $_SESSION['success_message'] . "</div>";
    unset($_SESSION['success_message']);
}

// Pesan error
if (isset($_SESSION['error_message'])) {
    echo "<div class='alert alert-danger'>" . $_SESSION['error_message'] . "</div>";
    unset($_SESSION['error_message']);
}

// Fitur pencarian
$search = isset($_GET['search']) ? $_GET['search'] : '';
$where = '';
$params = [];

if (!empty($search)) {
    $where = "WHERE nama_tanaman LIKE :search OR jenis LIKE :search";
    $params = ['search' => "%$search%"];
}

// Query untuk mengambil data tanaman
try {
    $query = "SELECT * FROM tanaman $where ORDER BY id_tanaman DESC";
    $stmt = $db->prepare($query);

    if (!empty($params)) {
        foreach ($params as $key => $value) {
            $stmt->bindValue(":$key", $value);
        }
    }

    $stmt->execute();
    $tanaman = $stmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    echo "<div class='alert alert-danger'>Error dalam query: " . $e->getMessage() . "</div>";
    $tanaman = [];
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Koleksi Tanaman Hias</title>
    <link rel="stylesheet" href="style.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row">
            <div class="col-md-12">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3>Data Koleksi Tanaman Hias</h3>
                        <a href="tambah.php" class="btn btn-primary">Tambah Tanaman</a>
                    </div>
                    <div class="card-body">
                        <!-- Form Pencarian -->
                        <form method="GET" class="mb-4">
                            <div class="input-group">
                                <input type="text" name="search" class="form-control" placeholder="Cari tanaman berdasarkan nama atau jenis..." value="<?= htmlspecialchars($search) ?>">
                                <button type="submit" class="btn btn-outline-secondary">Cari</button>
                                <?php if (!empty($search)): ?>
                                    <a href="index.php" class="btn btn-outline-danger">Reset</a>
                                <?php endif; ?>
                            </div>
                        </form>

                        <!-- Tabel Data -->
                        <?php if (count($tanaman) > 0): ?>
                            <div class="table-responsive">
                                <table class="table table-striped table-hover">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>No</th>
                                            <th>Nama Tanaman</th>
                                            <th>Jenis</th>
                                            <th>Harga (Rp)</th>
                                            <th>Stok</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; ?>
                                        <?php foreach ($tanaman as $item): ?>
                                            <tr>
                                                <td><?= $no++ ?></td>
                                                <td><?= htmlspecialchars($item['nama_tanaman']) ?></td>
                                                <td>
                                                    <span class="badge bg-info"><?= htmlspecialchars($item['jenis']) ?></span>
                                                </td>
                                                <td>Rp <?= number_format($item['harga'], 2, ',', '.') ?></td>
                                                <td>
                                                    <span class="badge <?= $item['stok'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                                                        <?= $item['stok'] ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <a href="edit.php?id_tanaman=<?= $item['id_tanaman'] ?>" class="btn btn-warning btn-sm">Edit</a>
                                                    <a href="hapus.php?id_tanaman=<?= $item['id_tanaman'] ?>" 
                                                       class="btn btn-danger btn-sm" 
                                                       onclick="return confirm('Yakin ingin menghapus tanaman ini?')">
                                                        Hapus
                                                    </a>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>
                        <?php else: ?>
                            <div class="alert alert-info text-center">
                                <?= empty($search) ? 'Belum ada data tanaman.' : 'Data tidak ditemukan.' ?>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>