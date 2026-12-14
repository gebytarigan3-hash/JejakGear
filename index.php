<?php
require 'config.php';
$q = trim($_GET['q'] ?? '');
$category = trim($_GET['category'] ?? '');
$sql = "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id=p.category_id WHERE p.is_active=1";
$params = [];
if ($q !== '') { $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)"; $params[]="%$q%"; $params[]="%$q%"; }
if ($category !== '') { $sql .= " AND c.slug=?"; $params[]=$category; }
$sql .= " ORDER BY p.id DESC";
$stmt = $pdo->prepare($sql); $stmt->execute($params); $products = $stmt->fetchAll();
$categories = $pdo->query("SELECT * FROM categories ORDER BY name")->fetchAll();
$pageTitle = 'Perlengkapan Pendakian';
require 'partials/header.php';
?>
<section class="hero">
  <div><span class="eyebrow">SIAPKAN PETUALANGANMU</span><h1>Perlengkapan tepat,<br><em>langkah makin mantap.</em></h1>
  <p>Temukan perlengkapan pendakian pilihan untuk perjalanan yang lebih nyaman dan aman.</p>
  <a class="btn btn-light" href="#produk">Jelajahi produk <span>→</span></a></div>
  <div class="hero-art"><div class="sun"></div><div class="mountain m1"></div><div class="mountain m2"></div><div class="tent">⌃</div><span class="hero-note">EXPLORE • HIKE • REPEAT</span></div>
</section>
<section class="section" id="produk">
 <div class="section-heading"><div><span class="eyebrow">PILIH PERLENGKAPAN</span><h2>Produk pilihan</h2></div><span class="muted"><?= count($products) ?> produk tersedia</span></div>
 <form class="filters" method="get"><input name="q" value="<?= e($q) ?>" placeholder="Cari tas, tenda, sepatu...">
 <select name="category"><option value="">Semua kategori</option><?php foreach($categories as $c): ?><option value="<?= e($c['slug']) ?>" <?= $category===$c['slug']?'selected':'' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select>
 <button class="btn btn-dark">Cari produk</button></form>
 <div class="product-grid">
 <?php foreach($products as $p): ?><article class="product-card">
   <div class="product-visual <?= e($p['visual_class']) ?>"><span><?= e($p['emoji']) ?></span><small><?= e($p['category_name']) ?></small></div>
   <div class="product-info"><h3><?= e($p['name']) ?></h3><p><?= e($p['description']) ?></p><div class="product-bottom"><strong><?= rupiah($p['price']) ?></strong><span>Stok <?= (int)$p['stock'] ?></span></div>
   <form method="post" action="cart.php"><input type="hidden" name="action" value="add"><input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>"><button class="btn btn-dark btn-block" <?= $p['stock']<1?'disabled':'' ?>>+ Keranjang</button></form></div>
 </article><?php endforeach; ?>
 </div>
 <?php if (!$products): ?><div class="empty">Produk tidak ditemukan. Coba kata kunci lain.</div><?php endif; ?>
</section>
<?php require 'partials/footer.php'; ?>
