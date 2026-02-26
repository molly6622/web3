<?php
require 'connection.php';

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = trim($_POST['nama']);
    $kategori = trim($_POST['kategori']);
    $bahan    = trim($_POST['bahan']);
    $langkah  = trim($_POST['langkah']);

    if (!$nama || !$kategori || !$bahan || !$langkah) {
        $error = 'Semua kolom wajib diisi!';
    } else {
        $sql  = "INSERT INTO makanan (nama, kategori, bahan, langkah) VALUES (?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$nama, $kategori, $bahan, $langkah])) {
            header("Location: index.php");
            exit;
        } else {
            $error = 'Gagal menyimpan data.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Tambah Resep Baru</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #fdf6ec; color: #333; }
        header {
            background: linear-gradient(135deg, #e67e22, #d35400);
            color: white; padding: 20px 32px;
            display: flex; align-items: center; gap: 16px;
        }
        header a { color: white; text-decoration: none; font-size: 1.3rem; }
        header h1 { font-size: 1.4rem; }
        .container { max-width: 700px; margin: 36px auto; padding: 0 20px; }
        .card {
            background: white; border-radius: 16px;
            padding: 32px; box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            border: 1px solid #f0e0c8;
        }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; color: #555; font-size: 0.95rem; }
        input[type=text], input[type=number], select, textarea {
            width: 100%; padding: 11px 14px;
            border: 2px solid #f0cfa0; border-radius: 8px;
            font-size: 0.95rem; font-family: inherit;
            transition: border-color 0.2s;
        }
        input:focus, select:focus, textarea:focus {
            outline: none; border-color: #e67e22;
        }
        textarea { resize: vertical; min-height: 100px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .btn-submit {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #e67e22, #d35400);
            color: white; border: none; border-radius: 10px;
            font-size: 1.05rem; font-weight: 700; cursor: pointer;
            transition: opacity 0.2s;
        }
        .btn-submit:hover { opacity: 0.9; }
        .btn-back {
            display: block; text-align: center; margin-top: 12px;
            color: #e67e22; text-decoration: none; font-size: 0.9rem;
        }
        .error {
            background: #fdf2f2; border: 1px solid #e74c3c;
            color: #c0392b; padding: 12px 16px; border-radius: 8px;
            margin-bottom: 20px; font-size: 0.9rem;
        }
        .hint { font-size: 0.82rem; color: #999; margin-top: 4px; }
    </style>
</head>
<body>
<header>
    <a href="index.php">←</a>
    <h1>✍️ Tambah Resep Baru</h1>
</header>
<div class="container">
    <div class="card">
        <?php if ($error): ?>
            <div class="error">⚠️ <?= $error ?></div>
        <?php endif; ?>
        <form method="POST" action="">
            <div class="row">
                <div class="form-group">
                    <label>🍽️ Nama Resep</label>
                    <input type="text" name="nama" placeholder="Contoh: Nasi Goreng" value="<?= htmlspecialchars($_POST['nama'] ?? '') ?>" required>
                </div>
                <div class="form-group">
                    <label>📂 Kategori</label>
                    <select name="kategori" required>
                        <option value="">-- Pilih Kategori --</option>
                        <?php
                        $categories = ['Makanan Utama','Sup','Camilan','Dessert','Minuman','Sarapan','Vegetarian'];
                        foreach ($categories as $cat):
                            $sel = (($_POST['kategori'] ?? '') == $cat) ? 'selected' : '';
                        ?>
                            <option value="<?= $cat ?>" <?= $sel ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>🥘 Bahan-bahan</label>
                <textarea name="bahan" placeholder="Contoh:&#10;2 piring nasi putih&#10;2 butir telur&#10;3 siung bawang putih" required><?= htmlspecialchars($_POST['bahan'] ?? '') ?></textarea>
                <p class="hint">Tulis setiap bahan di baris baru</p>
            </div>
            <div class="form-group">
                <label>📝 Langkah-langkah</label>
                <textarea name="langkah" placeholder="Contoh:&#10;1. Panaskan minyak goreng&#10;2. Tumis bawang hingga harum&#10;3. Masukkan nasi" style="min-height:130px" required><?= htmlspecialchars($_POST['langkah'] ?? '') ?></textarea>
            </div>
           
            <button type="submit" class="btn-submit">💾 Simpan Resep</button>
            <a href="index.php" class="btn-back">Batal, kembali ke daftar</a>
        </form>
    </div>
</div>
</body>
</html>
