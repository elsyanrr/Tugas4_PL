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