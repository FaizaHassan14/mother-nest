<?php
// how it works page
require 'includes/db.php';
require 'includes/auth.php';
$page_title = 'How it works';
$active = 'how';
require 'includes/header.php';
?>

<div class="page-title">
  <div class="container"><h1>How it works</h1><p class="lead" style="margin:.4em 0 0">Simple for mothers, clear for doctors, useful for admins</p></div>
</div>

<section>
  <div class="container">
    <h2>For expectant mothers</h2>
    <div class="grid3" style="margin-top:20px">
      <div class="card"><div class="step-n">1</div><h3>Register</h3><p class="mute">Enter your name, phone number and a password. Choose whether you want SMS reminders.</p></div>
      <div class="card"><div class="step-n">2</div><h3>Book a visit</h3><p class="mute">Pick the date, clinic and time, then confirm. Your visit appears under upcoming visits.</p></div>
      <div class="card"><div class="step-n">3</div><h3>Stay connected</h3><p class="mute">Get reminders, send notes or emergency alerts to your doctor, read doctor notes after visits, and watch preparation videos.</p></div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <figure class="photo-banner">
      <img src="images/newborn.jpg" alt="A newborn baby sleeping peacefully wrapped in a soft blanket">
      <figcaption>Your baby is coming — prepare calmly, one step at a time.</figcaption>
    </figure>
  </div>
</section>

<section class="alt">
  <div class="container">
    <h2>For doctors</h2>
    <div class="grid3" style="margin-top:20px">
      <div class="card"><div class="step-n">1</div><h3>Log in</h3><p class="mute">Use your staff phone/email and password. You only see your own facility.</p></div>
      <div class="card"><div class="step-n">2</div><h3>Check missed visits &amp; alerts</h3><p class="mute">The dashboard lists mothers who missed a visit and any emergency messages, with phone numbers.</p></div>
      <div class="card"><div class="step-n">3</div><h3>Follow up &amp; write notes</h3><p class="mute">Call or text the mother. After a visit, write a short note that the mother can read on her dashboard.</p></div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <h2>For admins</h2>
    <div class="grid3" style="margin-top:20px">
      <div class="card"><div class="step-n">1</div><h3>Log in as Admin</h3><p class="mute">Use the admin credentials to open the system-wide dashboard.</p></div>
      <div class="card"><div class="step-n">2</div><h3>See progress</h3><p class="mute">View totals for mothers, doctors, scheduled and missed visits, and open emergencies.</p></div>
      <div class="card"><div class="step-n">3</div><h3>Monitor facilities</h3><p class="mute">See which facilities have the most activity and which alerts still need attention.</p></div>
    </div>
  </div>
</section>

<section class="alt">
  <div class="container grid2">
    <div class="card">
      <h2>Features available now</h2>
      <ul class="ticks">
        <li>Mother, doctor and admin login</li>
        <li>Booking and cancelling ANC visits</li>
        <li>Upcoming visits and visit history</li>
        <li>Mother notes to doctor</li>
        <li>Emergency / pain alerts</li>
        <li>Doctor notes after visits</li>
        <li>Missed-visits dashboard</li>
        <li>Admin progress overview</li>
        <li>Preparation videos page</li>
      </ul>
    </div>
    <div class="card">
      <h2>Coming in the next phase</h2>
      <ul class="ticks">
        <li>Live SMS sending &amp; reminder log</li>
        <li>Facility day schedule and walk-ins</li>
        <li>Reschedule visits from the doctor side</li>
        <li>Attendance reports and exports</li>
        <li>Real-time push notifications</li>
      </ul>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <div class="cta">
      <h2>Try it now</h2>
      <p>Create an account or log in with the demo details.</p>
      <a class="btn" href="register.php">Register</a>
      <a class="btn ghost" href="login.php">Log in</a>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
