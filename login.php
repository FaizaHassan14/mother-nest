<?php
// login page - mother, doctor and admin. pick the role first, then log in.
require 'includes/db.php';
require 'includes/auth.php';
$page_title = 'Log in';
$active = '';

// if already logged in, go straight to the right dashboard
$already = current_user();
if ($already) {
    $dash = $already['role'] === 'doctor' ? 'doctor.php' : ($already['role'] === 'admin' ? 'admin.php' : 'mother.php');
    header('Location: ' . $dash);
    exit;
}

$role = $_GET['role'] ?? 'mother';
if (!in_array($role, ['mother', 'doctor', 'admin'], true)) $role = 'mother';
$identifier = '';
$msg = '';

// check the login when it is sent
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $role = $_POST['role'] ?? 'mother';
    if (!in_array($role, ['mother', 'doctor', 'admin'], true)) $role = 'mother';
    $identifier = trim($_POST['identifier'] ?? '');
    $password = $_POST['password'] ?? '';
    if ($identifier === '' || $password === '') {
        $msg = 'Please enter your details.';
    } else {
        // find the user by phone or email, and only for the role picked
        $stmt = $conn->prepare('SELECT id, full_name, phone, password_hash, role, facility_id FROM users WHERE (phone = ? OR email = ?) AND role = ? AND is_active = 1');
        $stmt->bind_param('sss', $identifier, $identifier, $role);
        $stmt->execute();
        $res = $stmt->get_result();
        $user = $res->fetch_assoc();
        $stmt->close();
        // check the password against the saved hash
        if ($user && password_verify($password, $user['password_hash'])) {
            login_user($user);
            $dash = $role === 'doctor' ? 'doctor.php' : ($role === 'admin' ? 'admin.php' : 'mother.php');
            header('Location: ' . $dash);
            exit;
        }
        $msg = 'Wrong details or role. Please try again.';
    }
}

require 'includes/header.php';
?>

<div class="page-title">
  <div class="container"><h1>Log in</h1><p class="lead" style="margin:.4em 0 0">Choose your role and enter your details</p></div>
</div>

<section>
  <div class="container">
    <div class="card form-card">
      <div class="tabs" id="roleTabs">
        <a href="login.php?role=mother" class="<?php if ($role === 'mother') echo 'on'; ?>">Mother</a>
        <a href="login.php?role=doctor" class="<?php if ($role === 'doctor') echo 'on'; ?>">Doctor</a>
        <a href="login.php?role=admin" class="<?php if ($role === 'admin') echo 'on'; ?>">Admin</a>
      </div>
      <form method="post" action="login.php">
        <input type="hidden" name="role" value="<?php echo e($role); ?>">
        <label for="id"><?php echo $role === 'mother' ? 'Phone number' : 'Phone or email'; ?> <span class="req">*</span></label>
        <input id="id" name="identifier" placeholder="<?php echo $role === 'mother' ? '07XX XXX XXX' : 'Phone or email'; ?>" autocomplete="username" value="<?php echo e($identifier); ?>" required>
        <label for="pw">Password <span class="req">*</span></label>
        <input id="pw" name="password" type="password" autocomplete="current-password" required>
        <p class="mute" style="margin-top:14px;font-size:.85rem"><span class="req">*</span> Compulsory — both fields must be filled in.</p>
        <button class="btn block" type="submit" style="margin-top:18px">Log in</button>
        <?php if ($msg): ?><div class="msg show err"><?php echo e($msg); ?></div><?php endif; ?>
      </form>
      <?php if ($role === 'mother'): ?>
        <p class="center" style="margin-top:16px">New here? <a href="register.php">Register as a mother</a></p>
      <?php endif; ?>
      <div class="demo">
        <b>Demo accounts (testing only)</b><br>
        Mother: 0712345678 / pass123<br>
        Doctor: 0722000001 / staff123<br>
        Admin: 0700000000 / admin123
      </div>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
