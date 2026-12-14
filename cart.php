<?php
require 'config.php';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $action=$_POST['action']??'';
 if($action==='add'){$id=(int)($_POST['product_id']??0);$s=$pdo->prepare("SELECT stock FROM products WHERE id=? AND is_active=1");$s->execute([$id]);$p=$s->fetch();if($p && $p['stock']>0){$_SESSION['cart'][$id]=min((int)($_SESSION['cart'][$id]??0)+1,(int)$p['stock']);set_flash('Produk ditambahkan ke keranjang.');}else set_flash('Produk tidak tersedia.');}
 if($action==='update'){foreach(($_POST['qty']??[]) as $id=>$qty){$id=(int)$id;$qty=max(0,(int)$qty);$s=$pdo->prepare("SELECT stock FROM products WHERE id=?");$s->execute([$id]);$p=$s->fetch();if(!$p||$qty===0)unset($_SESSION['cart'][$id]);else $_SESSION['cart'][$id]=min($qty,(int)$p['stock']);}set_flash('Keranjang diperbarui.');}
 header('Location: cart.php');exit;
}
$items=[];$total=0;
if(!empty($_SESSION['cart'])){$ids=array_map('intval',array_keys($_SESSION['cart']));$marks=implode(',',array_fill(0,count($ids),'?'));$s=$pdo->prepare("SELECT * FROM products WHERE id IN ($marks)");$s->execute($ids);foreach($s as $p){$qty=(int)$_SESSION['cart'][$p['id']];$p['qty']=$qty;$p['subtotal']=$qty*$p['price'];$total+=$p['subtotal'];$items[]=$p;}}
$pageTitle='Keranjang';require 'partials/header.php';?>
<section class="section narrow"><span class="eyebrow">SEBELUM MELANGKAH</span><h1>Keranjang belanja</h1><?php if(!$items): ?><div class="empty">Keranjangmu masih kosong. <a href="index.php">Cari perlengkapan pendakian</a>.</div><?php else: ?><form method="post"><input type="hidden" name="action" value="update"><div class="cart-list"><?php foreach($items as $p): ?><div class="cart-row"><div class="mini-visual <?= e($p['visual_class']) ?>"><?= e($p['emoji']) ?></div><div class="cart-detail"><b><?= e($p['name']) ?></b><span><?= rupiah($p['price']) ?></span></div><input class="qty" type="number" min="0" max="<?= (int)$p['stock'] ?>" name="qty[<?= (int)$p['id'] ?>]" value="<?= $p['qty'] ?>"><strong><?= rupiah($p['subtotal']) ?></strong></div><?php endforeach; ?></div><button class="btn btn-outline">Perbarui keranjang</button></form><div class="total-box"><span>Total belanja</span><strong><?= rupiah($total) ?></strong><a class="btn btn-dark" href="checkout.php">Lanjut checkout →</a></div><?php endif; ?></section>
<?php require 'partials/footer.php';?>