<?php
require_once __DIR__ . '/includes/db.php';

// ------------------------------------------------------------
// 1. Standalone Admin Login (when accessed directly via URL)
// ------------------------------------------------------------
$adminLoginError = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['admin_login'])) {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    $stmt = $pdo->prepare('SELECT * FROM users WHERE email = ? AND role = ? LIMIT 1');
    $stmt->execute([$email, 'admin']);
    $admin = $stmt->fetch();

    if ($admin && password_verify($password, $admin['password'])) {
        session_regenerate_id(true);
        $_SESSION['user'] = [
            'userID' => $admin['userID'],
            'name'   => $admin['name'],
            'email'  => $admin['email'],
            'role'   => $admin['role'],
        ];
        setFlash('success', 'Welcome back, ' . $admin['name'] . '.');
        redirect($_SERVER['PHP_SELF']);
    } else {
        $adminLoginError = 'Invalid admin credentials.';
    }
}

// Show standalone admin sign-in page if not logged in as admin
if (!isAdmin()):
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Access | Aurum Fine Jewelry</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <main class="main-content">
        <div class="container auth-wrap">
            <div class="form-card">
                <div class="section-header" style="margin-bottom: 1.5rem;">
                    <h1 style="font-size: 2rem;">Admin Access</h1>
                    <p>Authorized personnel only.</p>
                </div>

                <?php if ($adminLoginError): ?>
                    <div class="alert alert-error" style="margin: 0 0 1.25rem;">
                        <?= e($adminLoginError) ?>
                    </div>
                <?php endif; ?>

                <form method="POST">
                    <div class="form-group">
                        <label for="admin-email">Admin Email</label>
                        <input type="email" id="admin-email" name="email" required autocomplete="username">
                    </div>
                    <div class="form-group">
                        <label for="admin-password">Password</label>
                        <input type="password" id="admin-password" name="password" required autocomplete="current-password">
                    </div>
                    <button type="submit" name="admin_login" class="btn btn-block">Sign In</button>
                </form>
            </div>
        </div>
    </main>
</body>
</html>
<?php
    exit;
endif;

// ------------------------------------------------------------
// 2. Image Upload Helper
// ------------------------------------------------------------
function handleImageUpload(string $fieldName = 'image_file'): ?string
{
    if (!isset($_FILES[$fieldName]) || $_FILES[$fieldName]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }

    $file = $_FILES[$fieldName];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        throw new RuntimeException('Image upload failed (error code ' . $file['error'] . ').');
    }

    $maxBytes = 5 * 1024 * 1024; // 5 MB
    if ($file['size'] > $maxBytes) {
        throw new RuntimeException('Image file must be smaller than 5 MB.');
    }

    $allowedExt = ['jpg', 'jpeg', 'png', 'webp', 'gif'];
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, $allowedExt, true)) {
        throw new RuntimeException('Allowed image formats: JPG, JPEG, PNG, WEBP, GIF.');
    }

    $uploadDir = __DIR__ . '/uploads';
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0775, true);
    }

    $filename = bin2hex(random_bytes(8)) . '.' . $ext;
    $target   = $uploadDir . '/' . $filename;

    if (!move_uploaded_file($file['tmp_name'], $target)) {
        throw new RuntimeException('Could not save uploaded image. Check folder permissions on uploads/.');
    }

    return 'uploads/' . $filename;
}

// ------------------------------------------------------------
// 3. POST Action Handlers
// ------------------------------------------------------------
$currentScript = basename($_SERVER['PHP_SELF']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    try {
        // Add or Edit Product
        if ($action === 'add_product' || $action === 'edit_product') {
            $productID   = (int) ($_POST['productID'] ?? 0);
            $name        = trim($_POST['name'] ?? '');
            $description = trim($_POST['description'] ?? '');
            $price       = (float) ($_POST['price'] ?? -1);
            $stock       = (int) ($_POST['stock'] ?? -1);
            $categoryID  = (int) ($_POST['categoryID'] ?? 0);
            $featured    = isset($_POST['featured']) ? 1 : 0;
            $imageUrl    = trim($_POST['image_url'] ?? '');
            $existingImg = trim($_POST['existing_image'] ?? '');

            if ($name === '' || $description === '' || $price < 0 || $stock < 0 || $categoryID <= 0) {
                throw new RuntimeException('Please fill out all product fields with valid values.');
            }

            $uploadedPath = handleImageUpload('image_file');
            $finalImage   = $uploadedPath ?: ($imageUrl !== '' ? $imageUrl : $existingImg);

            if ($finalImage === '') {
                throw new RuntimeException('Please upload an image or provide an image URL.');
            }

            if ($action === 'add_product') {
                $stmt = $pdo->prepare(
                    'INSERT INTO products (name, description, price, stock, image, categoryID, featured)
                     VALUES (?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([$name, $description, $price, $stock, $finalImage, $categoryID, $featured]);
                setFlash('success', 'Product added successfully.');
            } else {
                $stmt = $pdo->prepare(
                    'UPDATE products
                     SET name = ?, description = ?, price = ?, stock = ?, image = ?, categoryID = ?, featured = ?
                     WHERE productID = ?'
                );
                $stmt->execute([$name, $description, $price, $stock, $finalImage, $categoryID, $featured, $productID]);
                setFlash('success', 'Product updated successfully.');
            }

            redirect($currentScript);
        }

        // Delete Product
        if ($action === 'delete_product') {
            $productID = (int) ($_POST['productID'] ?? 0);
            $stmt = $pdo->prepare('DELETE FROM products WHERE productID = ?');
            $stmt->execute([$productID]);
            setFlash('success', 'Product deleted.');
            redirect($currentScript);
        }

        // Update Order Status
        if ($action === 'update_order_status') {
            $orderID = (int) ($_POST['orderID'] ?? 0);
            $status  = trim($_POST['status'] ?? '');
            $allowedStatuses = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];

            if ($orderID > 0 && in_array($status, $allowedStatuses, true)) {
                $stmt = $pdo->prepare('UPDATE orders SET status = ? WHERE orderID = ?');
                $stmt->execute([$status, $orderID]);
                setFlash('success', 'Order #' . $orderID . ' status updated to ' . $status . '.');
            }
            redirect($currentScript . '#orders');
        }
    } catch (Throwable $ex) {
        setFlash('error', $ex->getMessage());
        redirect($currentScript);
    }
}

// ------------------------------------------------------------
// 4. Dashboard Data Queries
// ------------------------------------------------------------
$editProduct = null;
if (isset($_GET['edit'])) {
    $stmt = $pdo->prepare('SELECT * FROM products WHERE productID = ? LIMIT 1');
    $stmt->execute([(int) $_GET['edit']]);
    $editProduct = $stmt->fetch() ?: null;
}

$categories = $pdo->query('SELECT * FROM categories ORDER BY name ASC')->fetchAll();

$products = $pdo->query(
    'SELECT p.*, c.name AS categoryName
     FROM products p
     JOIN categories c ON p.categoryID = c.categoryID
     ORDER BY p.productID DESC'
)->fetchAll();

$orders = $pdo->query(
    'SELECT o.*, u.name AS customerName, u.email AS customerEmail
     FROM orders o
     JOIN users u ON o.userID = u.userID
     ORDER BY o.orderDate DESC'
)->fetchAll();

$orderItemsStmt = $pdo->prepare(
    'SELECT oi.quantity, oi.price, p.name AS productName
     FROM order_items oi
     JOIN products p ON oi.productID = p.productID
     WHERE oi.orderID = ?'
);

$messages = $pdo->query('SELECT * FROM messages ORDER BY sentAt DESC')->fetchAll();

$flash = getFlash();
$statusOptions = ['Pending', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Admin Dashboard | Aurum Fine Jewelry</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@400;500;600;700&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a href="<?= e($currentScript) ?>" class="brand">AURUM<span>ADMIN PANEL</span></a>

        <nav class="main-nav">
            <a href="#products">Products</a>
            <a href="#orders">Orders</a>
            <a href="#messages">Messages</a>
            <a href="index.php">View Store</a>
            <span class="nav-user">Hi, <?= e($_SESSION['user']['name']) ?></span>
            <a href="logout.php" class="btn btn-sm btn-outline">Logout</a>
        </nav>
    </div>
</header>

<main class="main-content">
    <?php if ($flash): ?>
        <div class="container">
            <div class="alert alert-<?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        </div>
    <?php endif; ?>

    <!-- Add / Edit Product Form -->
    <section class="section" id="products">
        <div class="container">
            <div class="section-header">
                <h1><?= $editProduct ? 'Edit Product' : 'Admin Dashboard' ?></h1>
                <p>Manage inventory, customer orders, and incoming boutique inquiries.</p>
            </div>

            <div class="form-card" style="margin-bottom: 3rem;">
                <h2 style="font-size: 1.6rem; margin-bottom: 1.25rem;">
                    <?= $editProduct ? 'Update Product #' . (int) $editProduct['productID'] : 'Add New Product' ?>
                </h2>

                <form method="POST" enctype="multipart/form-data">
                    <input type="hidden" name="action" value="<?= $editProduct ? 'edit_product' : 'add_product' ?>">
                    <?php if ($editProduct): ?>
                        <input type="hidden" name="productID" value="<?= (int) $editProduct['productID'] ?>">
                        <input type="hidden" name="existing_image" value="<?= e($editProduct['image']) ?>">
                    <?php endif; ?>

                    <div class="grid-2" style="gap: 1.25rem;">
                        <div class="form-group">
                            <label for="name">Product Name</label>
                            <input type="text" id="name" name="name" required
                                   value="<?= e($editProduct['name'] ?? '') ?>">
                        </div>

                        <div class="form-group">
                            <label for="categoryID">Category</label>
                            <select id="categoryID" name="categoryID" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $cat): ?>
                                    <option value="<?= (int) $cat['categoryID'] ?>"
                                        <?= isset($editProduct['categoryID']) && (int) $editProduct['categoryID'] === (int) $cat['categoryID'] ? 'selected' : '' ?>>
                                        <?= e($cat['name']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea id="description" name="description" rows="3" required><?= e($editProduct['description'] ?? '') ?></textarea>
                    </div>

                    <div class="grid-2" style="gap: 1.25rem;">
                        <div class="form-group">
                            <label for="price">Price ($)</label>
                            <input type="number" id="price" name="price" step="0.01" min="0" required
                                   value="<?= e((string) ($editProduct['price'] ?? '')) ?>">
                        </div>

                        <div class="form-group">
                            <label for="stock">Stock Quantity</label>
                            <input type="number" id="stock" name="stock" min="0" required
                                   value="<?= e((string) ($editProduct['stock'] ?? '0')) ?>">
                        </div>
                    </div>

                    <div class="grid-2" style="gap: 1.25rem;">
                        <div class="form-group">
                            <label for="image_file">Upload Image (optional, max 5 MB)</label>
                            <input type="file" id="image_file" name="image_file" accept=".jpg,.jpeg,.png,.webp,.gif">
                        </div>

                        <div class="form-group">
                            <label for="image_url">Or Image URL</label>
                            <input type="text" id="image_url" name="image_url"
                                   placeholder="https://example.com/ring.jpg"
                                   value="<?= e($editProduct['image'] ?? '') ?>">
                        </div>
                    </div>

                    <label class="checkbox-row">
                        <input type="checkbox" name="featured" value="1"
                            <?= !empty($editProduct['featured']) ? 'checked' : '' ?>>
                        Feature this piece on the Home page
                    </label>

                    <div style="display: flex; gap: 0.75rem; flex-wrap: wrap;">
                        <button type="submit" class="btn">
                            <?= $editProduct ? 'Save Changes' : 'Add Product' ?>
                        </button>
                        <?php if ($editProduct): ?>
                            <a href="<?= e($currentScript) ?>" class="btn btn-outline">Cancel Edit</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>

            <!-- Products Inventory Table -->
            <h2 style="font-size: 1.8rem; margin-bottom: 1rem;">Products Inventory (<?= count($products) ?>)</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Image</th>
                            <th>Name</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Featured</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$products): ?>
                            <tr><td colspan="7">No products found.</td></tr>
                        <?php else: ?>
                            <?php foreach ($products as $p): ?>
                                <tr>
                                    <td>
                                        <img src="<?= e($p['image']) ?>" alt="<?= e($p['name']) ?>"
                                             class="thumb" <?= fallbackImgAttr() ?>>
                                    </td>
                                    <td><strong><?= e($p['name']) ?></strong></td>
                                    <td><?= e($p['categoryName']) ?></td>
                                    <td>$<?= number_format((float) $p['price'], 2) ?></td>
                                    <td><?= (int) $p['stock'] ?></td>
                                    <td>
                                        <?php if ($p['featured']): ?>
                                            <span class="badge">Featured</span>
                                        <?php else: ?>
                                            —
                                        <?php endif; ?>
                                    </td>
                                    <td>
                                        <div style="display: flex; gap: 0.5rem; flex-wrap: wrap;">
                                            <a href="<?= e($currentScript) ?>?edit=<?= (int) $p['productID'] ?>"
                                               class="btn btn-sm btn-outline">Edit</a>
                                            <form method="POST" onsubmit="return confirm('Delete this product?');">
                                                <input type="hidden" name="action" value="delete_product">
                                                <input type="hidden" name="productID" value="<?= (int) $p['productID'] ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Customer Orders Table -->
    <section class="section" id="orders">
        <div class="container">
            <h2 style="font-size: 1.8rem; margin-bottom: 1rem;">Customer Orders (<?= count($orders) ?>)</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>Order #</th>
                            <th>Customer</th>
                            <th>Items</th>
                            <th>Shipping Address</th>
                            <th>Total</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$orders): ?>
                            <tr><td colspan="7">No orders yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($orders as $o): ?>
                                <?php
                                    $orderItemsStmt->execute([$o['orderID']]);
                                    $items = $orderItemsStmt->fetchAll();
                                ?>
                                <tr>
                                    <td><strong>#<?= (int) $o['orderID'] ?></strong></td>
                                    <td>
                                        <?= e($o['customerName']) ?><br>
                                        <small style="color: var(--muted);"><?= e($o['customerEmail']) ?></small>
                                    </td>
                                    <td>
                                        <?php foreach ($items as $item): ?>
                                            <div>
                                                <?= e($item['productName']) ?> &times; <?= (int) $item['quantity'] ?>
                                                <small style="color: var(--muted);">($<?= number_format((float) $item['price'], 2) ?>)</small>
                                            </div>
                                        <?php endforeach; ?>
                                    </td>
                                    <td><?= e($o['address']) ?></td>
                                    <td><strong>$<?= number_format((float) $o['totalAmount'], 2) ?></strong></td>
                                    <td><?= e(date('M j, Y g:i A', strtotime($o['orderDate']))) ?></td>
                                    <td>
                                        <form method="POST" style="display: flex; gap: 0.4rem; align-items: center;">
                                            <input type="hidden" name="action" value="update_order_status">
                                            <input type="hidden" name="orderID" value="<?= (int) $o['orderID'] ?>">
                                            <select name="status" style="padding: 0.35rem 0.5rem; border: 1px solid var(--border); font-size: 0.78rem;">
                                                <?php foreach ($statusOptions as $st): ?>
                                                    <option value="<?= e($st) ?>" <?= $o['status'] === $st ? 'selected' : '' ?>>
                                                        <?= e($st) ?>
                                                    </option>
                                                <?php endforeach; ?>
                                            </select>
                                            <button type="submit" class="btn btn-sm">Update</button>
                                        </form>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <!-- Contact Messages Table -->
    <section class="section" id="messages">
        <div class="container">
            <h2 style="font-size: 1.8rem; margin-bottom: 1rem;">Contact Messages (<?= count($messages) ?>)</h2>
            <div class="table-wrap">
                <table>
                    <thead>
                        <tr>
                            <th>From</th>
                            <th>Subject</th>
                            <th>Message</th>
                            <th>Received</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php if (!$messages): ?>
                            <tr><td colspan="4">No messages received yet.</td></tr>
                        <?php else: ?>
                            <?php foreach ($messages as $m): ?>
                                <tr>
                                    <td>
                                        <strong><?= e($m['name']) ?></strong><br>
                                        <small style="color: var(--muted);"><?= e($m['email']) ?></small>
                                        <?php if (!empty($m['phone'])): ?>
                                            <br><small style="color: var(--muted);"><?= e($m['phone']) ?></small>
                                        <?php endif; ?>
                                    </td>
                                    <td><?= e($m['subject']) ?></td>
                                    <td><?= nl2br(e($m['message'])) ?></td>
                                    <td><?= e(date('M j, Y g:i A', strtotime($m['sentAt']))) ?></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </section>
</main>

<footer class="site-footer">
    <div class="footer-bottom">
        &copy; <?= date('Y') ?> Aurum Fine Jewelry &mdash; Admin Panel
    </div>
</footer>
</body>
</html>
