<?php
require_once __DIR__ . '/config.php';
$err=flash('err'); $ok=flash('ok');
if ($_SERVER['REQUEST_METHOD']==='POST') {
    $reg = trim($_POST['register_no']??''); $name=trim($_POST['name']??'');
    $email = trim($_POST['email']??''); $pw=$_POST['password']??'';
    $cid = (int)($_POST['classroom_id']??0);
    if(!$reg||!$name||strlen($pw)<6){ flash('err','Fill all fields, password ≥ 6 chars.'); redirect(BASE_URL.'/signup.php'); }
    $chk = $mysqli->prepare("SELECT id FROM students WHERE register_no=?"); $chk->bind_param('s',$reg); $chk->execute();
    if($chk->get_result()->fetch_assoc()){ flash('err','Register number already exists.'); redirect(BASE_URL.'/signup.php'); }
    $hash = password_hash($pw, PASSWORD_BCRYPT);
    $stmt = $mysqli->prepare("INSERT INTO students(register_no,name,email,password,classroom_id) VALUES(?,?,?,?,?)");
    $stmt->bind_param('ssssi',$reg,$name,$email,$hash,$cid);
    $stmt->execute();
    flash('ok','Account created. Please sign in.');
    redirect(BASE_URL.'/index.php');
}
$classes = $mysqli->query("SELECT id,department,batch,section FROM classrooms")->fetch_all(MYSQLI_ASSOC);
$pageTitle='Sign Up'; include __DIR__.'/includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-hero">
    <div><div class="brand" style="color:#fff;"><i class="fa-solid fa-graduation-cap"></i> ExamAI</div>
    <h1>Create your student account</h1>
    <p>Join your classroom and unlock AI-powered insights.</p></div>
  </div>
  <div class="auth-form">
    <form class="auth-card" method="post">
      <h2>Sign Up</h2><p class="sub">Student registration</p>
      <?php if($err):?><div class="alert error"><?=e($err)?></div><?php endif;?>
      <div class="field"><label>Register Number</label><input name="register_no" required></div>
      <div class="field"><label>Full Name</label><input name="name" required></div>
      <div class="field"><label>Email</label><input type="email" name="email"></div>
      <div class="field"><label>Classroom</label>
        <select name="classroom_id">
          <option value="0">— Select —</option>
          <?php foreach($classes as $c):?>
            <option value="<?=$c['id']?>"><?=e($c['department'].' / Batch '.$c['batch'].' / Sec '.$c['section'])?></option>
          <?php endforeach;?>
        </select>
      </div>
      <div class="field"><label>Password</label><input type="password" name="password" required minlength="6"></div>
      <button class="btn full"><i class="fa-solid fa-user-plus"></i> Create Account</button>
      <p style="text-align:center; margin-top:14px; font-size:13px;">Have an account? <a href="<?=BASE_URL?>/index.php">Sign in</a></p>
    </form>
  </div>
</div>
<?php include __DIR__.'/includes/footer.php'; ?>
