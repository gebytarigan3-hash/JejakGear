<?php
require 'config.php';
if(user_id()){header('Location: index.php');exit;}
$error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
 $email=trim($_POST['email']??''); $password=$_POST['password']??'';
 $s=$pdo->prepare("SELECT id,name,email,password,role FROM users WHERE email=?");$s->execute([$email]);$u=$s->fetch();
 if($u && password_verify($password,$u['password'])){session_regenerate_id(true);$_SESSION['user']=['id'=>(int)$u['id'],'name'=>$u['name'],'email'=>$u['email'],'role'=>$u['role']];set_flash('Selamat datang, '.$u['name'].'!');header('Location: index.php');exit;}
 $error='Email atau password tidak sesuai.';
}
$pageTitle='Masuk';require 'partials/header.php';?>
<div class="auth-wrap"><form class="auth-card" method="post"><span class="eyebrow">SELAMAT DATANG KEMBALI</span><h1>Masuk akun</h1><p class="muted">Masuk untuk melanjutkan belanja perlengkapan pendakian.</p><?php if($error): ?><div class="alert"><?= e($error) ?></div><?php endif; ?><label>Email</label><input type="email" name="email" required placeholder="nama@email.com"><label>Password</label><input type="password" name="password" required placeholder="Masukkan password"><button class="btn btn-dark btn-block">Masuk</button><p class="center muted">Belum punya akun? <a href="register.php">Daftar sekarang</a></p><p class="hint">Demo admin: admin@jejakgear.test / admin123</p></form></div>
<?php require 'partials/footer.php';?>