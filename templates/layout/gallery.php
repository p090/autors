<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Галерея авторов</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.0/font/bootstrap-icons.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="public/css/common.css">
    <link rel="stylesheet" href="public/css/gallery.css">
</head>
<body class="gallery-body">
    <div class="hero-section">
        <div class="container">
            <div class="row justify-content-center text-center">
                <div class="col-lg-8">
                    <h1>
                        <i class="fas fa-palette me-2"></i>
                        Галерея авторов
                    </h1>
                    <p class="mb-0" id="statsInfo">
                        <?php echo $stats['total_authors']; ?> авторов, 
                        <?php echo $stats['total_works']; ?> работ
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <div class="container">
        <?php echo $content; ?>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="public/js/gallery.js"></script>
    
    <?php if ($isStatic && $inlineData): ?>
    <!-- Внедренные данные для статической версии -->
    <script>
        window.GALLERY_DATA = <?php echo json_encode($inlineData, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES); ?>;
        window.IS_STATIC = true;
    </script>
    <?php elseif (!$isStatic): ?>
    <script>
        window.IS_STATIC = false;
    </script>
    <?php endif; ?>
</body>
</html>