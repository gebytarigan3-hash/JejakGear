<?php
require_once __DIR__ . '/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$search = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');

// Ambil daftar kategori unik jika kolom category tersedia
$categories = [];
try {
    $catStmt = $pdo->query("SELECT DISTINCT category FROM products WHERE category IS NOT NULL AND category <> '' ORDER BY category ASC");
    $categories = $catStmt->fetchAll(PDO::FETCH_COLUMN);
} catch (Throwable $e) {
    $categories = [];
}

// Susun query produk berdasarkan pencarian dan kategori
$sql = "SELECT * FROM products WHERE 1=1";
$params = [];

if ($search !== '') {
    $sql .= " AND (name LIKE :q OR description LIKE :q)";
    $params[':q'] = '%' . $search . '%';
}

if ($category !== '' && $category !== 'all') {
    $sql .= " AND category = :category";
    $params[':category'] = $category;
}

$sql .= " ORDER BY id ASC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$products = $stmt->fetchAll(PDO::FETCH_ASSOC);

function resolveProductImage(array $product): string
{
    $rawImage = trim((string)($product['image'] ?? $product['gambar'] ?? ''));

    // Jika kolom di database sudah berisi path penuh, pakai langsung; jika hanya nama file, arahkan ke assets/images/products/
    if ($rawImage !== '') {
        if (str_starts_with($rawImage, 'assets/')) {
            $relativePath = $rawImage;
        } else {
            $relativePath = 'assets/images/products/' . basename($rawImage);
        }

        $diskPath = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $relativePath);
        if (is_file($diskPath)) {
            return $relativePath;
        }
    }

    // Fallback berdasarkan nama produk jika kolom gambar di DB masih kosong/berbeda
    $slugMap = [
        'carrier summit 45l' => 'carrier-45l.jpg',
        'daypack trail 20l' => 'daypack-20l.jpg',
        'tenda ridge 2p' => 'tenda-ridge-2p.jpg',
        'tenda camp 4p' => 'tenda-camp-4p.jpg',
        'nesting cook set' => 'nesting-cookset.jpg',
        'kompor portable' => 'kompor-portable.jpg',
        'headlamp 300 lumens' => 'headlamp-300.jpg',
        'senter rechargeable' => 'senter-rechargeable.jpg',
        'sleeping bag 5°c' => 'sleeping-bag.jpg',
        'sleeping bag' => 'sleeping-bag.jpg',
        'matras camping' => 'matras-camping.jpg',
        'sepatu hiking' => 'sepatu-hiking.jpg',
        'jas hujan outdoor' => 'jas-hujan.jpg',
    ];

    $nameKey = strtolower(trim((string)($product['name'] ?? '')));
    if (isset($slugMap[$nameKey])) {
        $mappedPath = 'assets/images/products/' . $slugMap[$nameKey];
        $mappedDisk = __DIR__ . DIRECTORY_SEPARATOR . str_replace('/', DIRECTORY_SEPARATOR, $mappedPath);
        if (is_file($mappedDisk)) {
            return $mappedPath;
        }
    }

    return '';
}

$cartCount = 0;
if (!empty($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    foreach ($_SESSION['cart'] as $item) {
        $cartCount += (int)($item['qty'] ?? $item['quantity'] ?? 1);
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>JejakGear — Perlengkapan Pendakian & Outdoor</title>
    <link rel="stylesheet" href="assets/style.css">
    <style>
        .product-card-img-wrap {
            width: 100%;
            aspect-ratio: 4 / 3;
            background: #f3f5f2;
            border-radius: 10px;
            overflow: hidden;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 12px;
        }
        .product-card-img-wrap img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .product-card-placeholder {
            font-size: 13px;
            color: #64748b;
            padding: 16px;
            text-align: center;
        }
    </style>
</head>
<body>
    <header class="navbar">
        <div class="container nav-inner">
            <a href="index.php" class="brand">JejakGear</a>
            <nav class="nav-links">
                <a href="index.php">Katalog</a>
                <a href="cart.php">Keranjang (<?= $cartCount ?>)</a>
                <?php if (!empty($_SESSION['user'])): ?>
                    <a href="logout.php">Logout</a>
                <?php else: ?>
                    <a href="login.php">Login</a>
                <?php endif; ?>
            </nav>
        </div>
    </header>

    <main class="container">
        <section class="hero">
            <div class="hero-text">
                <p class="eyebrow">Siapkan Petualanganmu</p>
                <h1>Perlengkapan tepat, langkah makin mantap.</h1>
                <p>Temukan perlengkapan pendakian pilihan untuk perjalanan yang lebih nyaman dan aman.</p>
                <a href="#katalog" class="btn-primary">Jelajahi produk &rarr;</a>
            </div>
        </section>

        <section id="katalog" class="catalog-section">
            <div class="catalog-header">
                <div>
                    <p class="eyebrow">Pilih Perlengkapan</p>
                    <h2>Produk pilihan</h2>
                </div>
                <span class="product-count"><?= count($products) ?> produk tersedia</span>
            </div>

            <form method="GET" action="index.php" class="filter-bar">
                <input
                    type="text"
                    name="q"
                    value="<?= htmlspecialchars($search, ENT_QUOTES, 'UTF-8') ?>"
                    placeholder="Cari tas, tenda, sepatu..."
                >
                <select name="category">
                    <option value="all">Semua kategori</option>
                    <?php foreach ($categories as $cat): ?>
                        <option value="<?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>" <?= $category === $cat ? 'selected' : '' ?>>
                            <?= htmlspecialchars($cat, ENT_QUOTES, 'UTF-8') ?>
                        </option>
                    <?php endforeach; ?>
                </select>
                <button type="submit" class="btn-secondary">Cari produk</button>
            </form>

            <?php if (empty($products)): ?>
                <p class="empty-state">Produk tidak ditemukan.</p>
            <?php else: ?>
                <div class="product-grid">
                    <?php foreach ($products as $product): ?>
                        <?php
                            $imgSrc = resolveProductImage($product);
                            $name = htmlspecialchars((string)($product['name'] ?? 'Produk'), ENT_QUOTES, 'UTF-8');
                            $desc = htmlspecialchars((string)($product['description'] ?? ''), ENT_QUOTES, 'UTF-8');
                            $catLabel = htmlspecialchars((string)($product['category'] ?? ''), ENT_QUOTES, 'UTF-8');
                            $price = (float)($product['price'] ?? 0);
                            $stock = (int)($product['stock'] ?? 0);
                            $id = (int)($product['id'] ?? 0);
                        ?>
                        <article class="product-card">
                            <div class="product-card-img-wrap">
                                <?php if ($imgSrc !== ''): ?>
                                    <img
                                        src="<?= htmlspecialchars($imgSrc, ENT_QUOTES, 'UTF-8') ?>"
                                        alt="<?= $name ?>"
                                        loading="lazy"
                                    >
                                <?php else: ?>
                                    <div class="product-card-placeholder"><?= $name ?></div>
                                <?php endif; ?>
                            </div>

                            <?php if ($catLabel !== ''): ?>
                                <span class="product-category"><?= $catLabel ?></span>
                            <?php endif; ?>

                            <h3 class="product-title"><?= $name ?></h3>
                            <p class="product-desc"><?= $desc ?></p>

                            <div class="product-meta">
                                <strong class="product-price">Rp<?= number_format($price, 0, ',', '.') ?></strong>
                                <span class="product-stock">Stok <?= $stock ?></span>
                            </div>

                            <form method="POST" action="cart.php" class="add-to-cart-form">
                                <input type="hidden" name="product_id" value="<?= $id ?>">
                                <input type="hidden" name="qty" value="1">
                                <button type="submit" class="btn-primary" <?= $stock <= 0 ? 'disabled' : '' ?>>
                                    + Keranjang
                                </button>
                            </form>
                        </article>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>
        </section>
    </main>

    <footer class="footer">
        <div class="container">
            <strong>JejakGear</strong>
            <p>Teman perjalanan untuk setiap jejak petualangan.</p>
        </div>
    </footer>
</body>
</html>
