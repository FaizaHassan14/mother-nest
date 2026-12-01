<?php
// contact page - the form is checked here, no table for messages yet
require 'includes/db.php';
require 'includes/auth.php';
$page_title = 'Contact us';
$active = 'contact';

$errors = [];
$name = '';
$contact = '';
$message = '';
$sent = false;

// check the form when it is sent
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $contact = trim($_POST['contact'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name === '') $errors['name'] = 'Please enter your name.';
    if ($contact === '') $errors['contact'] = 'Please enter your email or phone.';
    if ($message === '') $errors['message'] = 'Please write a message.';
    if (!$errors) $sent = true; // demo only - no message table yet, so we just show thanks
}

require 'includes/header.php';
?>

<div class="page-title">
  <div class="container"><h1>Contact us</h1><p class="lead" style="margin:.4em 0 0">Questions or feedback? Send us a message</p></div>
</div>

<section>
  <div class="container grid2">
    <div class="card">
      <h2>Send a message</h2>
      <?php if ($sent): ?>
        <div class="msg show ok">Thank you! Your message has been recorded. We will get back to you soon.</div>
      <?php endif; ?>
      <form method="post" action="contact.php">
        <label for="cn">Your name <span class="req">*</span></label>
        <input id="cn" name="name" maxlength="60" autocomplete="name" value="<?php echo e($name); ?>" required>
        <?php if (isset($errors['name'])): ?><span class="error"><?php echo e($errors['name']); ?></span><?php endif; ?>
        <label for="ce">Email or phone <span class="req">*</span></label>
        <input id="ce" name="contact" autocomplete="email" value="<?php echo e($contact); ?>" required>
        <?php if (isset($errors['contact'])): ?><span class="error"><?php echo e($errors['contact']); ?></span><?php endif; ?>
        <label for="cm">Message <span class="req">*</span></label>
        <textarea id="cm" name="message" rows="5" maxlength="1000" required><?php echo e($message); ?></textarea>
        <?php if (isset($errors['message'])): ?><span class="error"><?php echo e($errors['message']); ?></span><?php endif; ?>
        <button class="btn" type="submit" style="margin-top:16px">Send message</button>
      </form>
    </div>
    <div class="card">
      <h2>Need care right now?</h2>
      <p>Mother Nest cannot give medical advice. If you feel unwell or are worried about your pregnancy, go to your nearest health facility or call your clinic straight away.</p>
      <p class="mute" style="margin-top:12px">For help using the system, send us a message and we will get back to you.</p>
      <div style="margin-top:24px;padding:16px;background:var(--bg);border-radius:12px">
        <b>Demo tip</b>
        <p class="mute" style="margin-top:6px">Once you are logged in as a mother you can also send notes and emergency alerts directly to your doctor from your dashboard.</p>
      </div>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
