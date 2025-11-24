<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$photo_id = isset($_GET['id']) ? (int)$_GET['id'] : 0;

// Cek apakah foto ada dan milik user
$photo_check = $conn->query("SELECT * FROM photos WHERE id=$photo_id AND user_id=$user_id");
if ($photo_check->num_rows == 0) {
    header("Location: index.php");
    exit();
}
$photo = $photo_check->fetch_assoc();

$error = '';
$success = '';

// Ambil daftar user yang sudah dibagikan
$shared_users = $conn->query("
    SELECT u.id, u.username 
    FROM shared_photos sp
    JOIN users u ON sp.shared_with = u.id
    WHERE sp.photo_id = $photo_id
");

// Proses share
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['share'])) {
    $share_with = (int)$_POST['user_id'];
    
    if ($share_with == $user_id) {
        $error = "Anda tidak bisa membagikan foto ke diri sendiri!";
    } else {
        // Cek apakah sudah pernah dibagikan
        $check = $conn->query("SELECT id FROM shared_photos WHERE photo_id=$photo_id AND shared_with=$share_with");
        
        if ($check->num_rows > 0) {
            $error = "Foto sudah dibagikan ke user tersebut!";
        } else {
            $sql = "INSERT INTO shared_photos (photo_id, shared_by, shared_with) VALUES ($photo_id, $user_id, $share_with)";
            if ($conn->query($sql)) {
                $success = "Foto berhasil dibagikan!";
                // Refresh shared users
                $shared_users = $conn->query("
                    SELECT u.id, u.username 
                    FROM shared_photos sp
                    JOIN users u ON sp.shared_with = u.id
                    WHERE sp.photo_id = $photo_id
                ");
            } else {
                $error = "Gagal membagikan foto!";
            }
        }
    }
}

// Proses unshare
if (isset($_GET['unshare'])) {
    $unshare_id = (int)$_GET['unshare'];
    $conn->query("DELETE FROM shared_photos WHERE photo_id=$photo_id AND shared_with=$unshare_id AND shared_by=$user_id");
    header("Location: share.php?id=$photo_id");
    exit();
}

// Ambil daftar semua user kecuali diri sendiri dan yang sudah dibagikan
$users = $conn->query("
    SELECT id, username 
    FROM users 
    WHERE id != $user_id 
    AND id NOT IN (SELECT shared_with FROM shared_photos WHERE photo_id=$photo_id)
    ORDER BY username
");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Bagikan Foto - Photo Sharing</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
        }
        .navbar {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 15px 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar h1 { font-size: 24px; }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        .container {
            max-width: 900px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            margin-bottom: 20px;
        }
        h2 {
            color: #333;
            margin-bottom: 20px;
        }
        .photo-preview {
            display: flex;
            gap: 20px;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #f0f0f0;
        }
        .photo-preview img {
            width: 200px;
            height: 200px;
            object-fit: cover;
            border-radius: 10px;
        }
        .photo-info {
            flex: 1;
        }
        .photo-title {
            font-size: 20px;
            font-weight: 600;
            margin-bottom: 10px;
        }
        .form-group {
            margin-bottom: 20px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
        }
        select {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
        }
        button {
            padding: 12px 24px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .shared-list {
            list-style: none;
        }
        .shared-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px;
            background: #f9f9f9;
            border-radius: 8px;
            margin-bottom: 10px;
        }
        .shared-item .username {
            font-weight: 500;
            color: #333;
        }
        .unshare-btn {
            padding: 6px 12px;
            background: #ff5252;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            font-size: 13px;
        }
        .error {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .success {
            background: #efe;
            color: #3c3;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
        }
        .empty-state {
            text-align: center;
            padding: 30px;
            color: #999;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>📸 Bagikan Foto</h1>
        <a href="index.php">← Kembali</a>
    </nav>

    <div class="container">
        <div class="card">
            <div class="photo-preview">
                <img src="<?php echo htmlspecialchars($photo['filepath']); ?>" alt="<?php echo htmlspecialchars($photo['title']); ?>">
                <div class="photo-info">
                    <div class="photo-title"><?php echo htmlspecialchars($photo['title']); ?></div>
                    <p style="color: #666;"><?php echo htmlspecialchars($photo['description']); ?></p>
                </div>
            </div>

            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>

            <h2>Bagikan ke User</h2>
            
            <?php if ($users->num_rows > 0): ?>
                <form method="POST">
                    <div class="form-group">
                        <label>Pilih User</label>
                        <select name="user_id" required>
                            <option value="">-- Pilih User --</option>
                            <?php while ($user = $users->fetch_assoc()): ?>
                                <option value="<?php echo $user['id']; ?>">
                                    <?php echo htmlspecialchars($user['username']); ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    <button type="submit" name="share">Bagikan Foto</button>
                </form>
            <?php else: ?>
                <p style="color: #999;">Tidak ada user lain yang tersedia untuk dibagikan foto ini.</p>
            <?php endif; ?>
        </div>

        <div class="card">
            <h2>Dibagikan Kepada</h2>
            
            <?php if ($shared_users->num_rows > 0): ?>
                <ul class="shared-list">
                    <?php while ($shared_user = $shared_users->fetch_assoc()): ?>
                        <li class="shared-item">
                            <span class="username">👤 <?php echo htmlspecialchars($shared_user['username']); ?></span>
                            <a href="share.php?id=<?php echo $photo_id; ?>&unshare=<?php echo $shared_user['id']; ?>" 
                               class="unshare-btn"
                               onclick="return confirm('Hapus akses untuk user ini?')">
                                Batalkan
                            </a>
                        </li>
                    <?php endwhile; ?>
                </ul>
            <?php else: ?>
                <div class="empty-state">
                    <p>Foto ini belum dibagikan ke siapapun</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>