<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$photo_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Cek apakah foto ada dan milik user
$photo_query = $conn->query("SELECT * FROM photos WHERE id=$photo_id AND user_id=$user_id");

if ($photo_query->num_rows == 1) {
    $photo = $photo_query->fetch_assoc();
    
    // Hapus file fisik
    if (file_exists($photo['filepath'])) {
        unlink($photo['filepath']);
    }
    
    // Hapus dari database (akan otomatis hapus shared_photos karena ON DELETE CASCADE)
    $conn->query("DELETE FROM photos WHERE id=$photo_id");
    
    header("Location: index.php");
} else {
    header("Location: index.php");
}
exit();
?>