## Elsya Nur Aulia Handayani_10241026
### Tugas: Membuat Aplikasi CRUD Sederhana Menggunakan PDO — Data Koleksi Tanaman Hias

Soal 

Mahasiswa diminta membuat aplikasi CRUD (Create, Read, Update, Delete) menggunakan PHP dengan PDO (PHP Data Object). Kasus yang digunakan adalah pengelolaan data tanaman hias yang dimiliki oleh sebuah toko atau kolektor tanaman.
Aplikasi ini bertujuan untuk melatih pemahaman mahasiswa terhadap:
- Penggunaan PDO untuk koneksi database
- Penggunaan prepared statement (execute/bindValue/bindParam)
- Implementasi operasi dasar: tambah, tampil, ubah, dan hapus data


Jawab: 

[Link drive tugas4_pl](https://drive.google.com/drive/folders/18veaH_H0Ne19vJcBhNR-DxpiRDh9tlMA?usp=drive_link)

1. - Susunan Folder Saya
   
   ![folder ](image.png)


----

   - tampilan 
   ![tampilan](image-1.png)

----

   - edit
  ![edit](image-2.png)

jika ingin mengedit pilih edit tanaman hias apa yang ingin kita edit/perbarui.


----

   - hapus
  
![hapus](image-3.png)

jika ingin di hapus akan memberi tampilan seperti ini, yakin kah ingin menghapus tanaman ini?

---

  - tambah
  
  ![tambah](image-4.png) 
  
jika ingin tambah tanaman hias buka bagian tambah dan tambahkan tanaman apa yang ingin di tambah.

---

  - pencarian 

  ![pencarian](image-5.png)

ini tempat pencarian tanaman hias apa yang ingin kita cari


---

1. Check_table.php
   
   
```php 
<?php
include 'config.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Cek struktur tabel tanaman
    $stmt = $db->query("DESCRIBE tanaman");
    $columns = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo "<h3>Struktur Tabel Tanaman:</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    foreach ($columns as $column) {
        echo "<tr>";
        echo "<td>" . $column['Field'] . "</td>";
        echo "<td>" . $column['Type'] . "</td>";
        echo "<td>" . $column['Null'] . "</td>";
        echo "<td>" . $column['Key'] . "</td>";
        echo "<td>" . $column['Default'] . "</td>";
        echo "<td>" . $column['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>

```

3. Config.php

```php

<?php
class Database {
    private $host = "localhost";
    private $db_name = "db_tanaman";
    private $username = "root";
    private $password = "";
    public $conn;

    public function getConnection() {
        $this->conn = null;
        try {
            $this->conn = new PDO(
                "mysql:host=" . $this->host . ";dbname=" . $this->db_name, 
                $this->username, 
                $this->password
            );
            $this->conn->exec("set names utf8");
            $this->conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        } catch(PDOException $exception) {
            echo "Connection error: " . $exception->getMessage();
        }
        return $this->conn;
    }
}
?>

```

4. Edit.php

```php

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

````

5. Hapus.php

```php

<?php
session_start();
include 'config.php';

$database = new Database();
$db = $database->getConnection();

if (isset($_GET['id_tanaman'])) {
    $id_tanaman = $_GET['id_tanaman'];
    
    try {
        // Validasi ID
        if (!is_numeric($id_tanaman)) {
            throw new Exception('ID tanaman tidak valid');
        }
        
        $query = "DELETE FROM tanaman WHERE id_tanaman = ?";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $id_tanaman);
        
        if ($stmt->execute()) {
            if ($stmt->rowCount() > 0) {
                $_SESSION['success_message'] = 'Data tanaman berhasil dihapus!';
            } else {
                $_SESSION['error_message'] = 'Data tanaman tidak ditemukan!';
            }
        } else {
            $_SESSION['error_message'] = 'Gagal menghapus data tanaman!';
        }
    } catch (PDOException $e) {
        $_SESSION['error_message'] = 'Terjadi kesalahan database: ' . $e->getMessage();
    } catch (Exception $e) {
        $_SESSION['error_message'] = $e->getMessage();
    }
} else {
    $_SESSION['error_message'] = 'ID tanaman tidak ditemukan!';
}

header('Location: index.php');
exit();
?>

```

6. Index.php


```php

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


````

7. Tambah.php

```php

<?php
session_start();
include 'config.php';

$database = new Database();
$db = $database->getConnection();

$nama_tanaman = $jenis = $harga = $stok = '';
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
            $query = "INSERT INTO tanaman (nama_tanaman, jenis, harga, stok) 
                     VALUES (:nama_tanaman, :jenis, :harga, :stok)";
            
            $stmt = $db->prepare($query);
            
            $stmt->bindParam(':nama_tanaman', $nama_tanaman);
            $stmt->bindParam(':jenis', $jenis);
            $stmt->bindParam(':harga', $harga);
            $stmt->bindParam(':stok', $stok);
            
            if ($stmt->execute()) {
                $_SESSION['success_message'] = 'Data tanaman berhasil ditambahkan!';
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
    <title>Tambah Tanaman Hias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h3 class="text-center">Tambah Tanaman Hias</h3>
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
                                <button type="submit" class="btn btn-primary">Simpan</button>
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

```


8. Style.css


```css

body {
    background-color: #f618ac84;
    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

.card {
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    border: none;
    border-radius: 10px;
}

.card-header {
    background: rgb(255, 92, 119);
    color: rgb(0, 0, 0);
    border-radius: 10px 10px 0 0 !important;
}

.table th {
    border-top: none;
    font-weight: 600;
}

.alert {
    border-radius: 10px;
    border: none;
}

.btn {
    border-radius: 6px;
    font-weight: 500;
}

.badge {
    font-size: 0.8em;
}

.table-responsive {
    border-radius: 8px;
}

.form-control:focus {
    box-shadow: 0 0 0 0.2rem pink;
    border-color: #667eea;
}

.alert-success {
    background-color: #d4edda;
    color: #155724;
    border-left: 4px solid #28a745;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
    border-left: 4px solid #fd13afb7;
}

.alert-info {
    background-color: #d1ecf1;
    color: #0c5460;
    border-left: 4px solid #17a2b8;
}

````



