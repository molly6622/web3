<?php
require 'connection.php';

$search = $_GET['search'] ?? '';
if ($search) {
    $stmt = $pdo->prepare("SELECT * FROM resep WHERE nama LIKE ? OR kategori LIKE ? ORDER BY id DESC");
    $stmt->execute(["%$search%", "%$search%"]);
} else {
    $stmt = $pdo->query("SELECT * FROM makanan ORDER BY id DESC");
}
$resep_list = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>📖 Buku Resep Digital</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: 'Segoe UI', sans-serif;
            background: #fdf6ec;
            color: #333;
        }
        header {
            background: linear-gradient(135deg, #e67e22, #d35400);
            color: white;
            padding: 24px 32px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 8px rgba(0,0,0,0.2);
        }
        header h1 { font-size: 1.8rem; }
        header p { font-size: 0.9rem; opacity: 0.85; margin-top: 4px; }
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.2s;
            cursor: pointer;
            border: none;
            font-size: 0.95rem;
        }
        .btn-primary { background: white; color: #e67e22; }
        .btn-primary:hover { background: #fff3e0; }
        .btn-edit { background: #3498db; color: white; padding: 6px 14px; font-size: 0.85rem; }
        .btn-delete { background: #e74c3c; color: white; padding: 6px 14px; font-size: 0.85rem; }
        .btn-edit:hover { background: #2980b9; }
        .btn-delete:hover { background: #c0392b; }
        .container { max-width: 1100px; margin: 0 auto; padding: 30px 20px; }
        .toolbar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 24px;
            gap: 12px;
            flex-wrap: wrap;
        }
        .search-form { display: flex; gap: 8px; flex: 1; max-width: 400px; }
        .search-form input {
            flex: 1;
            padding: 10px 14px;
            border: 2px solid #f0cfa0;
            border-radius: 8px;
            font-size: 0.95rem;
            background: white;
        }
        .search-form input:focus { outline: none; border-color: #e67e22; }
        .search-form button {
            padding: 10px 18px;
            background: #e67e22;
            color: white;
            border: none;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
        }
        .stats {
            background: white;
            border-radius: 10px;
            padding: 8px 16px;
            font-size: 0.9rem;
            color: #666;
            border: 1px solid #f0cfa0;
        }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(320px, 1fr)); gap: 20px; }
        .card {
            background: white;
            border-radius: 14px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            border: 1px solid #f0e0c8;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        .card:hover { transform: translateY(-4px); box-shadow: 0 8px 20px rgba(0,0,0,0.12); }
        .card-header {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            padding: 18px 20px 12px;
            border-bottom: 1px solid #f0cfa0;
        }
        .card-header h3 { font-size: 1.1rem; color: #d35400; }
        .badge {
            display: inline-block;
            background: #e67e22;
            color: white;
            font-size: 0.75rem;
            padding: 3px 10px;
            border-radius: 20px;
            margin-top: 6px;
        }
        .card-body { padding: 16px 20px; }
        .info-row { margin-bottom: 10px; font-size: 0.9rem; }
        .info-row strong { color: #555; display: block; margin-bottom: 3px; }
        .info-row span { color: #777; line-height: 1.5; white-space: pre-line; }
        .porsi-tag {
            display: inline-flex;
            align-items: center;
            gap: 4px;
            background: #fef9f0;
            border: 1px solid #f0cfa0;
            border-radius: 6px;
            padding: 3px 10px;
            font-size: 0.85rem;
            color: #e67e22;
            font-weight: 600;
        }
        .card-footer {
            padding: 12px 20px;
            border-top: 1px solid #f5e6d0;
            display: flex;
            gap: 8px;
            justify-content: flex-end;
        }
        .empty-state { text-align: center; padding: 60px 20px; color: #aaa; }
        .empty-state .icon { font-size: 4rem; margin-bottom: 16px; }
        .empty-state h3 { font-size: 1.3rem; margin-bottom: 8px; }
    </style>
</head>
<body>

<header>
    <div>
        <h1>📖 Buku Resep Digital</h1>
        <p>Kelola koleksi resep makanan favoritmu</p>
    </div>
    <a href="tambah.php" class="btn btn-primary">+ Tambah Resep</a>
</header>

<div class="container">
    <div class="toolbar">
        <form class="search-form" method="GET" action="">
            <input type="text" name="search" placeholder="Cari resep atau kategori..." value="<?= htmlspecialchars($search) ?>">
            <button type="submit">🔍 Cari</button>
        </form>
        <div class="stats">
            <?= count($resep_list) ?> resep <?= $search ? "ditemukan untuk \"$search\"" : "tersimpan" ?>
            <?php if ($search): ?>
                &nbsp;·&nbsp;<a href="index.php" style="color:#e67e22;">Reset</a>
            <?php endif; ?>
        </div>
    </div>

    <?php if (empty($resep_list)): ?>
        <div class="empty-state">
            <div class="icon">🍽️</div>
            <h3>Belum ada resep</h3>
            <p>Klik "Tambah Resep" untuk mulai mengisi koleksi resepmu!</p>
        </div>
    <?php else: ?>
        <div class="grid">
        <?php foreach ($resep_list as $r): ?>
            <div class="card">
                <div class="card-header">
                    <h3><?= htmlspecialchars($r['nama']) ?></h3>
                    <span class="badge"><?= htmlspecialchars($r['kategori']) ?></span>
                </div>
                <div class="card-body">
                    <div class="info-row">
                        <strong>🥘 Bahan-bahan:</strong>
                        <span><?= nl2br(htmlspecialchars(substr($r['bahan'], 0, 120))) ?><?= strlen($r['bahan']) > 120 ? '...' : '' ?></span>
                    </div>
                    <div class="info-row">
                        <strong>📝 Langkah:</strong>
                        <span><?= nl2br(htmlspecialchars(substr($r['langkah'], 0, 100))) ?><?= strlen($r['langkah']) > 100 ? '...' : '' ?></span>
                    </div>
                   
                </div>
                <div class="card-footer">
                    <a href="detail.php?id=<?= $r['id'] ?>" class="btn" style="background:#27ae60;color:white;padding:6px 14px;font-size:0.85rem;">👁 Detail</a>
                    <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-edit">✏️ Edit</a>
                    <a href="hapus.php?id=<?= $r['id'] ?>" class="btn btn-delete" onclick="return confirm('Hapus resep ini?')">🗑 Hapus</a>
                </div>
            </div>
        <?php endforeach; ?>
        </div>
    <?php endif; ?>
</div>

</body>
</html>
