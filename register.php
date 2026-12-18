<?php
require_once "includes/config.php";
$page_title = "Create account"; $error = "";
if ($_SERVER['REQUEST_METHOD']==='POST') {
  $name=trim($_POST['name']??''); $email=strtolower(trim($_POST['email']??'')); $phone=trim($_POST['phone']??'');
  $password=$_POST['password']??''; $confirm=$_POST['confirm_password']??''; $address=trim($_POST['address']??''); $city=trim($_POST['city']??''); $pincode=trim($_POST['pincode']??'');
  if (!$name || !filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($password)<8 || $password!==$confirm) $error="Please enter valid details. Password must be at least 8 characters and both passwords must match.";
  else {
    try {
      $stmt=$pdo->prepare("INSERT INTO users(name,email,phone,password,address,city,pincode) VALUES(?,?,?,?,?,?,?)");
      $stmt->execute([$name,$email,$phone,password_hash($password,PASSWORD_DEFAULT),$address,$city,$pincode]);
      $_SESSION['user_id']=$pdo->lastInsertId(); $_SESSION['user_name']=$name; $_SESSION['is_admin']=false;
      $_SESSION['flash']="Welcome to FoodieHub, ". $name ."!";
      header("Location: menu.php"); exit;
    } catch(PDOException $e) { $error="That email address may already be registered."; }
  }
}
require "includes/header.php";
?>
<section class="form-wrap"><div class="form-intro"><span class="eyebrow">JOIN FOODIEHUB</span><h1>Good food starts<br>with <em>you.</em></h1><p>Create an account to order your favourites and track every order.</p><div class="form-illustration">🥗 🍕 🍰</div></div>
<form class="panel form-panel" method="post"><h2>Create your account</h2><p class="muted">Fill in your details below.</p><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?>
<label>Full name<input name="name" required value="<?= e($_POST['name']??'') ?>" placeholder="Your full name"></label>
<label>Email address<input type="email" name="email" required value="<?= e($_POST['email']??'') ?>" placeholder="you@example.com"></label>
<label>Phone number<input name="phone" required value="<?= e($_POST['phone']??'') ?>" placeholder="10-digit mobile number"></label>
<label>Password<input type="password" name="password" minlength="8" required placeholder="At least 8 characters"></label>
<label>Confirm password<input type="password" name="confirm_password" required placeholder="Re-enter password"></label>
<label>Delivery address<textarea name="address" rows="2" placeholder="House / street / area"><?= e($_POST['address']??'') ?></textarea></label>
<div class="two-fields"><label>City<input name="city" value="<?= e($_POST['city']??'') ?>" placeholder="City"></label><label>Pincode<input name="pincode" value="<?= e($_POST['pincode']??'') ?>" placeholder="Pincode"></label></div>
<button class="btn btn-primary btn-block">Create account</button><p class="form-foot">Already registered? <a href="login.php">Login</a></p></form></section>
<?php require "includes/footer.php"; ?>
