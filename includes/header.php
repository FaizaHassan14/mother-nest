<?php
// shared header. every page sets $page_title first, then includes this file.
if (!isset($page_title)) $page_title = 'Mother Nest';
if (!isset($active)) $active = '';
$user = current_user();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?php echo e($page_title); ?> | Mother Nest</title>
<meta name="description" content="Mother Nest helps expectant mothers in Kenya book and track antenatal care appointments, and helps health workers follow up on missed visits.">
<link rel="stylesheet" href="css/style.css">
</head>
<body>
<header class="site-header">
  <div class="container bar">
    <a class="brand" href="index.php"><span class="logo">&#9825;</span> Mother Nest</a>
    <button class="burger" aria-label="Menu">&#9776;</button>
    <nav class="menu" id="menu">
      <a href="index.php"<?php if ($active === 'home') echo ' class="on"'; ?>>Home</a>
      <a href="about.php"<?php if ($active === 'about') echo ' class="on"'; ?>>About</a>
      <a href="how-it-works.php"<?php if ($active === 'how') echo ' class="on"'; ?>>How it works</a>
      <a href="videos.php"<?php if ($active === 'videos') echo ' class="on"'; ?>>Videos</a>
      <a href="contact.php"<?php if ($active === 'contact') echo ' class="on"'; ?>>Contact</a>
      <?php if ($user): ?>
        <?php
        // each role has its own dashboard
        $dash = 'mother.php';
        if ($user['role'] === 'doctor') $dash = 'doctor.php';
        if ($user['role'] === 'admin') $dash = 'admin.php';
        ?>
        <a href="<?php echo $dash; ?>">My dashboard</a>
        <a href="logout.php" style="color:var(--danger)">Log out</a>
      <?php else: ?>
        <a href="login.php">Log in</a>
        <a href="register.php" class="btn sm" style="padding:6px 14px">Register</a>
      <?php endif; ?>
    </nav>
  </div>
</header>
