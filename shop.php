<?php
$pageTitle = 'Shop';
require_once __DIR__ . '/includes/db.php';

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$products = $pdo->query("
    SELECT p.*, c.name AS categoryName
    FROM products p
    JOIN categories c ON p.categoryID = c.categoryID
    ORDER BY p.productID ASC
")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<section class="section">
    <div class="container">
        <div class="section-header">
            <h1>Jewelry Collection</h1>
            <p>Browse our handcrafted pieces, filter by category, and build your order.</p>
        </div>

        <div class="shop-toolbar">
            <div class="filter-pills">
                <button type="button" class="filter-btn active" data-category="all">All</button>
                <?php foreach ($categories as $cat): ?>
                    <button type="button" class="filter-btn" data-category="<?= (int)$cat['categoryID'] ?>">
                        <?= e($cat['name']) ?>
                    </button>
                <?php endforeach; ?>
            </div>
            <input type="text" id="shopSearch" class="search-input" placeholder="Search jewelry by name...">
        </div>

        <div class="shop-layout">
            <div>
                <div class="grid-3" id="productGrid">
                    <?php foreach ($products as $p): ?>
                        <article class="card product-card"
                                 data-category="<?= (int)$p['categoryID'] ?>"
                                 data-name="<?= e($p['name']) ?>"
                                 data-desc="<?= e($p['description']) ?>">
                            <img class="card-img" src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>" <?= fallbackImgAttr() ?>>
                            <div class="card-body">
                                <span class="card-meta"><?= e($p['categoryName']) ?> &middot; <?= (int)$p['stock'] ?> in stock</span>
                                <h3 class="card-title"><?= e($p['name']) ?></h3>
                                <p class="card-desc"><?= e($p['description']) ?></p>
                                <div class="card-price">$<?= number_format((float)$p['price'], 2) ?></div>
                                <button type="button"
                                        class="btn btn-sm btn-block add-to-cart-btn"
                                        data-id="<?= (int)$p['productID'] ?>"
                                        data-name="<?= e($p['name']) ?>"
                                        data-price="<?= e((string)$p['price']) ?>"
                                        data-stock="<?= (int)$p['stock'] ?>"
                                        <?= (int)$p['stock'] <= 0 ? 'disabled' : '' ?>>
                                    <?= (int)$p['stock'] > 0 ? 'Add to Cart' : 'Out of Stock' ?>
                                </button>
                            </div>
                        </article>
                    <?php endforeach; ?>
                </div>
                <p id="noProductsMsg" style="display:none; text-align:center; padding:2rem; color:#6c655c;">
                    No jewelry matched your search or filter.
                </p>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
