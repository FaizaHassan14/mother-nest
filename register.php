<?php
// register page - mothers only. only name, phone and password are compulsory.
// (Kenya Data Protection Act - collect only what we need.)
require 'includes/db.php';
require 'includes/auth.php';
$page_title = 'Register';
$active = '';

$errors = [];
$full_name = '';
$phone = '';
$expected_delivery = '';
$sms = false;
$msg = '';

// check the form when it is sent
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $phone = str_replace(' ', '', $phone);
    $expected_delivery = trim($_POST['expected_delivery'] ?? '');
    $password = $_POST['password'] ?? '';
    $sms = isset($_POST['sms_reminders']);

    // name: must be there, letters and spaces only
    if ($full_name === '') {
        $errors['full_name'] = 'Please enter your full name.';
    } elseif (!preg_match("/^[A-Za-z' -]+$/", $full_name)) {
        $errors['full_name'] = 'Name can only have letters, spaces and hyphens.';
    }
    // phone: must be a Kenyan number like 0712345678
    if ($phone === '') {
        $errors['phone'] = 'Please enter your phone number.';
    } elseif (!preg_match('/^0[17]\d{8}$/', $phone)) {
        $errors['phone'] = 'Enter a phone number like 0712345678.';
    }
    // password: 8 or more, with a letter and a number
    if ($password === '') {
        $errors['password'] = 'Please choose a password.';
    } elseif (strlen($password) < 8 || !preg_match('/[A-Za-z]/', $password) || !preg_match('/[0-9]/', $password)) {
        $errors['password'] = 'Password must be 8+ characters with a letter and a number.';
    }
    // due date is optional, but if given it must be a real date
    if ($expected_delivery !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $expected_delivery)) {
        $errors['expected_delivery'] = 'Please pick a real date.';
    }

    // phone already used? check the database first
    if (!isset($errors['phone'])) {
        $stmt = $conn->prepare('SELECT id FROM users WHERE phone = ?');
        $stmt->bind_param('s', $phone);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) $errors['phone'] = 'This phone number is already registered.';
        $stmt->close();
    }

    // all good - save the new mother
    if (!$errors) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $role = 'mother';
        $stmt = $conn->prepare('INSERT INTO users (full_name, phone, password_hash, role) VALUES (?, ?, ?, ?)');
        $stmt->bind_param('ssss', $full_name, $phone, $hash, $role);
        $stmt->execute();
        $new_id = $stmt->insert_id;
        $stmt->close();

        // save her profile: due date (or none) and SMS choice (unticked = no)
        $sms_int = $sms ? 1 : 0;
        $due = $expected_delivery !== '' ? $expected_delivery : null;
        $stmt = $conn->prepare('INSERT INTO mother_profiles (user_id, expected_delivery, sms_reminders) VALUES (?, ?, ?)');
        $stmt->bind_param('isi', $new_id, $due, $sms_int);
        $stmt->execute();
        $stmt->close();

        // log her in straight away and go to her dashboard
        $stmt = $conn->prepare('SELECT id, full_name, role, facility_id FROM users WHERE id = ?');
        $stmt->bind_param('i', $new_id);
        $stmt->execute();
        $res = $stmt->get_result();
        login_user($res->fetch_assoc());
        $stmt->close();
        header('Location: mother.php');
        exit;
    }
    $msg = 'Please fix the mistakes below.';
}

require 'includes/header.php';
?>

<div class="page-title">
  <div class="container"><h1>Create your account</h1><p class="lead" style="margin:.4em 0 0">It takes less than a minute</p></div>
</div>

<section>
  <div class="container">
    <div class="card form-card">
      <form method="post" action="register.php">
        <p class="mute" style="font-size:.85rem"><span class="req">*</span> Compulsory. We only ask for what we need to create your account.</p>
        <?php if ($msg): ?><div class="msg show err"><?php echo e($msg); ?></div><?php endif; ?>
        <label for="rn">Full name <span class="req">*</span></label>
        <input id="rn" name="full_name" maxlength="60" autocomplete="name" value="<?php echo e($full_name); ?>" required>
        <?php if (isset($errors['full_name'])): ?><span class="error"><?php echo e($errors['full_name']); ?></span><?php endif; ?>
        <label for="rp">Phone number <span class="req">*</span></label>
        <input id="rp" name="phone" inputmode="tel" placeholder="07XX XXX XXX" autocomplete="tel" value="<?php echo e($phone); ?>" required>
        <?php if (isset($errors['phone'])): ?><span class="error"><?php echo e($errors['phone']); ?></span><?php endif; ?>
        <label for="re">Expected date of delivery <span class="mute" style="font-weight:400">(optional — you can add this later in your profile)</span></label>
        <input id="re" name="expected_delivery" type="date" value="<?php echo e($expected_delivery); ?>">
        <?php if (isset($errors['expected_delivery'])): ?><span class="error"><?php echo e($errors['expected_delivery']); ?></span><?php endif; ?>
        <label for="rw">Password <span class="req">*</span> <span class="mute" style="font-weight:400">(8+ characters, with a letter and a number)</span></label>
        <input id="rw" name="password" type="password" autocomplete="new-password" required>
        <?php if (isset($errors['password'])): ?><span class="error"><?php echo e($errors['password']); ?></span><?php endif; ?>
        <label class="check">
          <input id="rc" name="sms_reminders" type="checkbox"<?php if ($sms) echo ' checked'; ?>>
          I agree to receive SMS appointment reminders <span class="mute" style="font-weight:400">(optional — tick to opt in, you can change this later)</span>
        </label>
        <button class="btn block" type="submit" style="margin-top:18px">Create account</button>
      </form>
      <p class="privacy-note"><b>Your privacy:</b> We only ask for what we need to create your account and contact you about visits. Your details are only seen by your doctor and admin at your facility. You can ask to see or delete your data at any time.</p>
      <p class="center" style="margin-top:16px">Already registered? <a href="login.php">Log in</a></p>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
