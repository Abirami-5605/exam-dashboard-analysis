<?php
require_once __DIR__ . '/config.php';
$role = $_GET['role'] ?? 'student';
if (!in_array($role, ['student','staff'])) $role='student';
$err = flash('err'); $ok = flash('ok');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? 'student';
    $pw = $_POST['password'] ?? '';
    if ($role === 'staff') {
        $login = trim($_POST['login'] ?? '');
        $stmt = $mysqli->prepare("SELECT * FROM staff WHERE staff_id=? OR email=? LIMIT 1");
        $stmt->bind_param('ss',$login,$login);
        $stmt->execute();
        $u = $stmt->get_result()->fetch_assoc();
        if ($u && password_verify($pw, $u['password'])) {
            $_SESSION['staff_id_pk'] = $u['id'];
            $_SESSION['staff_name'] = $u['name'];
            redirect(BASE_URL.'/staff/dashboard.php');
        }
        flash('err','Invalid staff credentials.');
    } else {
        $reg = trim($_POST['login'] ?? '');
        $stmt = $mysqli->prepare("SELECT * FROM students WHERE register_no=? LIMIT 1");
        $stmt->bind_param('s',$reg);
        $stmt->execute();
        $u = $stmt->get_result()->fetch_assoc();
        if ($u && password_verify($pw, $u['password'])) {
            $_SESSION['student_id'] = $u['id'];
            $_SESSION['student_name'] = $u['name'];
            $_SESSION['register_no'] = $u['register_no'];
            redirect(BASE_URL.'/student/dashboard.php');
        }
        flash('err','Invalid student credentials.');
    }
    redirect(BASE_URL.'/index.php?role='.$role);
}
$pageTitle = 'Login';
include __DIR__ . '/includes/header.php';
?>
<div class="auth-wrap">
  <div class="auth-hero">
    <div>
      <div class="brand" style="color:#fff;"><i class="fa-solid fa-graduation-cap"></i> ExamAI</div>
      <h1>AI-Powered Exam Performance Dashboard</h1>
      <p>Get personalized insights, identify your strengths and weaknesses, and track your academic progress in real time.</p>
    </div>
    <div class="auth-features">
      <div><i class="fa-solid fa-brain"></i><span>AI insights & smart suggestions</span></div>
      <div><i class="fa-solid fa-chart-line"></i><span>Visual performance analytics</span></div>
      <div><i class="fa-solid fa-trophy"></i><span>Class rankings & comparisons</span></div>
      <div><i class="fa-solid fa-file-arrow-down"></i><span>Downloadable performance reports</span></div>
    </div>
  </div>
  <div class="auth-form">
    <form class="auth-card" method="post">
      <h2>Welcome back</h2>
      <p class="sub">Sign in to your <?= e($role) ?> account</p>
      <div class="role-tabs">
        <a href="?role=student" class="<?= $role==='student'?'active':'' ?>">Student</a>
        <a href="?role=staff" class="<?= $role==='staff'?'active':'' ?>">Staff</a>
      </div>
      <?php if ($err): ?><div class="alert error"><?= e($err) ?></div><?php endif; ?>
      <?php if ($ok): ?><div class="alert success"><?= e($ok) ?></div><?php endif; ?>
      <input type="hidden" name="role" value="<?= e($role) ?>">
      <div class="field">
        <label><?= $role==='staff' ? 'Staff ID or Email' : 'Register Number' ?></label>
        <input type="text" name="login" required placeholder="<?= $role==='staff' ? 'admin@college.com' : '23CS001' ?>">
      </div>
      <div class="field">
        <label>Password</label>
        <input type="password" name="password" required placeholder="••••••••">
      </div>
      <button class="btn full" type="submit"><i class="fa-solid fa-right-to-bracket"></i> Sign In</button>
      <div style="display:flex; justify-content:space-between; margin-top:14px; font-size:13px;">
        <a href="<?= BASE_URL ?>/forgot.php">Forgot password?</a>
        <?php if ($role==='student'): ?><a href="<?= BASE_URL ?>/signup.php">Create student account</a><?php endif; ?>
      </div>
      <div class="alert info" style="margin-top:18px; font-size:12px;">
        <strong>Demo:</strong>
        <?php if ($role==='staff'): ?>admin@college.com / admin123<?php else: ?>23CS001 / student123<?php endif; ?>
      </div>
    </form>
  </div>
</div>
<?php include __DIR__ . '/includes/footer.php'; ?>
