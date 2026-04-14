let currentFolder = null;
let modal = null;
let authorsData = [];

document.addEventListener('DOMContentLoaded', function() {
    modal = new bootstrap.Modal(document.getElementById('authorModal'));
    loadAuthors();
    
    document.getElementById('searchAuthors').addEventListener('input', function(e) {
        filterAuthors(e.target.value);
    });
    
    document.getElementById('authorForm').addEventListener('submit', saveAuthor);
});

function showToast(message, type = 'success') {
    const toastContainer = document.querySelector('.toast-container');
    const toastId = 'toast-' + Date.now();
    const bgClass = type === 'success' ? 'bg-success' : (type === 'error' ? 'bg-danger' : 'bg-info');
    const icon = type === 'success' ? 'check-circle' : (type === 'error' ? 'exclamation-triangle' : 'info-circle');
    
    const toastHtml = `
        <div id="${toastId}" class="toast" role="alert" aria-live="assertive" aria-atomic="true">
            <div class="toast-header ${bgClass} text-white">
                <i class="bi bi-${icon} me-2"></i>
                <strong class="me-auto">Уведомление</strong>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="toast"></button>
            </div>
            <div class="toast-body">
                ${message}
            </div>
        </div>
    `;
    
    toastContainer.insertAdjacentHTML('beforeend', toastHtml);
    const toastElement = document.getElementById(toastId);
    const toast = new bootstrap.Toast(toastElement, { delay: 3000 });
    toast.show();
    
    toastElement.addEventListener('hidden.bs.toast', () => toastElement.remove());
}

async function loadAuthors() {
    try {
        const response = await fetch('?action=getAuthors', {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        authorsData = await response.json();
        filterAuthors(document.getElementById('searchAuthors').value);
        updateStats();
    } catch (error) {
        showToast('Ошибка загрузки авторов', 'error');
    }
}

function filterAuthors(searchTerm) {
    const filtered = authorsData.filter(author => 
        author.name.toLowerCase().includes(searchTerm.toLowerCase())
    );
    renderAuthors(filtered);
}

function getWorksText(count) {
    if (count % 10 === 1 && count % 100 !== 11) return 'работа';
    if ([2,3,4].includes(count % 10) && ![12,13,14].includes(count % 100)) return 'работы';
    return 'работ';
}

function escapeHtml(text) {
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

function renderAuthors(authors) {
    const container = document.getElementById('authorsList');
    
    if (authors.length === 0) {
        container.innerHTML = `
            <div class="text-center py-5">
                <i class="bi bi-people fs-1 text-muted"></i>
                <h3 class="text-muted mt-3">Нет авторов</h3>
                <p class="text-muted">Создайте первого автора, нажав кнопку "Добавить автора"</p>
            </div>
        `;
        return;
    }
    
    container.innerHTML = authors.map(author => {
        const noMetaClass = !author.has_meta ? 'no-meta' : '';
        const worksText = getWorksText(author.works_count);
        
        return `
            <div class="card author-card admin-card ${noMetaClass}">
                <div class="card-body">
                    <div class="row align-items-start">
                        <div class="col-md-7">
                            <h4 class="card-title mb-2">
                                ${!author.has_meta ? '<i class="bi bi-exclamation-triangle text-warning me-2"></i>' : '<i class="bi bi-person-circle me-2"></i>'}
                                ${escapeHtml(author.name)}
                                ${!author.has_meta ? '<small class="text-warning ms-2">(без описания)</small>' : ''}
                            </h4>
                            <p class="card-text mb-2">
                                <i class="bi bi-chat-quote me-1"></i>
                                ${escapeHtml(author.bio.substring(0, 100))}${author.bio.length > 100 ? '...' : ''}
                            </p>
                            <div class="mt-2">
                                <span class="work-badge me-2">
                                    <i class="bi bi-images"></i>
                                    ${author.works_count} ${worksText}
                                </span>
                                ${author.videos_count > 0 ? `
                                    <span class="work-badge me-2">
                                        <i class="bi bi-camera-reels"></i>
                                        ${author.videos_count} видео
                                    </span>
                                ` : ''}
                                ${author.thumbnails_count > 0 ? `
                                    <span class="work-badge thumbnail-badge">
                                        <i class="bi bi-card-image"></i>
                                        ${author.thumbnails_count} превью
                                    </span>
                                ` : ''}
                            </div>
                        </div>
                        <div class="col-md-5 text-md-end mt-3 mt-md-0">
                            <button class="btn btn-sm btn-outline-primary me-2" onclick="editAuthor('${author.folder}')">
                                <i class="bi bi-pencil"></i>
                                Редактировать
                            </button>
                            ${author.videos_count > 0 ? `
                                <button class="btn btn-sm btn-outline-info me-2" onclick="regenerateThumbnails('${author.folder}')">
                                    <i class="bi bi-card-image"></i>
                                    Регенирировать превью
                                </button>
                            ` : ''}
                            <button class="btn btn-sm btn-outline-danger" onclick="deleteAuthor('${author.folder}')">
                                <i class="bi bi-trash"></i>
                                Удалить
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        `;
    }).join('');
}
/**
 * Генерация превью для всех авторов
 */
async function generateAllThumbnails() {
    const btn = document.getElementById('generateAllThumbnailsBtn');
    const originalText = btn.innerHTML;
    
    // Показываем индикатор загрузки
    btn.innerHTML = '<i class="bi bi-hourglass-split me-1"></i> Создание превью...';
    btn.disabled = true;
    
    const formData = new FormData();
    formData.append('action', 'generateAllThumbnails');
    
    try {
        const response = await fetch('', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const result = await response.json();
        
        if (result.success) {
            showToast(result.message, 'success');
            
            // Если есть детали, показываем подробный отчет
            if (result.details && result.details.results) {
                const generatedAuthors = result.details.results.filter(r => r.generated > 0);
                if (generatedAuthors.length > 0) {
                    let details = 'Созданы превью для:\n';
                    generatedAuthors.forEach(r => {
                        details += `- ${r.author}: ${r.generated} из ${r.total}\n`;
                    });
                    console.log(details);
                }
            }
            
            // Обновляем список авторов для обновления статистики
            loadAuthors();
            
            // Обновляем страницу через секунду для обновления статистики
            setTimeout(() => {
                location.reload();
            }, 1500);
        } else {
            showToast('Ошибка: ' + result.error, 'error');
        }
    } catch (error) {
        showToast('Ошибка при создании превью: ' + error.message, 'error');
    } finally {
        btn.innerHTML = originalText;
        btn.disabled = false;
    }
}

async function regenerateThumbnails(folder) {
    if (!confirm('Вы уверены, что хотите пересоздать превью для всех видео этого автора?')) return;
    
    const formData = new FormData();
    formData.append('action', 'regenerateThumbnails');
    formData.append('folder', folder);
    
    try {
        const response = await fetch('', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const result = await response.json();
        
        if (result.success) {
            showToast(result.message, 'success');
            loadAuthors();
        } else {
            showToast('Ошибка: ' + result.error, 'error');
        }
    } catch (error) {
        showToast('Ошибка при создании превью', 'error');
    }
}

function updateStats() {
    const totalAuthors = authorsData.length;
    const totalWorks = authorsData.reduce((sum, author) => sum + author.works_count, 0);
    const totalVideos = authorsData.reduce((sum, author) => sum + author.videos_count, 0);
    const totalThumbnails = authorsData.reduce((sum, author) => sum + author.thumbnails_count, 0);
    
    document.getElementById('totalAuthors').textContent = totalAuthors;
    document.getElementById('totalWorks').textContent = totalWorks;
    document.getElementById('totalVideos').textContent = totalVideos;
    document.getElementById('totalThumbnails').textContent = totalThumbnails;
}

function openCreateModal() {
    currentFolder = null;
    document.getElementById('modalTitle').innerHTML = '<i class="bi bi-person-plus me-2"></i>Создание автора';
    document.getElementById('authorForm').reset();
    document.getElementById('authorFolder').value = '';
    modal.show();
}

async function editAuthor(folder) {
    try {
        const response = await fetch(`?action=getAuthor&folder=${folder}`, {
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const author = await response.json();
        currentFolder = folder;
        
        document.getElementById('modalTitle').innerHTML = '<i class="bi bi-pencil-square me-2"></i>Редактирование автора';
        document.getElementById('authorFolder').value = folder;
        document.getElementById('authorName').value = author.name;
        document.getElementById('authorBio').value = author.bio;
        document.getElementById('authorWebsite').value = author.website || '';
        modal.show();
    } catch (error) {
        showToast('Ошибка загрузки данных автора', 'error');
    }
}

async function saveAuthor(e) {
    e.preventDefault();
    
    const formData = new FormData(this);
    formData.append('action', 'saveAuthor');
    formData.append('folder', currentFolder || '');
    
    try {
        const response = await fetch('', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const result = await response.json();
        
        if (result.success) {
            modal.hide();
            loadAuthors();
            showToast(currentFolder ? 'Автор обновлен' : 'Автор создан', 'success');
        } else {
            showToast('Ошибка: ' + result.error, 'error');
        }
    } catch (error) {
        showToast('Ошибка сохранения', 'error');
    }
}

async function deleteAuthor(folder) {
    if (!confirm('Вы уверены, что хотите удалить этого автора и все его работы? Это действие нельзя отменить!')) return;
    
    const formData = new FormData();
    formData.append('action', 'deleteAuthor');
    formData.append('folder', folder);
    
    try {
        const response = await fetch('', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const result = await response.json();
        
        if (result.success) {
            loadAuthors();
            showToast('Автор удален', 'success');
        } else {
            showToast('Ошибка: ' + result.error, 'error');
        }
    } catch (error) {
        showToast('Ошибка удаления', 'error');
    }
}

async function generateGallery() {
    const formData = new FormData();
    formData.append('action', 'generate');
    
    try {
        const response = await fetch('', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const result = await response.json();
        
        if (result.success) {
            showToast(result.message, 'success');
        } else {
            showToast('Ошибка: ' + result.error, 'error');
        }
    } catch (error) {
        showToast('Ошибка генерации', 'error');
    }
}

async function generateAndView() {
    // Сначала генерируем недостающие превью
    await generateAllThumbnails();
    
    // Затем генерируем HTML
    await generateGallery();
    
    // Открываем галерею
    setTimeout(() => {
        window.open('gallery.html', '_blank');
    }, 1000);
} 
// Добавьте в admin.js
async function generateJSON() {
    const formData = new FormData();
    formData.append('action', 'generate');
    
    try {
        const response = await fetch('', {
            method: 'POST',
            body: formData,
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        });
        const result = await response.json();
        
        if (result.success) {
            let message = result.message;
            if (result.json_generated) {
                message += ' JSON файл создан в public/data/authors.json';
            }
            showToast(message, 'success');
        } else {
            showToast('Ошибка: ' + result.error, 'error');
        }
    } catch (error) {
        showToast('Ошибка генерации', 'error');
    }
}
