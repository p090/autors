<div class="modal fade" id="authorModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="bi bi-person-plus me-2"></i>
                    <span id="modalTitle">Создание автора</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="authorForm" enctype="multipart/form-data">
                <input type="hidden" id="authorFolder" name="folder">
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="authorName" class="form-label">
                            <i class="bi bi-person-badge me-1"></i>
                            Имя автора *
                        </label>
                        <input type="text" class="form-control" id="authorName" name="name" required>
                        <div class="form-text">Будет использовано как название папки</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="authorBio" class="form-label">
                            <i class="bi bi-chat-text me-1"></i>
                            Описание *
                        </label>
                        <textarea class="form-control" id="authorBio" name="bio" rows="4" required></textarea>
                    </div>
                    
                    <div class="mb-3">
                        <label for="authorWebsite" class="form-label">
                            <i class="bi bi-link-45deg me-1"></i>
                            Сайт (URL)
                        </label>
                        <input type="url" class="form-control" id="authorWebsite" name="website" 
                               placeholder="https://example.com">
                    </div>
                    
                    <div class="mb-3">
                        <label for="authorScreenshot" class="form-label">
                            <i class="bi bi-camera me-1"></i>
                            Скриншот/Аватар
                        </label>
                        <input type="file" class="form-control" id="authorScreenshot" name="screenshot" 
                               accept="image/*">
                        <div class="form-text">Рекомендуемый размер: 200x200px</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                        Отмена
                    </button>
                    <button type="submit" class="btn btn-primary">
                        <i class="bi bi-save me-1"></i>
                        Сохранить
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>