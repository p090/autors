<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Админ-панель галереи</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="public/css/admin.css">
    <link rel="stylesheet" href="public/css/common.css">
</head>
<body class="admin-body">
    <nav class="navbar navbar-dark bg-dark mb-4">
        <div class="container">
            <span class="navbar-brand mb-0 h1">
                <i class="bi bi-palette me-2"></i>
                Админ-панель галереи
            </span>
            <div>
                <button class="btn btn-outline-light me-2" onclick="generateGallery()">
                    <i class="bi bi-file-code me-1"></i>
                    Сгенерировать HTML
                </button>
                <button class="btn btn-outline-light" onclick="window.open('gallery.php', '_blank')">
                    <i class="bi bi-eye me-1"></i>
                    Просмотреть
                </button>
            </div>
        </div>
    </nav>
    
    <div class="container">
        <?php echo $content; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/admin.js"></script>
</body>
</html>