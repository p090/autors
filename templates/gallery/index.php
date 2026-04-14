<!-- Filter Section -->
<div class="filter-section mb-4">
    <div class="row g-2 align-items-center">
        <div class="col-md-6 col-lg-5">
            <div class="input-group">
                <span class="input-group-text">
                    <i class="fas fa-search"></i>
                </span>
                <input type="text" class="form-control" id="searchInput" 
                       placeholder="Поиск по описанию или имени автора...">
                <button class="btn filter-reset" id="clearSearch" type="button" style="display: none;">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>
        <div class="col-md-auto">
            <button class="btn btn-outline-light" id="searchButton">
                <i class="fas fa-filter me-1"></i>
                Фильтровать
            </button>
        </div>
        <div class="col-md-auto ms-auto">
            <?php if (!$isStatic): ?>
            <a href="index.php" class="btn btn-outline-light">
                <i class="fas fa-cog me-1"></i>
                Админ-панель
            </a>
            <?php endif; ?>
        </div>
    </div>
    <div class="mt-2 text-center author-count" id="authorCount" style="display: none;">
        <i class="fas fa-filter me-1"></i>
        Найдено авторов: <span id="foundCount">0</span>
    </div>
</div>

<!-- Authors List -->
<div id="authorsList" class="authors-container">
    <?php if (!$isStatic): ?>
        <!-- Динамическая версия - рендерим на сервере -->
        <?php foreach ($authors as $author): ?>
            <?php echo $this->renderPartial('gallery/author-card', ['author' => $author]); ?>
        <?php endforeach; ?>
    <?php else: ?>
        <!-- Статическая версия - контейнер для JS рендеринга -->
        <div class="text-center py-5" id="loadingIndicator">
            <div class="spinner-border text-light" role="status">
                <span class="visually-hidden">Загрузка...</span>
            </div>
            <p class="mt-3 text-light">Загрузка галереи...</p>
        </div>
    <?php endif; ?>
</div>

<!-- Модальные окна -->
<div class="modal fade gallery-modal" id="galleryModal" tabindex="-1">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="galleryModalTitle">
                    <i class="fas fa-images me-2"></i>
                    Галерея работ
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div id="galleryGrid" class="gallery-grid"></div>
            </div>
        </div>
    </div>
</div>

<div class="modal fade" id="mediaModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content">
            <div class="modal-header border-0">
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body d-flex align-items-center justify-content-center">
                <img id="modalImage" class="modal-media" style="display: none;">
                <video id="modalVideo" class="modal-media" controls style="display: none;"></video>
            </div>
        </div>
    </div>
</div>