<?php
session_start();
include 'config.php';

$database = new Database();
$db = $database->getConnection();

// Ambil data berdasarkan id_tanaman
if (!isset($_GET['id_tanaman'])) {
    $_SESSION['error_message'] = 'ERROR: ID tanaman tidak ditemukan.';
    header('Location: index.php');
    exit();
}

$id_tanaman = $_GET['id_tanaman'];

// Ambil data existing
try {
    $query = "SELECT * FROM tanaman WHERE id_tanaman = ? LIMIT 0,1";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $id_tanaman);
    $stmt->execute();

    $row = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$row) {
        $_SESSION['error_message'] = 'Data tanaman tidak ditemukan!';
        header('Location: index.php');
        exit();
    }
} catch (PDOException $e) {
    $_SESSION['error_message'] = 'Error mengambil data: ' . $e->getMessage();
    header('Location: index.php');
    exit();
}

$nama_tanaman = $row['nama_tanaman'];
$jenis = $row['jenis'];
$harga = $row['harga'];
$stok = $row['stok'];
$errors = [];

if ($_POST) {
    $nama_tanaman = trim($_POST['nama_tanaman']);
    $jenis = trim($_POST['jenis']);
    $harga = trim($_POST['harga']);
    $stok = trim($_POST['stok']);

    // Validasi
    if (empty($nama_tanaman)) {
        $errors['nama_tanaman'] = 'Nama tanaman harus diisi';
    }
    if (empty($jenis)) {
        $errors['jenis'] = 'Jenis tanaman harus diisi';
    }
    if (empty($harga) || !is_numeric($harga) || $harga <= 0) {
        $errors['harga'] = 'Harga harus berupa angka dan lebih dari 0';
    }
    if (empty($stok) || !is_numeric($stok) || $stok < 0) {
        $errors['stok'] = 'Stok harus berupa angka dan tidak boleh negatif';
    }

    if (empty($errors)) {
        try {
            $query = "UPDATE tanaman 
                     SET nama_tanaman = :nama_tanaman, jenis = :jenis, 
                         harga = :harga, stok = :stok 
                     WHERE id_tanaman = :id_tanaman";
            
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(':nama_tanaman', $nama_tanaman);
            $stmt->bindParam(':jenis', $jenis);
            $stmt->bindParam(':harga', $harga);
            $stmt->bindParam(':stok', $stok);
            $stmt->bindParam(':id_tanaman', $id_tanaman);
            
            if ($stmt->execute()) {
                $_SESSION['success_message'] = 'Data tanaman berhasil diupdate!';
                header('Location: index.php');
                exit();
            }
        } catch (PDOException $e) {
            $_SESSION['error_message'] = 'Terjadi kesalahan: ' . $e->getMessage();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Tanaman Hias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Edit Tanaman Hias</h3>
                    </div>
                    <div class="card-body">
                        <form method="POST">
                            <div class="mb-3">
                                <label for="nama_tanaman" class="form-label">Nama Tanaman</label>
                                <input type="text" class="form-control <?= isset($errors['nama_tanaman']) ? 'is-invalid' : '' ?>" 
                                       id="nama_tanaman" name="nama_tanaman" 
                                       value="<?= htmlspecialchars($nama_tanaman) ?>" required>
                                <?php if (isset($errors['nama_tanaman'])): ?>
                                    <div class="invalid-feedback"><?= $errors['nama_tanaman'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="jenis" class="form-label">Jenis Tanaman</label>
                                <input type="text" class="form-control <?= isset($errors['jenis']) ? 'is-invalid' : '' ?>" 
                                       id="jenis" name="jenis" 
                                       value="<?= htmlspecialchars($jenis) ?>" required>
                                <?php if (isset($errors['jenis'])): ?>
                                    <div class="invalid-feedback"><?= $errors['jenis'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga (Rp)</label>
                                <input type="number" step="0.01" class="form-control <?= isset($errors['harga']) ? 'is-invalid' : '' ?>" 
                                       id="harga" name="harga" 
                                       value="<?= htmlspecialchars($harga) ?>" required>
                                <?php if (isset($errors['harga'])): ?>
                                    <div class="invalid-feedback"><?= $errors['harga'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" class="form-control <?= isset($errors['stok']) ? 'is-invalid' : '' ?>" 
                                       id="stok" name="stok" 
                                       value="<?= htmlspecialchars($stok) ?>" required>
                                <?php if (isset($errors['stok'])): ?>
                                    <div class="invalid-feedback"><?= $errors['stok'] ?></div>
                                <?php endif; ?>
                            </div>

                            <div class="d-grid gap-2">
                                <button type="submit" class="btn btn-primary">Update</button>
                                <a href="index.php" class="btn btn-secondary">Kembali</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>