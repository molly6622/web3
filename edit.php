<?php
require 'connection.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM makanan WHERE id = ?");
$stmt->execute([$id]);
$data = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$data) { header("Location: index.php"); exit; }

$error = '';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nama     = trim($_POST['nama']);
    $kategori = trim($_POST['kategori']);
    $bahan    = trim($_POST['bahan']);
    $langkah  = trim($_POST['langkah']);

    if (!$nama || !$kategori || !$bahan || !$langkah) {
        $error = 'Semua kolom wajib diisi!';
    } else {
        $sql  = "UPDATE makanan SET nama=?, kategori=?, bahan=?, langkah=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        if ($stmt->execute([$nama, $kategori, $bahan, $langkah, $id])) {
            header("Location: detail.php?id=$id");
            exit;
        } else {
            $error = 'Gagal menyimpan perubahan.';
        }
    }
    // preserve POST data for form refill
    $data = array_merge($data, $_POST);
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Edit Resep</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #fdf6ec; color: #333; }
        header {
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white; padding: 20px 32px;
            display: flex; align-items: center; gap: 16px;
        }
        header a { color: white; text-decoration: none; font-size: 1.3rem; }
        header h1 { font-size: 1.4rem; }
        .container { max-width: 700px; margin: 36px auto; padding: 0 20px; }
        .card { background: white; border-radius: 16px; padding: 32px; box-shadow: 0 4px 16px rgba(0,0,0,0.1); border: 1px solid #d6eaf8; }
        .form-group { margin-bottom: 20px; }
        label { display: block; font-weight: 600; margin-bottom: 6px; color: #555; }
        input[type=text], input[type=number], select, textarea {
            width: 100%; padding: 11px 14px;
            border: 2px solid #d6eaf8; border-radius: 8px;
            font-size: 0.95rem; font-family: inherit;
        }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #3498db; }
        textarea { resize: vertical; min-height: 100px; }
        .row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .btn-submit {
            width: 100%; padding: 13px;
            background: linear-gradient(135deg, #3498db, #2980b9);
            color: white; border: none; border-radius: 10px;
            font-size: 1.05rem; font-weight: 700; cursor: pointer;
        }
        .btn-back { display: block; text-align: center; margin-top: 12px; color: #3498db; text-decoration: none; font-size: 0.9rem; }
        .error { background: #fdf2f2; border: 1px solid #e74c3c; color: #c0392b; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; }
        .edit-notice { background: #eaf4fd; border: 1px solid #aed6f1; color: #2471a3; padding: 12px 16px; border-radius: 8px; margin-bottom: 20px; font-size: 0.9rem; }
    </style>
</head>
<body>
<header>
    <a href="detail.php?id=<?= $id ?>">←</a>
    <h1>✏️ Edit Resep</h1>
</header>
<div class="container">
    <div class="card">
        <div class="edit-notice">✏️ Sedang mengedit: <strong><?= htmlspecialchars($data['nama']) ?></strong></div>
        <?php if ($error): ?><div class="error">⚠️ <?= $error ?></div><?php endif; ?>
        <form method="POST" action="">
            <div class="row">
                <div class="form-group">
                    <label>🍽️ Nama Resep</label>
                    <input type="text" name="nama" value="<?= htmlspecialchars($data['nama']) ?>" required>
                </div>
                <div class="form-group">
                    <label>📂 Kategori</label>
                    <select name="kategori" required>
                        <?php
                        $categories = ['Makanan Utama','Sup','Camilan','Dessert','Minuman','Sarapan','Vegetarian'];
                        foreach ($categories as $cat):
                            $sel = ($data['kategori'] == $cat) ? 'selected' : '';
                        ?>
                            <option value="<?= $cat ?>" <?= $sel ?>><?= $cat ?></option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label>🥘 Bahan-bahan</label>
                <textarea name="bahan" required><?= htmlspecialchars($data['bahan']) ?></textarea>
            </div>
            <div class="form-group">
                <label>📝 Langkah-langkah</label>
                <textarea name="langkah" style="min-height:130px" required><?= htmlspecialchars($data['langkah']) ?></textarea>
            </div>
            
            <button type="submit" class="btn-submit">💾 Simpan Perubahan</button>
            <a href="detail.php?id=<?= $id ?>" class="btn-back">Batal</a>
        </form>
    </div>
</div>
</body>
</html>
