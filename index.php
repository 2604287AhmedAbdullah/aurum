<?php
$pageTitle = 'Home';
require_once __DIR__ . '/includes/header.php';

$stmt = $pdo->query("
    SELECT p.*, c.name AS categoryName
    FROM products p
    JOIN categories c ON p.categoryID = c.categoryID
    WHERE p.featured = 1
    ORDER BY p.productID ASC
    LIMIT 4
");
$featuredProducts = $stmt->fetchAll();
?>

<section class="hero-slider" id="heroSlider">
    <div class="slide active">
        <img src="https://images.unsplash.com/photo-1515562141207-7a88fb7ce338?auto=format&fit=crop&w=1400&q=80" alt="Gold Jewelry Collection" <?= fallbackImgAttr() ?>>
        <div class="slide-caption">
            <h1>Timeless Craftsmanship in Solid Gold</h1>
            <p>Discover handcrafted rings, necklaces, and heirloom gemstones made for every milestone.</p>
            <a href="shop.php" class="btn">Explore Collection</a>
        </div>
    </div>
    <div class="slide">
        <img src="https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=1400&q=80" alt="Diamond Solitaire Rings" <?= fallbackImgAttr() ?>>
        <div class="slide-caption">
            <h1>Ethically Sourced Brilliance</h1>
            <p>Conflict-free diamonds hand-set by master jewelers in 18k gold and platinum.</p>
            <a href="shop.php" class="btn">Shop Rings</a>
        </div>
    </div>
    <div class="slide">
        <img src="https://images.unsplash.com/photo-1573408301185-9146fe634ad0?auto=format&fit=crop&w=1400&q=80" alt="Artisan Bracelets" <?= fallbackImgAttr() ?>>
        <div class="slide-caption">
            <h1>Everyday Luxury, Effortlessly Worn</h1>
            <p>Delicate chains, freshwater pearls, and sculpted cuffs designed for daily elegance.</p>
            <a href="gallery.php" class="btn">View Lookbook</a>
        </div>
    </div>

    <button class="slider-btn prev" aria-label="Previous Slide">&#10094;</button>
    <button class="slider-btn next" aria-label="Next Slide">&#10095;</button>
    <div class="slider-dots">
        <button class="slider-dot active" aria-label="Slide 1"></button>
        <button class="slider-dot" aria-label="Slide 2"></button>
        <button class="slider-dot" aria-label="Slide 3"></button>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="intro-box">
            <h2>Welcome to Aurum Fine Jewelry</h2>
            <p>
                Founded by independent goldsmiths, Aurum blends traditional hand-forging techniques with clean modern silhouettes.
                Every piece is hallmarked, ethically sourced, and finished in our studio for enduring beauty you can wear every day.
            </p>
            <a href="shop.php" class="btn">Visit the Shop</a>
        </div>
    </div>
</section>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h2>Featured Pieces</h2>
            <p>Our most-requested signature designs, handcrafted in limited quantities.</p>
        </div>

        <div class="grid-4">
            <?php foreach ($featuredProducts as $p): ?>
                <article class="card">
                    <img class="card-img" src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" <?= fallbackImgAttr() ?>>
                    <div class="card-body">
                        <span class="card-meta"><?= e($p['categoryName']) ?></span>
                        <h3 class="card-title"><?= e($p['name']) ?></h3>
                        <p class="card-desc"><?= e($p['description']) ?></p>
                        <div class="card-price">$<?= number_format((float)$p['price'], 2) ?></div>
                        <a href="shop.php" class="btn btn-sm btn-outline btn-block">Shop Now</a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
