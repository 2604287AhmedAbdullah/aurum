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

<?php require_once __DIR__ . '/includes/footer.php'; ?>
