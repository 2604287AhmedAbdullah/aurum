<?php
$pageTitle = 'Shop';
require_once __DIR__ . '/includes/db.php';

$clearCartFlag = false;

// Handle Checkout Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['place_order'])) {
    if (!isLoggedIn()) {
        setFlash('error', 'You must be logged in to complete checkout.');
        redirect('login.php');
    }

    $shippingAddress = trim($_POST['address'] ?? '');
    $cartData = json_decode($_POST['cart_json'] ?? '[]', true);

    if ($shippingAddress === '') {
        setFlash('error', 'Please enter a valid shipping address.');
        redirect('shop.php');
    }

    if (!is_array($cartData) || count($cartData) === 0) {
        setFlash('error', 'Your shopping cart is empty.');
        redirect('shop.php');
    }

    try {
        $pdo->beginTransaction();

        $verifiedItems = [];
        $totalAmount = 0.0;

        $prodStmt = $pdo->prepare("SELECT productID, name, price, stock FROM products WHERE productID = ? FOR UPDATE");

        foreach ($cartData as $item) {
            $pid = (int)($item['id'] ?? 0);
            $qty = (int)($item['qty'] ?? 0);
            if ($pid <= 0 || $qty <= 0) {
                throw new Exception('Invalid cart item detected.');
            }

            $prodStmt->execute([$pid]);
            $dbProd = $prodStmt->fetch();
            if (!$dbProd) {
                throw new Exception('One of the products in your cart is no longer available.');
            }
            if ((int)$dbProd['stock'] < $qty) {
                throw new Exception("Insufficient stock for {$dbProd['name']} (only {$dbProd['stock']} left).");
            }

            $unitPrice = (float)$dbProd['price'];
            $totalAmount += $unitPrice * $qty;
            $verifiedItems[] = [
                'productID' => $pid,
                'quantity'  => $qty,
                'price'     => $unitPrice
            ];
        }

        // Insert order
        $orderStmt = $pdo->prepare("
            INSERT INTO orders (userID, totalAmount, address, status)
            VALUES (?, ?, ?, 'Pending')
        ");
        $orderStmt->execute([$_SESSION['user']['userID'], $totalAmount, $shippingAddress]);
        $orderID = (int)$pdo->lastInsertId();

        // Insert order_items and deduct stock
        $itemStmt = $pdo->prepare("
            INSERT INTO order_items (orderID, productID, quantity, price)
            VALUES (?, ?, ?, ?)
        ");
        $stockStmt = $pdo->prepare("UPDATE products SET stock = stock - ? WHERE productID = ?");

        foreach ($verifiedItems as $vi) {
            $itemStmt->execute([$orderID, $vi['productID'], $vi['quantity'], $vi['price']]);
            $stockStmt->execute([$vi['quantity'], $vi['productID']]);
        }

        $pdo->commit();
        $_SESSION['clear_cart_once'] = true;
        setFlash('success', "Order #{$orderID} placed successfully! Total: $" . number_format($totalAmount, 2));
        redirect('shop.php');
    } catch (Exception $e) {
        if ($pdo->inTransaction()) {
            $pdo->rollBack();
        }
        setFlash('error', 'Checkout failed: ' . $e->getMessage());
        redirect('shop.php');
    }
}

if (!empty($_SESSION['clear_cart_once'])) {
    $clearCartFlag = true;
    unset($_SESSION['clear_cart_once']);
}

$categories = $pdo->query("SELECT * FROM categories ORDER BY name ASC")->fetchAll();
$products = $pdo->query("
    SELECT p.*, c.name AS categoryName
    FROM products p
    JOIN categories c ON p.categoryID = c.categoryID
    ORDER BY p.productID ASC
")->fetchAll();

require_once __DIR__ . '/includes/header.php';
?>

<?php if ($clearCartFlag): ?>
    <div id="clearCartFlag" hidden></div>
<?php endif; ?>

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

            <aside class="cart-panel">
                <h2 style="margin-bottom:0.8rem;">Your Cart</h2>
                <div id="cartItems"></div>

                <div class="cart-total">
                    <span>Total</span>
                    <span id="cartTotal">$0.00</span>
                </div>

                <?php if (isLoggedIn()): ?>
                    <form method="POST" action="shop.php" data-validate="checkout">
                        <input type="hidden" name="place_order" value="1">
                        <input type="hidden" name="cart_json" id="cartJsonInput" value="[]">

                        <div class="form-group">
                            <label for="checkoutAddress">Shipping Address</label>
                            <textarea id="checkoutAddress" name="address" rows="3" data-required="true"
                                      placeholder="Street, City, Postal Code"><?= e($_SESSION['user']['address'] ?? '') ?></textarea>
                        </div>

                        <button type="submit" class="btn btn-block">Complete Checkout</button>
                    </form>
                <?php else: ?>
                    <div class="alert alert-error" style="margin-top:0.5rem;">
                        Please <a href="login.php" style="text-decoration:underline;font-weight:700;">log in</a> or
                        <a href="register.php" style="text-decoration:underline;font-weight:700;">register</a> to check out.
                    </div>
                <?php endif; ?>
            </aside>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
