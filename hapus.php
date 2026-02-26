<?php
require 'connection.php';

$id = (int)($_GET['id'] ?? 0);
if (!$id) { header("Location: index.php"); exit; }

$sql  = "DELETE FROM makanan WHERE id = ?";
$stmt = $pdo->prepare($sql);
if ($stmt->execute([$id])) {
    header("Location: index.php?msg=deleted");
} else {
    header("Location: index.php?msg=error");
}
exit;
?>
