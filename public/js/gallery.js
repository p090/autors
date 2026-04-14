// public/js/gallery.js
let galleryModal = null;
let mediaModal = null;
let allAuthors = [];
let currentFilter = '';

document.addEventListener("DOMContentLoaded", function() {
    galleryModal = new bootstrap.Modal(document.getElementById("galleryModal"));
    mediaModal = new bootstrap.Modal(document.getElementById("mediaModal"));
    
    // Настройка поиска
    const searchInput = document.getElementById('searchInput');
    const searchButton = document.getElementById('searchButton');
    const clearSearch = document.getElementById('clearSearch');
    
    if (searchInput && searchButton) {
        const filterAuthors = () => {
            currentFilter = searchInput.value.trim().toLowerCase();
            if (currentFilter) {
                clearSearch.style.display = 'block';
                const filtered = allAuthors.filter(author => 
                    author.name.toLowerCase().includes(currentFilter) || 
                    author.bio.toLowerCase().includes(currentFilter)
                );
                renderAuthors(filtered);
                updateAuthorCount(filtered.length);
            } else {
                clearSearch.style.display = 'none';
                renderAuthors(allAuthors);
                updateAuthorCount(allAuthors.length);
            }
        };
        
        searchButton.addEventListener('click', filterAuthors);
        searchInput.addEventListener('keypress', (e) => {
            if (e.key === 'Enter') filterAuthors();
        });
        
        if (clearSearch) {
            clearSearch.addEventListener('click', () => {
                searchInput.value = '';
                filterAuthors();
            });
        }
    }
    
    // Загрузка данных
    if (window.IS_STATIC && window.GALLERY_DATA) {
        // Статическая версия - данные уже внедрены
        allAuthors = window.GALLERY_DATA;
        renderAuthors(allAuthors);
        updateAuthorCount(allAuthors.length);
    } else if (!window.IS_STATIC) {
        // Динамическая версия - загружаем через AJAX
        loadDynamicData();
    } else {
        // Ошибка - нет данных
        document.getElementById('authorsList').innerHTML = `
            <div class="alert alert-danger text-center">
                <i class="fas fa-exclamation-triangle me-2"></i>
                Ошибка: данные галереи не найдены. Пожалуйста, сгенерируйте галерею заново.
            </div>
        `;
    }
});

function updateAuthorCount(count) {
    const authorCountDiv = document.getElementById('authorCount');
    const foundCountSpan = document.getElementById('foundCount');
    const statsInfo = document.getElementById('statsInfo');
    
    if (currentFilter) {
        if (authorCountDiv) authorCountDiv.style.display = 'block';
        if (foundCountSpan) foundCountSpan.textContent = count;
        if (statsInfo && allAuthors.length > 0) {
            statsInfo.innerHTML = `${count} авторов из ${allAuthors.length} (отфильтровано)`;
        }
    } else {
        if (authorCountDiv) authorCountDiv.style.display = 'none';
        if (statsInfo && allAuthors.length > 0) {
            const totalWorks = allAuthors.reduce((sum, a) => sum + (a.works_count || 0), 0);
            statsInfo.innerHTML = `${allAuthors.length} авторов, ${totalWorks} работ`;
        }
    }
}

function loadDynamicData() {
    // Динамическая версия - собираем данные из уже отрендеренных карточек
    const authorCards = document.querySelectorAll('.author-card');
    if (authorCards.length > 0) {
        allAuthors = Array.from(authorCards).map(card => {
            const header = card.querySelector('.author-header');
            const nameEl = header?.querySelector('.author-name');
            const bioEl = header?.querySelector('.author-bio');
            const statsSpan = card.querySelector('.author-stats');
            
            // Извлекаем имя (первый текстовый узел)
            let name = '';
            if (nameEl) {
                for (let node of nameEl.childNodes) {
                    if (node.nodeType === Node.TEXT_NODE && node.textContent.trim()) {
                        name = node.textContent.trim();
                        break;
                    }
                }
            }
            
            // Извлекаем количество работ
            let worksCount = 0;
            if (statsSpan) {
                const match = statsSpan.textContent.match(/\d+/);
                if (match) worksCount = parseInt(match[0]);
            }
            
            return {
                id: card.dataset.folder || name,
                name: name,
                bio: bioEl?.textContent?.replace(/[^\w\sа-яё]/gi, '').trim() || '',
                works_count: worksCount,
                folder: card.dataset.folder
            };
        });
    }
}

function renderAuthors(authors) {
    const container = document.getElementById('authorsList');
    
    if (!container) return;
    
    if (authors.length === 0) {
        container.innerHTML = `
            <div class="no-results text-center">
                <i class="fas fa-search fa-3x mb-3"></i>
                <h3 class="text-white mb-2">Ничего не найдено</h3>
                <p class="text-white-50 mb-4">По вашему запросу "${escapeHtml(currentFilter)}" ничего не найдено</p>
                <button class="btn btn-outline-light" onclick="resetSearch()">
                    <i class="fas fa-arrow-left me-1"></i>
                    Показать всех авторов
                </button>
            </div>
        `;
        return;
    }
    
    container.innerHTML = authors.map(author => renderAuthorCard(author)).join('');
    
    // Добавляем обработчики для кнопок галереи
    document.querySelectorAll('.gallery-btn').forEach(btn => {
        btn.addEventListener('click', (e) => {
            e.stopPropagation();
            const folder = btn.dataset.folder;
            const name = btn.dataset.name;
            if (folder && name) {
                openAuthorGallery(folder, name);
            }
        });
    });
}

function renderAuthorCard(author) {
    const hasMeta = author.bio && author.bio !== 'Информация об авторе не указана';
    const headerClass = !hasMeta ? 'no-meta' : '';
    const bioClass = !hasMeta ? 'no-meta' : '';
    const infoBadge = !hasMeta ? '<span class="info-badge"><i class="fas fa-info-circle"></i> без описания</span>' : '';
    const worksCount = author.works_count || (author.works ? author.works.length : 0);
    const videosCount = author.videos_count || (author.works ? author.works.filter(w => w.type === 'video').length : 0);
    
    return `
        <div class="author-card card" data-folder="${escapeHtml(author.id)}">
            <div class="author-header ${headerClass}">
                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2">
                    <div class="flex-grow-1">
                        <div class="author-name">
                            <i class="fas fa-user-circle"></i>
                            ${escapeHtml(author.name)}
                            ${infoBadge}
                            <span class="author-stats">
                                <i class="fas fa-images"></i>
                                ${worksCount}
                                ${videosCount > 0 ? `<i class="fas fa-video ms-1"></i>${videosCount}` : ''}
                            </span>
                        </div>
                        <div class="author-bio ${bioClass}">
                            <i class="fas fa-${hasMeta ? 'quote-left' : 'exclamation-triangle'} me-1"></i>
                            ${escapeHtml(author.bio || 'Информация об авторе не указана')}
                        </div>
                    </div>
                    <div class="author-links">
                        ${author.civitai_link ? `
                            <a href="${escapeHtml(author.civitai_link)}" target="_blank" class="author-link">
                                <i class="fab fa-civitai"></i>
                                Civitai
                            </a>
                        ` : ''}
                        ${author.website ? `
                            <a href="${escapeHtml(author.website)}" target="_blank" class="author-link">
                                <i class="fas fa-globe"></i>
                                Сайт
                            </a>
                        ` : ''}
                        <button class="gallery-btn" data-folder="${escapeHtml(author.id)}" data-name="${escapeHtml(author.name)}">
                            <i class="fas fa-images"></i>
                            Галерея (${worksCount})
                        </button>
                    </div>
                </div>
            </div>
        </div>
    `;
}

async function openAuthorGallery(folder, authorName) {
    let works = [];
    
    if (window.IS_STATIC && window.GALLERY_DATA) {
        // Статическая версия - берем данные из внедренного массива
        const author = window.GALLERY_DATA.find(a => a.id === folder || a.name === authorName);
        if (author && author.works) {
            works = author.works;
        } else {
            console.error('Author not found in static data:', folder);
            return;
        }
    } else {
        // Динамическая версия - запрос к серверу
        try {
            const response = await fetch(`gallery.php?action=getAuthorWorks&folder=${encodeURIComponent(folder)}`, {
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            });
            const data = await response.json();
            if (data.error) {
                console.error(data.error);
                return;
            }
            works = data.works;
        } catch (error) {
            console.error('Error loading works:', error);
            return;
        }
    }
    
    openGallery(works, authorName);
}

function openGallery(works, authorName) {
    const galleryGrid = document.getElementById("galleryGrid");
    const modalTitle = document.getElementById("galleryModalTitle");
    
    if (!galleryGrid || !modalTitle) return;
    
    modalTitle.innerHTML = '<i class="fas fa-images me-2"></i>' + escapeHtml(authorName) + ' - все работы (' + works.length + ')';
    
    if (works.length === 0) {
        galleryGrid.innerHTML = `
            <div class="text-center text-white py-5">
                <i class="fas fa-folder-open fa-3x mb-3"></i>
                <p>У этого автора пока нет работ</p>
            </div>
        `;
        galleryModal.show();
        return;
    }
    currentWorks = works.slice(0, 20);
    galleryGrid.innerHTML = currentWorks.map(work => {
        const isVideo = work.type === 'video';
        const thumbnailPath = work.thumbnail ? work.thumbnail.replace(/\\/g, '/') : null;
        const workPath = work.path.replace(/\\/g, '/');
        
        const mediaHtml = isVideo && thumbnailPath
            ? `<img class="gallery-media" src="${thumbnailPath}" alt="${escapeHtml(work.name)}" loading="lazy">`
            : (isVideo 
                ? `<video class="gallery-media" preload="metadata"><source src="${workPath}"></video>`
                : `<img class="gallery-media" src="${workPath}" alt="${escapeHtml(work.name)}" loading="lazy">`);
        
        return `
            <div class="gallery-item" onclick="openMedia('${workPath.replace(/'/g, "\\'")}', '${work.type}')">
                <div class="position-relative">
                    ${mediaHtml}
                    ${isVideo ? '<div class="play-icon-small"><i class="fas fa-play-circle"></i></div>' : ''}
                </div>
                <div class="gallery-item-name" title="${escapeHtml(work.name)}">
                    <i class="fas fa-${isVideo ? 'video' : 'image'} me-1"></i>
                    ${escapeHtml(work.name.length > 50 ? work.name.substring(0, 47) + '...' : work.name)}
                </div>
            </div>
        `;
    }).join('');
    
    galleryModal.show();
}

function openMedia(filePath, type) {
    const modalImage = document.getElementById("modalImage");
    const modalVideo = document.getElementById("modalVideo");
    
    if (!modalImage || !modalVideo) return;
    
    let normalizedPath = filePath.replace(/\\/g, '/');
    
    if (type === "image") {
        modalImage.style.display = "block";
        modalVideo.style.display = "none";
        modalVideo.pause();
        modalImage.src = normalizedPath;
    } else {
        modalImage.style.display = "none";
        modalVideo.style.display = "block";
        modalVideo.src = normalizedPath;
        modalVideo.load();
        modalVideo.play().catch(e => console.log('Autoplay prevented:', e));
    }
    
    if (galleryModal) galleryModal.hide();
    setTimeout(() => {
        if (mediaModal) mediaModal.show();
    }, 300);
}

function resetSearch() {
    const searchInput = document.getElementById('searchInput');
    if (searchInput) {
        searchInput.value = '';
        currentFilter = '';
        renderAuthors(allAuthors);
        updateAuthorCount(allAuthors.length);
        const clearSearch = document.getElementById('clearSearch');
        if (clearSearch) clearSearch.style.display = 'none';
    }
}

function escapeHtml(text) {
    if (!text) return '';
    const div = document.createElement('div');
    div.textContent = text;
    return div.innerHTML;
}

// Обработчик закрытия медиа модального окна
document.getElementById("mediaModal")?.addEventListener("hidden.bs.modal", function () {
    const modalVideo = document.getElementById("modalVideo");
    if (modalVideo) {
        modalVideo.pause();
        modalVideo.src = "";
    }
});

// Добавляем функцию в глобальную область для доступа из onclick
window.openMedia = openMedia;
window.resetSearch = resetSearch;
window.openAuthorGallery = openAuthorGallery;