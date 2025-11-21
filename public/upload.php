<?php
require __DIR__ . '/../src/config.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (empty($_FILES['image']) || $_FILES['image']['error'] !== UPLOAD_ERR_OK) {
        $err = 'Upload error';
    } else {
        $file = $_FILES['image'];
        // limits (adjust if needed)
        $maxBytes = 50 * 1024 * 1024; // 50 MB
        if ($file['size'] > $maxBytes) {
            $err = 'File too large.';
        } else {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime = $finfo->file($file['tmp_name']);
            $allowed = ['image/jpeg','image/png','image/gif','image/webp'];
            if (!in_array($mime, $allowed)) {
                $err = 'File type not allowed.';
            } else {
                $uploadsDir = __DIR__ . '/uploads';
                if (!is_dir($uploadsDir)) mkdir($uploadsDir, 0755, true);

                $safeName = preg_replace('/[^A-Za-z0-9_\-\.]/', '_', basename($file['name']));
                $targetName = time() . '-' . bin2hex(random_bytes(6)) . '-' . $safeName;
                $targetPath = $uploadsDir . '/' . $targetName;

                if (!move_uploaded_file($file['tmp_name'], $targetPath)) {
                    $err = 'Could not move file.';
                } else {
                    $title = trim($_POST['title'] ?? '');
                    $medium = trim($_POST['medium'] ?? '');
                    $description = trim($_POST['description'] ?? '');
                    $size = @getimagesize($targetPath);
                    $width = $size ? (int)$size[0] : null;
                    $height = $size ? (int)$size[1] : null;

                    $stmt = $pdo->prepare("INSERT INTO images (name, mime, filepath, title, `width`, `height`, medium, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $stmt->execute([
                        $file['name'],
                        $mime,
                        'uploads/' . $targetName,
                        $title ?: null,
                        $width,
                        $height,
                        $medium ?: null,
                        $description ?: null
                    ]);

                    header('Location: index.php?page=gallery');
                    exit;
                }
            }
        }
    }
}
// upload.php — content only; head/body are provided by header.php
?>

<main class="container">
    <section class="panel upload-panel">
        <header class="panel-head">
            <h2>Upload Artwork</h2>
            <p class="muted">Add title, medium, and a brief description.</p>
        </header>

        <?php if (!empty($err)): ?>
            <div class="notice error"><?= htmlspecialchars($err) ?></div>
        <?php endif; ?>

        <form class="upload-form" method="post" enctype="multipart/form-data" action="index.php?page=upload" novalidate>
            <label class="field file-field">
                <span class="field-label">Image File</span>
                <input id="fileInput" type="file" name="image" accept="image/*" required>
                <div class="file-meta">
                    <span id="fileName" class="fname">No file selected</span>
                    <button type="button" id="clearFile" class="btn small ghost" style="display:none">Remove</button>
                </div>
                <div class="preview" id="preview" aria-hidden="true"></div>
            </label>

            <label class="field">
                <span class="field-label">Title</span>
                <input type="text" name="title" placeholder="Title (optional)">
            </label>

            <label class="field">
                <span class="field-label">Medium (Technique)</span>
                <input type="text" name="medium" placeholder="E.g: oil, digital, watercolor">
            </label>

            <label class="field">
                <span class="field-label">Description</span>
                <textarea name="description" rows="4" placeholder="Brief description"></textarea>
            </label>

            <div class="form-actions">
                <button type="submit" class="btn primary">Upload</button>
                <a class="btn ghost" href="index.php?page=gallery">Back to Gallery</a>
            </div>
        </form>
    </section>
</main>

<script>
(function(){
    const fileInput = document.getElementById('fileInput');
    const fileName = document.getElementById('fileName');
    const preview = document.getElementById('preview');
    const clearBtn = document.getElementById('clearFile');

    function resetPreview(){
        preview.innerHTML = '';
        preview.style.display = 'none';
        fileName.textContent = 'No file selected';
        clearBtn.style.display = 'none';
    }

    fileInput.addEventListener('change', function(){
        const f = this.files && this.files[0];
        if (!f) { resetPreview(); return; }
        fileName.textContent = f.name + ' — ' + Math.round(f.size/1024) + ' KB';
        clearBtn.style.display = 'inline-block';

        if (f.type.startsWith('image/')) {
            const reader = new FileReader();
            reader.onload = function(e){
                preview.innerHTML = '<img src="'+e.target.result+'" alt="preview">';
                preview.style.display = 'block';
            };
            reader.readAsDataURL(f);
        } else {
            preview.innerHTML = '';
            preview.style.display = 'none';
        }
    });

    clearBtn.addEventListener('click', function(){
        fileInput.value = '';
        resetPreview();
    });

    // init
    resetPreview();
})();
</script>
</main>