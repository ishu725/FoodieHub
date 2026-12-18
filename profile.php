<?php
require_once "includes/config.php";require_login();if(is_admin()){header("Location: admin/dashboard.php");exit;}$stmt=$pdo->prepare("SELECT * FROM users WHERE id=?");$stmt->execute([$_SESSION['user_id']]);$user=$stmt->fetch();$error="";
if($_SERVER['REQUEST_METHOD']==='POST'){$name=trim($_POST['name']??'');$phone=trim($_POST['phone']??'');$address=trim($_POST['address']??'');$city=trim($_POST['city']??'');$pincode=trim($_POST['pincode']??'');$new=$_POST['new_password']??'';
 if(!$name||!$phone)$error="Name and phone are required.";
 else {if($new!==''){if(strlen($new)<8)$error="New password must contain at least 8 characters.";else{$stmt=$pdo->prepare("UPDATE users SET name=?,phone=?,address=?,city=?,pincode=?,password=? WHERE id=?");$stmt->execute([$name,$phone,$address,$city,$pincode,password_hash($new,PASSWORD_DEFAULT),$_SESSION['user_id']]);}}
 else{$stmt=$pdo->prepare("UPDATE users SET name=?,phone=?,address=?,city=?,pincode=? WHERE id=?");$stmt->execute([$name,$phone,$address,$city,$pincode,$_SESSION['user_id']]);}
 if(!$error){$_SESSION['user_name']=$name;$_SESSION['flash']="Profile updated.";header("Location: profile.php");exit;}}
}
$page_title="My Profile";require "includes/header.php";?>
<section class="page-heading"><span class="eyebrow">YOUR ACCOUNT</span><h1>My <em>profile</em></h1><p>Keep your details up to date.</p></section>
<form class="panel form-panel profile-form" method="post"><?php if($error): ?><div class="alert error"><?= e($error) ?></div><?php endif; ?><label>Full name<input name="name" required value="<?= e($_POST['name']??$user['name']) ?>"></label><label>Email address<input value="<?= e($user['email']) ?>" disabled></label><label>Phone number<input name="phone" required value="<?= e($_POST['phone']??$user['phone']) ?>"></label><label>Delivery address<textarea name="address" rows="3"><?= e($_POST['address']??$user['address']) ?></textarea></label><div class="two-fields"><label>City<input name="city" value="<?= e($_POST['city']??$user['city']) ?>"></label><label>Pincode<input name="pincode" value="<?= e($_POST['pincode']??$user['pincode']) ?>"></label></div><label>New password <span class="muted">(leave blank to keep current password)</span><input type="password" name="new_password" minlength="8"></label><button class="btn btn-primary">Save changes</button></form>
<?php require "includes/footer.php"; ?>
