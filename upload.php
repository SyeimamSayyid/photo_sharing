<?php
require_once 'config.php';
require_login();

$error = '';
$success = '';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $title = clean_input($_POST['title']);
    $description = clean_input($_POST['description']);
    $user_id = $_SESSION['user_id'];
    
    if (empty($title)) {
        $error = "Judul foto harus diisi!";
    } elseif (!isset($_FILES['photo']) || $_FILES['photo']['error'] != 0) {
        $error = "Silakan pilih foto untuk diupload!";
    } else {
        $file = $_FILES['photo'];
        
        // Validasi tipe file
        if (!in_array($file['type'], ALLOWED_TYPES)) {
            $error = "Tipe file tidak didukung! Gunakan JPG, PNG, GIF, atau WebP.";
        } elseif ($file['size'] > MAX_FILE_SIZE) {
            $error = "Ukuran file terlalu besar! Maksimal 5MB.";
        } else {
            // Generate nama file unik
            $extension = pathinfo($file['name'], PATHINFO_EXTENSION);
            $filename = uniqid() . '_' . time() . '.' . $extension;
            $filepath = UPLOAD_DIR . $filename;
            
            // Upload file
            if (move_uploaded_file($file['tmp_name'], $filepath)) {
                $sql = "INSERT INTO photos (user_id, title, description, filename, filepath) 
                        VALUES ($user_id, '$title', '$description', '$filename', '$filepath')";
                
                if ($conn->query($sql)) {
                    $success = "Foto berhasil diupload!";
                    header("refresh:2;url=index.php");
                } else {
                    $error = "Gagal menyimpan ke database: " . $conn->error;
                    unlink($filepath); // Hapus file jika gagal save ke DB
                }
            } else {
                $error = "Gagal mengupload file!";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload Foto -  ArtHive </title>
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
        .navbar a {
            color: white;
            text-decoration: none;
            padding: 8px 16px;
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        .container {
            max-width: 600px;
            margin: 40px auto;
            padding: 0 20px;
        }
        .card {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
            margin-bottom: 25px;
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
        input[type="text"],
        textarea,
        input[type="file"] {
            width: 100%;
            padding: 12px;
            border: 2px solid #ddd;
            border-radius: 5px;
            font-size: 14px;
            font-family: inherit;
        }
        textarea {
            resize: vertical;
            min-height: 100px;
        }
        input:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
        }
        .preview {
            margin-top: 15px;
            display: none;
        }
        .preview img {
            max-width: 100%;
            max-height: 300px;
            border-radius: 5px;
        }
        button {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 5px;
            font-size: 16px;
            cursor: pointer;
            transition: transform 0.2s;
        }
        button:hover {
            transform: translateY(-2px);
        }
        .error {
            background: #fee;
            color: #c33;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #c33;
        }
        .success {
            background: #efe;
            color: #3c3;
            padding: 12px;
            border-radius: 5px;
            margin-bottom: 20px;
            border-left: 4px solid #3c3;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <h1>ArtHive 📸 Photo Sharing</h1>
        <a href="index.php">← Kembali</a>
    </nav>

    <div class="container">
        <div class="card">
            <h2>Upload Foto Baru</h2>
            
            <?php if ($error): ?>
                <div class="error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="success"><?php echo $success; ?></div>
            <?php endif; ?>
            
            <form method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Judul Foto *</label>
                    <input type="text" name="title" required placeholder="Masukkan judul foto">
                </div>
                
                <div class="form-group">
                    <label>Deskripsi</label>
                    <textarea name="description" placeholder="Ceritakan tentang foto ini (opsional)"></textarea>
                </div>
                
                <div class="form-group">
                    <label>Pilih Foto *</label>
                    <input type="file" name="photo" id="photoInput" accept="image/*" required>
                    <div class="preview" id="preview">
                        <img id="previewImg" src="" alt="Preview">
                    </div>
                </div>
                
                <button type="submit">Upload Foto</button>
            </form>
        </div>
    </div>

    <script>
        document.getElementById('photoInput').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    document.getElementById('previewImg').src = e.target.result;
                    document.getElementById('preview').style.display = 'block';
                };
                reader.readAsDataURL(file);
            }
        });
    </script>
</body>
</html>