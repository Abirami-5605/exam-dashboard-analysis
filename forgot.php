<?php
require_once __DIR__.'/config.php';
$msg = flash('ok'); $err = flash('err');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $login = trim($_POST['login']??''); $newpw=$_POST['password']??'';
    if (strlen($newpw)<6) { flash('err','Password must be ≥ 6 chars.'); redirect(BASE_URL.'/forgot.php'); }
    $hash = password_hash($newpw, PASSWORD_BCRYPT);
    $upd1 = $mysqli->prepare("UPDATE students SET password=? WHERE register_no=? OR email=?");
    $upd1->bind_param('sss',$hash,$login,$login); $upd1->execute(); $a=$upd1->affected_rows;
    $upd2 = $mysqli->prepare("UPDATE staff SET password=? WHERE staff_id=? OR email=?");
    $upd2->bind_param('sss',$hash,$login,$login); $upd2->execute(); $b=$upd2->affected_rows;
    if($a+$b>0){ flash('ok','Password reset successful. You can now sign in.'); redirect(BASE_URL.'/index.php'); }
    flash('err','No account found.'); redirect(BASE_URL.'/forgot.php');
}
$pageTitle='Reset Password'; include __DIR__.'/includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-hero"><div><div class="brand" style="color:#fff;"><i class="fa-solid fa-graduation-cap"></i> ExamAI</div>
  <h1>Reset your password</h1><p>Set a new password for your account.</p></div></div>
  <div class="auth-form">
    <form class="auth-card" method="post">
      <h2>Forgot Password</h2><p class="sub">Set a new password</p>
      <?php if($err):?><div class="alert error"><?=e($err)?></div><?php endif;?>
      <?php if($msg):?><div class="alert success"><?=e($msg)?></div><?php endif;?>
      <div class="field"><label>Register No / Staff ID / Email</label><input name="login" required></div>
      <div class="field"><label>New Password</label><input type="password" name="password" required minlength="6"></div>
      <button class="btn full"><i class="fa-solid fa-key"></i> Reset Password</button>
      <p style="text-align:center; margin-top:14px; font-size:13px;"><a href="<?=BASE_URL?>/index.php">Back to login</a></p>
    </form>
  </div>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
