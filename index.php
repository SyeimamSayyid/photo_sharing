<?php
require_once 'config.php';
require_login();

$user_id = $_SESSION['user_id'];
$username = $_SESSION['username'];

// Ambil foto milik user dan foto yang dibagikan ke user
$sql = "SELECT p.*, u.username as owner_name, 
        CASE 
            WHEN p.user_id = $user_id THEN 'owned'
            ELSE 'shared'
        END as photo_type
        FROM photos p
        JOIN users u ON p.user_id = u.id
        WHERE p.user_id = $user_id
        OR p.id IN (SELECT photo_id FROM shared_photos WHERE shared_with = $user_id)
        ORDER BY p.uploaded_at DESC";

$photos = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ArtHive - Photo Sharing</title>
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
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .navbar h1 {
            font-size: 24px;
        }
        .navbar .user-info {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
            transition: background 0.3s;
        }
        .navbar a:hover {
            background: rgba(255,255,255,0.3);
        }
        .container {
            max-width: 1200px;
            margin: 30px auto;
            padding: 0 20px;
        }
        .actions {
            display: flex;
            gap: 15px;
            margin-bottom: 30px;
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            text-decoration: none;
            display: inline-block;
            transition: transform 0.2s;
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }
        .btn:hover {
            transform: translateY(-2px);
        }
        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
            gap: 20px;
        }
        .photo-card {
            background: white;
            border-radius: 10px;
            overflow: hidden;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            transition: transform 0.3s;
        }
        .photo-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.15);
        }
        .photo-card img {
            width: 100%;
            height: 250px;
            object-fit: cover;
        }
        .photo-info {
            padding: 15px;
        }
        .photo-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
            color: #333;
        }
        .photo-desc {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }
        .photo-meta {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 12px;
            color: #999;
        }
        .badge {
            padding: 4px 8px;
            border-radius: 3px;
            font-size: 11px;
            font-weight: 600;
        }
        .badge-owned {
            background: #e3f2fd;
            color: #1976d2;
        }
        .badge-shared {
            background: #f3e5f5;
            color: #7b1fa2;
        }
        .photo-actions {
            display: flex;
            gap: 10px;
            margin-top: 10px;
        }
        .photo-actions a {
            padding: 6px 12px;
            background: #f0f0f0;
            border-radius: 5px;
            text-decoration: none;
            color: #333;
            font-size: 13px;
        }
        .photo-actions a:hover {
            background: #e0e0e0;
        }
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: #999;
        }
        .empty-state h3 {
            font-size: 24px;
            margin-bottom: 10px;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>📸 Photo Sharing</h1>
        <div class="user-info">
            <span>Halo, <?php echo htmlspecialchars($username); ?>!</span>
            <a href="logout.php">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="actions">
            <a href="upload.php" class="btn btn-primary">+ Upload Foto</a>
            <a href="my_photos.php" class="btn btn-primary">Foto Saya</a>
        </div>

        <h2 style="margin-bottom: 20px; color: #333;">Galeri Foto</h2>

        <div class="gallery">
            <?php if ($photos->num_rows > 0): ?>
                <?php while ($photo = $photos->fetch_assoc()): ?>
                    <div class="photo-card">
                        <img src="<?php echo htmlspecialchars($photo['filepath']); ?>" alt="<?php echo htmlspecialchars($photo['title']); ?>">
                        <div class="photo-info">
                            <div class="photo-title"><?php echo htmlspecialchars($photo['title']); ?></div>
                            <div class="photo-desc"><?php echo htmlspecialchars($photo['description']); ?></div>
                            <div class="photo-meta">
                                <span>oleh: <?php echo htmlspecialchars($photo['owner_name']); ?></span>
                                <span class="badge <?php echo $photo['photo_type'] == 'owned' ? 'badge-owned' : 'badge-shared'; ?>">
                                    <?php echo $photo['photo_type'] == 'owned' ? 'Milik Saya' : 'Dibagikan'; ?>
                                </span>
                            </div>
                            <?php if ($photo['photo_type'] == 'owned'): ?>
                                <div class="photo-actions">
                                    <a href="share.php?id=<?php echo $photo['id']; ?>">🔗 Bagikan</a>
                                    <a href="delete.php?id=<?php echo $photo['id']; ?>" onclick="return confirm('Yakin ingin menghapus foto ini?')">🗑️ Hapus</a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endwhile; ?>
            <?php else: ?>
                <div class="empty-state">
                    <h3>Belum ada foto</h3>
                    <p>Upload foto pertama Anda untuk memulai!</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>