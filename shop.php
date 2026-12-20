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
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
