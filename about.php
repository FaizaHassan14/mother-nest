<?php
// about page
require 'includes/db.php';
require 'includes/auth.php';
$page_title = 'About Mother Nest';
$active = 'about';
require 'includes/header.php';
?>

<div class="page-title">
  <div class="container"><h1>About Mother Nest</h1><p class="lead" style="margin:.4em 0 0">Helping every mother keep her antenatal care visits</p></div>
</div>

<section>
  <div class="container grid2">
    <div class="card">
      <h2>What is Mother Nest?</h2>
      <p>Mother Nest is a web-based Maternal Health Appointment Management System for antenatal care (ANC) in Kenya. It helps expectant mothers book and keep track of their ANC visits, lets them message their doctor and raise emergency alerts, and gives healthcare workers and admins one clear place to see who is coming, who has missed a visit, and how the system is performing.</p>
    </div>
    <div class="card">
      <h2>Why we built it</h2>
      <p>Almost every mother in Kenya (98%) sees a skilled provider at least once during pregnancy, but only about two-thirds complete four or more visits, and just 29% begin in the first trimester.</p>
      <p>Late or missed visits can delay finding health concerns for mother and baby. Mother Nest fills the gap with shared appointment records, reminders, notes and alerts.</p>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <figure class="photo-banner">
      <img src="images/about-mother.jpg" alt="A mother hugging her young child at sunset by the sea">
      <figcaption>Every mother deserves care that follows her through pregnancy — and beyond.</figcaption>
    </figure>
  </div>
</section>

<section class="alt">
  <div class="container grid2">
    <div class="card">
      <h2>What we do</h2>
      <ul class="ticks">
        <li>Patient (mother) registration</li>
        <li>ANC appointment booking &amp; cancellation</li>
        <li>Appointment reminders (SMS-ready)</li>
        <li>Mother notes to doctor</li>
        <li>Emergency / pain alerts</li>
        <li>Doctor notes after every visit</li>
        <li>Missed-visits dashboard for doctors</li>
        <li>Admin progress overview</li>
        <li>Educational preparation videos</li>
      </ul>
    </div>
    <div class="card">
      <h2>What we do not do</h2>
      <p>Mother Nest only organises appointments and communication. It is not a diagnosis or treatment tool and it does not replace healthcare professionals. If you feel unwell or worried, contact your health facility directly or go to the nearest clinic.</p>
    </div>
  </div>
</section>

<section>
  <div class="container grid2">
    <div class="card">
      <h2>Your privacy and safety</h2>
      <ul class="ticks">
        <li>SMS reminders only if you agree</li>
        <li>Passwords stored as hashes</li>
        <li>Mothers see only their own appointments &amp; notes</li>
        <li>Doctors see only their own facility</li>
        <li>Appointment records hold no clinical details beyond notes the doctor chooses to write</li>
      </ul>
    </div>
    <div class="card">
      <h2>Three user roles</h2>
      <ul class="ticks">
        <li><b>Mother</b> – book visits, send notes &amp; alerts, read doctor notes, watch videos</li>
        <li><b>Doctor</b> – view missed visits, receive messages &amp; emergencies, write visit notes</li>
        <li><b>Admin</b> – see system-wide progress, facilities, users and open alerts</li>
      </ul>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
