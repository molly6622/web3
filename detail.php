<?php
require 'connection.php';
$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit; }

$stmt = $pdo->prepare("SELECT * FROM makanan WHERE id = ?");
$stmt->execute([$id]);
$r = $stmt->fetch(PDO::FETCH_ASSOC);
if (!$r) { header("Location: index.php"); exit; }
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title><?= htmlspecialchars($r['nama']) ?> - Detail Resep</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Segoe UI', sans-serif; background: #fdf6ec; color: #333; }
        header {
            background: linear-gradient(135deg, #e67e22, #d35400);
            color: white; padding: 20px 32px;
            display: flex; justify-content: space-between; align-items: center;
        }
        header a { color: white; text-decoration: none; }
        header h1 { font-size: 1.4rem; }
        .container { max-width: 750px; margin: 36px auto; padding: 0 20px; }
        .card {
            background: white; border-radius: 16px;
            box-shadow: 0 4px 16px rgba(0,0,0,0.1);
            border: 1px solid #f0e0c8; overflow: hidden;
        }
        .card-top {
            background: linear-gradient(135deg, #fff3e0, #ffe0b2);
            padding: 28px 32px;
            border-bottom: 2px solid #f0cfa0;
        }
        .card-top h2 { font-size: 1.8rem; color: #d35400; margin-bottom: 8px; }
        .badge {
            display: inline-block; background: #e67e22; color: white;
            padding: 4px 14px; border-radius: 20px; font-size: 0.85rem; font-weight: 600;
        }
        .meta { margin-top: 10px; font-size: 0.88rem; color: #888; }
        .card-body { padding: 28px 32px; }
        .section { margin-bottom: 28px; }
        .section h3 { font-size: 1.05rem; color: #e67e22; border-bottom: 2px solid #f0cfa0; padding-bottom: 8px; margin-bottom: 14px; }
        .bahan-list { list-style: none; }
        .bahan-list li { padding: 6px 0; border-bottom: 1px dashed #f5e6d0; font-size: 0.95rem; color: #444; }
        .bahan-list li:before { content: "✓ "; color: #27ae60; font-weight: bold; }
        .langkah-list { list-style: none; counter-reset: langkah; }
        .langkah-list li {
            counter-increment: langkah;
            padding: 10px 0 10px 44px; position: relative;
            border-bottom: 1px dashed #f5e6d0; font-size: 0.95rem; color: #444;
        }
        .langkah-list li:before {
            content: counter(langkah);
            position: absolute; left: 0; top: 8px;
            background: #e67e22; color: white;
            width: 28px; height: 28px; border-radius: 50%;
            display: flex; align-items: center; justify-content: center;
            font-weight: bold; font-size: 0.85rem;
        }
        .actions {
            padding: 20px 32px; border-top: 1px solid #f0e0c8;
            display: flex; gap: 12px; justify-content: flex-end;
        }
        .btn { padding: 10px 20px; border-radius: 8px; text-decoration: none; font-weight: 600; font-size: 0.9rem; }
        .btn-edit { background: #3498db; color: white; }
        .btn-delete { background: #e74c3c; color: white; }
        .btn-back { background: #f0e0c8; color: #d35400; }
    </style>
</head>
<body>
<header>
    <h1>📖 Detail Resep</h1>
    <a href="index.php">← Kembali ke Daftar</a>
</header>
<div class="container">
    <div class="card">
        <div class="card-top">
            <h2><?= htmlspecialchars($r['nama']) ?></h2>
            <span class="badge"><?= htmlspecialchars($r['kategori']) ?></span>

        </div>
        <div class="card-body">
            <div class="section">
                <h3>🥘 Bahan-bahan</h3>
                <ul class="bahan-list">
                    <?php foreach (explode("\n", $r['bahan']) as $bahan): $bahan = trim($bahan); if ($bahan): ?>
                        <li><?= htmlspecialchars($bahan) ?></li>
                    <?php endif; endforeach; ?>
                </ul>
            </div>
            <div class="section">
                <h3>📝 Cara Membuat</h3>
                <ol class="langkah-list">
                    <?php foreach (explode("\n", $r['langkah']) as $step): $step = trim(preg_replace('/^\d+\.\s*/', '', $step)); if ($step): ?>
                        <li><?= htmlspecialchars($step) ?></li>
                    <?php endif; endforeach; ?>
                </ol>
            </div>
        </div>
        <div class="actions">
            <a href="index.php" class="btn btn-back">← Kembali</a>
            <a href="edit.php?id=<?= $r['id'] ?>" class="btn btn-edit">✏️ Edit</a>
            <a href="hapus.php?id=<?= $r['id'] ?>" class="btn btn-delete" onclick="return confirm('Hapus resep ini?')">🗑 Hapus</a>
        </div>
    </div>
</div>
</body>
</html>
