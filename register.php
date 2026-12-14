<?php
require 'config.php'; if(user_id()){header('Location: index.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $name=trim($_POST['name']??'');$email=trim($_POST['email']??'');$password=$_POST['password']??'';
 if(strlen($password)<6){$error='Password minimal 6 karakter.';}
 else {try{$s=$pdo->prepare("INSERT INTO users(name,email,password,role) VALUES(?,?,?,'customer')");$s->execute([$name,$email,password_hash($password,PASSWORD_DEFAULT)]);set_flash('Pendaftaran berhasil. Silakan masuk.');header('Location: login.php');exit;}catch(PDOException $e){$error='Email sudah terdaftar atau data tidak valid.';}}
}
$pageTitle='Daftar';require 'partials/header.php';?>
<div class="auth-wrap"><form class="auth-card" method="post"><span class="eyebrow">MULAI PETUALANGAN</span><h1>Buat akun</h1><p class="muted">Daftar untuk menyimpan keranjang dan melihat transaksi.</p><?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?><label>Nama lengkap</label><input name="name" required maxlength="100"><label>Email</label><input type="email" name="email" required><label>Password</label><input type="password" name="password" minlength="6" required><button class="btn btn-dark btn-block">Daftar</button><p class="center muted">Sudah punya akun? <a href="login.php">Masuk</a></p></form></div>
<?php require 'partials/footer.php';?>