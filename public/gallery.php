<?php
require __DIR__ . '/../src/config.php';
$images = $pdo->query("SELECT id, name, title, width, height, medium, description FROM images ORDER BY created_at DESC")->fetchAll();

// Handle delete
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete'])) {
    $id = (int)$_POST['delete'];
    $stmt = $pdo->prepare("DELETE FROM images WHERE id = ?");
    $stmt->execute([$id]);
    header('Location: ' . $_SERVER['PHP_SELF']);
    exit;
}
// gallery.php — content only; head/body are provided by header.php
?>

<main class="container">
    <h1>Gallery</h1>
    <p><a href="index.php?page=upload">Upload New</a></p>
    <div class="gallery">
<?php foreach($images as $img): ?>
    <article class="thumb panel">
        <!-- Add delete button -->
        <form method="post" class="delete-form" onsubmit="return confirm('Are you sure you want to delete this image?')">
            <input type="hidden" name="delete" value="<?= $img['id'] ?>">
            <button type="submit" class="btn-delete" title="Eliminar imagen">×</button>
        </form>

        <a class="img_wrap" href="image.php?id=<?= $img['id'] ?>" target="_blank">
            <img src="image.php?id=<?= $img['id'] ?>" alt="<?= htmlspecialchars($img['title'] ?: $img['name']) ?>">
        </a>
        <div class="meta">
            <h3 class="title"><?= htmlspecialchars($img['title'] ?: $img['name']) ?></h3>
            <div class="specs">
                <?php if (!empty($img['width']) && !empty($img['height'])): ?>
                    <span class="size"><?= intval($img['width']) ?> × <?= intval($img['height']) ?> px</span>
                <?php endif; ?>
                <?php if (!empty($img['medium'])): ?>
                    <span class="medium"><?= htmlspecialchars($img['medium']) ?></span>
                <?php endif; ?>
            </div>
            <?php if (!empty($img['description'])): ?>
                <p class="desc"><?= nl2br(htmlspecialchars($img['description'])) ?></p>
            <?php endif; ?>
        </div>
    </article>
<?php endforeach; ?>
</div>
</main>