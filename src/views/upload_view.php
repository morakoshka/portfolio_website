<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Subir Imagen</title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
    <?php include 'header.php'; ?>
    <h1>Subir Nueva Imagen</h1>
    <form method="post" action="/upload.php" enctype="multipart/form-data">
        <input type="file" name="image" accept="image/*" required>
        <input type="text" name="title" placeholder="Título (opcional)">
        <button type="submit">Subir</button>
    </form>
    <p><a href="/gallery.php">Ver Galería</a></p>
    <?php include 'footer.php'; ?>
</body>
</html>