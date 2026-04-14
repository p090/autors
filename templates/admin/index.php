<!-- Stats Cards -->
<div class="row mb-4">
    <div class="col-md-3 mb-3">
        <div class="card stats-card bg-primary text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Всего авторов</h6>
                        <h2 class="mb-0" id="totalAuthors"><?php echo $stats['total_authors']; ?></h2>
                    </div>
                    <i class="bi bi-people-fill fs-1"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stats-card bg-success text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Всего работ</h6>
                        <h2 class="mb-0" id="totalWorks"><?php echo $stats['total_works']; ?></h2>
                    </div>
                    <i class="bi bi-images fs-1"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stats-card bg-info text-white">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Видео</h6>
                        <h2 class="mb-0" id="totalVideos"><?php echo $stats['total_videos']; ?></h2>
                    </div>
                    <i class="bi bi-camera-reels fs-1"></i>
                </div>
            </div>
        </div>
    </div>
    <div class="col-md-3 mb-3">
        <div class="card stats-card bg-warning text-dark">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h6 class="card-title mb-0">Превью видео</h6>
                        <h2 class="mb-0" id="totalThumbnails"><?php echo $stats['total_thumbnails']; ?></h2>
                    </div>
                    <i class="bi bi-card-image fs-1"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Actions Bar -->
<div class="card mb-4">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-md-8">
                <button class="btn btn-primary me-2" onclick="openCreateModal()">
                    <i class="bi bi-plus-circle me-1"></i>
                    Добавить автора
                </button>
                <button class="btn btn-secondary me-2" onclick="loadAuthors()">
                    <i class="bi bi-arrow-repeat me-1"></i>
                    Обновить
                </button>
                <button class="btn btn-info me-2" onclick="generateAndView()">
                    <i class="bi bi-play-circle me-1"></i>
                    Сгенерировать и открыть
                </button>
                <button class="btn btn-warning" onclick="generateJSON()">
                    <i class="bi bi-filetype-json me-1"></i>
                    Сгенерировать JSON
                </button>
                <button class="btn btn-warning me-2" onclick="generateAllThumbnails()" id="generateAllThumbnailsBtn">
                    <i class="bi bi-camera-reels me-1"></i>
                    Создать все превью
                </button>
                <?php if (!$hasFFmpeg): ?>
                    <span class="text-warning ms-2">
                        <i class="bi bi-exclamation-triangle"></i>
                        FFmpeg не найден - превью для видео не будут создаваться
                    </span>
                <?php endif; ?>
            </div>
            <div class="col-md-4 mt-3 mt-md-0">
                <div class="input-group">
                    <span class="input-group-text">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control" id="searchAuthors" 
                           placeholder="Поиск авторов...">
                </div>
            </div>
        </div>

        <!-- Статистика по превью -->
        <?php if ($hasFFmpeg && ($authorsNeedingThumbnails > 0 || $totalMissingThumbnails > 0)): ?>
        <div class="alert alert-info mt-3 mb-0">
            <i class="bi bi-info-circle me-2"></i>
            <strong>Статус превью:</strong>
            <?php if ($authorsNeedingThumbnails > 0): ?>
                У <?php echo $authorsNeedingThumbnails; ?> авторов (<?=implode(', ', $authorsNeedingThumbnailsNames)?>) недостаточно превью 
                (всего нужно создать ~<?php echo $totalMissingThumbnails; ?> превью).
                <button class="btn btn-sm btn-warning ms-2" onclick="generateAllThumbnails()">
                    <i class="bi bi-play-fill me-1"></i>
                    Создать сейчас
                </button>
            <?php else: ?>
                Все превью созданы! 🎉
            <?php endif; ?>
        </div>
        <?php endif; ?>
    </div>
</div>

<!-- Authors List -->
<div id="authorsList">
    <div class="text-center py-5">
        <div class="spinner-border text-primary" role="status">
            <span class="visually-hidden">Загрузка...</span>
        </div>
        <p class="mt-3 text-muted">Загрузка списка авторов...</p>
    </div>
</div>

<!-- Modals -->
<?php echo $this->renderPartial('admin/modals'); ?>
<div class="toast-container position-fixed bottom-0 end-0 p-3"></div>