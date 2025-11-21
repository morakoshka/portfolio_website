<?php
require __DIR__ . '/../src/config.php';

$id = isset($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) {
    http_response_code(400);
    exit;
}

$stmt = $pdo->prepare("SELECT mime, data, name, filepath FROM images WHERE id = ?");
$stmt->execute([$id]);
$row = $stmt->fetch();

if (!$row) {
    http_response_code(404);
    exit;
}

if (!empty($row['filepath'])) {
    $path = __DIR__ . '/' . $row['filepath'];
    if (is_file($path)) {
        header('Content-Type: ' . ($row['mime'] ?: mime_content_type($path)));
        header('Content-Disposition: inline; filename="' . rawurlencode($row['name']) . '"');
        readfile($path);
        exit;
    }
}

// fallback to DB-stored blob
header('Content-Type: ' . $row['mime']);
header('Content-Disposition: inline; filename="' . rawurlencode($row['name']) . '"');
echo $row['data'];
?>