<?php
require 'config.php';require_login();
if(empty($_SESSION['cart'])){set_flash('Keranjang masih kosong.');header('Location: cart.php');exit;}
$ids=array_map('intval',array_keys($_SESSION['cart']));$marks=implode(',',array_fill(0,count($ids),'?'));$s=$pdo->prepare("SELECT * FROM products WHERE id IN ($marks) AND is_active=1");$s->execute($ids);$products=$s->fetchAll();$total=0;$valid=true;
foreach($products as $p){$qty=(int)$_SESSION['cart'][$p['id']];if($qty>$p['stock'])$valid=false;$total+=$qty*$p['price'];}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $address=trim($_POST['address']??'');$method=$_POST['payment_method']??'Transfer Bank';
 if(!$address)$error='Alamat pengiriman wajib diisi.';
 elseif(!$valid)$error='Stok salah satu produk tidak mencukupi. Perbarui keranjang.';
 else {
  try{$pdo->beginTransaction();$code='JG'.date('ymd').strtoupper(bin2hex(random_bytes(3)));$s=$pdo->prepare("INSERT INTO orders(user_id,order_code,total,shipping_address,payment_method,status) VALUES(?,?,?,?,?,'Diproses')");$s->execute([user_id(),$code,$total,$address,$method]);$orderId=(int)$pdo->lastInsertId();
   foreach($products as $p){$qty=(int)$_SESSION['cart'][$p['id']];$u=$pdo->prepare("UPDATE products SET stock=stock-? WHERE id=? AND stock>=?");$u->execute([$qty,$p['id'],$qty]);if($u->rowCount()!==1)throw new Exception('Stok berubah. Silakan ulangi checkout.');$d=$pdo->prepare("INSERT INTO order_items(order_id,product_id,product_name,price,quantity,subtotal) VALUES(?,?,?,?,?,?)");$d->execute([$orderId,$p['id'],$p['name'],$p['price'],$qty,$p['price']*$qty]);}
   $pdo->commit();unset($_SESSION['cart']);set_flash("Pesanan $code berhasil dibuat. Pembayaran: $method.");header('Location: orders.php');exit;
  }catch(Throwable $e){if($pdo->inTransaction())$pdo->rollBack();$error=$e->getMessage();}
 }
}
$pageTitle='Checkout';require 'partials/header.php';?>
<section class="section narrow"><span class="eyebrow">LANGKAH TERAKHIR</span><h1>Checkout</h1><?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?><div class="checkout-card"><h3>Ringkasan pesanan</h3><?php foreach($products as $p): ?><div class="summary-line"><span><?= e($p['name']) ?> × <?= (int)$_SESSION['cart'][$p['id']] ?></span><b><?= rupiah($p['price']*$_SESSION['cart'][$p['id']]) ?></b></div><?php endforeach; ?><div class="summary-line grand"><b>Total</b><strong><?= rupiah($total) ?></strong></div></div><form class="checkout-card" method="post"><h3>Informasi pengiriman</h3><label>Alamat lengkap</label><textarea name="address" rows="3" required placeholder="Nama jalan, nomor rumah, kecamatan, kota..."><?= e($_POST['address']??'') ?></textarea><label>Metode pembayaran</label><select name="payment_method"><option>Transfer Bank</option><option>COD (Bayar di Tempat)</option><option>E-Wallet</option></select><p class="hint">Ini adalah simulasi checkout untuk kebutuhan demonstrasi proyek, bukan pembayaran sungguhan.</p><button class="btn btn-dark btn-block">Buat pesanan</button></form></section>
<?php require 'partials/footer.php';?>