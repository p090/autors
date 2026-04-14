<?php
$headerClass = !$author->hasMeta() ? 'no-meta' : '';
$bioClass = !$author->hasMeta() ? 'no-meta' : '';
$infoBadge = !$author->hasMeta() ? '<span class="info-badge"><i class="fas fa-info-circle"></i> без описания</span>' : '';
$images = $author->getWorksForGallery();

?>
<div class="author-card card">
    <div class="author-header <?php echo $headerClass; ?>">
        <div class="d-flex align-items-center justify-content-between gap-2">
            <div class="flex-grow-1">
                <div class="author-name">
                    <i class="fas fa-user-circle"></i>
                    <?php echo $this->escape($author->getName()); ?>
                    <?php echo $infoBadge; ?>
                    <span class="author-stats">
                        <i class="fas fa-images"></i>
                        <?php echo $author->getWorksCount(); ?>
                        <?php if ($author->getVideosCount() > 0): ?>
                            <i class="fas fa-video ms-1"></i><?php echo $author->getVideosCount(); ?>
                        <?php endif; ?>
                    </span>
                </div>
                <div class="author-bio <?php echo $bioClass; ?>">
                    <i class="fas fa-<?php echo $author->hasMeta() ? 'quote-left' : 'exclamation-triangle'; ?> me-1"></i>
                    <?php echo $this->escape($author->getBio()); ?>
                </div>
            </div>
            <div class="author-images">
                <?php
                $im_print_cnt = 0;
                foreach ($images as $key => $img) {
                    if (!isset($img["thumbnail"]))
                        continue;
                    $im_print_cnt++;
                    ?>
                    <img height="130" src="<?=$img["thumbnail"]?>" />
                <?php if($im_print_cnt>3)break; }?>
            </div> 
            <div class="author-links">
                <?php if ($author->getCivitaiLink()): ?>
                    <a href="<?php echo $author->getCivitaiLink(); ?>" target="_blank" class="author-link">
                        <i class="fab fa-civitai"></i>
                        Civitai
                    </a>
                <?php endif; ?>
                <?php if ($author->getWebsite()): ?>
                    <a href="<?php echo $this->escape($author->getWebsite()); ?>" target="_blank" class="author-link">
                        <i class="fas fa-globe"></i>
                        Сайт
                    </a>
                <?php endif; ?>
                <button class="gallery-btn" onclick="openAuthorGallery('<?php echo $author->getFolder(); ?>', '<?php echo $this->escape($author->getName()); ?>')">
                    <i class="fas fa-images"></i>
                    Галерея (<?php echo $author->getWorksCount(); ?>)
                </button>
            </div>
        </div>
    </div>
</div>