<?php
$pageTitle = 'Gallery & Events';
require_once __DIR__ . '/includes/header.php';

$posts = $pdo->query("SELECT * FROM posts ORDER BY postDate DESC")->fetchAll();
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h1>Gallery &amp; Atelier Events</h1>
            <p>Click any exhibition or story below to view full details in the lightbox.</p>
        </div>

        <div class="grid-3">
            <?php foreach ($posts as $post):
                $formattedDate = date('F j, Y', strtotime($post['postDate']));
            ?>
                <article class="card gallery-card"
                         data-title="<?= e($post['title']) ?>"
                         data-date="<?= e($formattedDate) ?>"
                         data-image="<?= e($post['image']) ?>"
                         data-description="<?= e($post['description']) ?>">
                    <img class="card-img" src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" <?= fallbackImgAttr() ?>>
                    <div class="card-body">
                        <span class="card-meta"><?= e($formattedDate) ?></span>
                        <h3 class="card-title"><?= e($post['title']) ?></h3>
                        <p class="card-desc"><?= e($post['description']) ?></p>
                        <span style="color:#b08434; font-weight:600; font-size:0.88rem;">View Details &rarr;</span>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Lightbox Detail Modal -->
<div class="lightbox" id="galleryLightbox" role="dialog" aria-modal="true">
    <div class="lightbox-content">
        <button type="button" class="lightbox-close" id="lbClose" aria-label="Close">&times;</button>
        <img id="lbImage" src="" alt="">
        <div class="lightbox-body">
            <span class="card-meta" id="lbDate"></span>
            <h2 id="lbTitle" style="margin-bottom:0.7rem;"></h2>
            <p id="lbDesc" style="color:#5a544c;"></p>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
