<?php
// home page
require 'includes/db.php';
require 'includes/auth.php';
$page_title = 'Home';
$active = 'home';
require 'includes/header.php';
?>

<section class="hero">
  <div class="container grid">
    <div>
      <span class="pill">Antenatal care, made simple &amp; caring</span>
      <h1>Never miss an antenatal visit.</h1>
      <p class="lead">Mother Nest helps expectant mothers in Kenya book, track and get reminders for their ANC appointments, and gives doctors and admins clear tools to follow up and support every mother.</p>
      <div class="actions">
        <a class="btn accent" href="register.php">Register as a mother</a>
        <a class="btn ghost" href="login.php">Log in</a>
      </div>
    </div>
    <div class="hero-img"><img src="images/hero-mother.jpg" alt="A smiling mother holding her baby up in the air against a bright colourful wall"></div>
  </div>
</section>

<section class="alt">
  <div class="container">
    <h2 class="center">Why it matters</h2>
    <p class="lead center">Most mothers see a health worker once. Far fewer keep going.</p>
    <div class="stats" style="margin-top:28px">
      <div><b>98%</b>of mothers see a skilled provider at least once</div>
      <div><b>2 in 3</b>complete four or more antenatal visits</div>
      <div><b>29%</b>begin antenatal care in the first trimester</div>
    </div>
    <p class="center mute" style="margin-top:20px">Source: Kenya National Bureau of Statistics (2022), Kenya Demographic and Health Survey.</p>
  </div>
</section>

<section>
  <div class="container">
    <h2 class="center">How it works</h2>
    <div class="grid3" style="margin-top:28px">
      <div class="card">
        <div class="step-n">1</div>
        <h3>Register</h3>
        <p class="mute">Create an account with your phone number. Choose if you want SMS reminders.</p>
      </div>
      <div class="card">
        <div class="step-n">2</div>
        <h3>Book your visit</h3>
        <p class="mute">Choose a date, time and clinic. Your upcoming visits stay in one place.</p>
      </div>
      <div class="card">
        <div class="step-n">3</div>
        <h3>Stay connected</h3>
        <p class="mute">Get reminders, send notes to your doctor, and alert them in an emergency.</p>
      </div>
    </div>
    <p class="center" style="margin-top:24px"><a href="how-it-works.php">See full details &rarr;</a></p>
  </div>
</section>

<section class="alt">
  <div class="container">
    <h2 class="center">Built for three roles</h2>
    <div class="grid3" style="margin-top:28px">
      <div class="card">
        <div class="feature-img"><img src="images/mother-baby.jpg" alt="A newborn baby's tiny feet wrapped in a soft white blanket"></div>
        <h3>For expectant mothers</h3>
        <ul class="ticks">
          <li>Book &amp; cancel ANC visits</li>
          <li>See upcoming visits &amp; history</li>
          <li>Write notes to your doctor</li>
          <li>Send emergency / pain alerts</li>
          <li>Watch preparation videos</li>
          <li>Read doctor notes after visits</li>
        </ul>
      </div>
      <div class="card">
        <div class="feature-img"><img src="images/doctor-mother.jpg" alt="A smiling female doctor in a white coat"></div>
        <h3>For doctors</h3>
        <ul class="ticks">
          <li>See missed visits at a glance</li>
          <li>Receive mother notes &amp; alerts</li>
          <li>Write notes after every visit</li>
          <li>Phone numbers ready for follow-up</li>
          <li>Only see your own facility</li>
        </ul>
      </div>
      <div class="card">
        <div class="feature-img"><img src="images/admin-care.jpg" alt="Hands held together in care and support"></div>
        <h3>For admins</h3>
        <ul class="ticks">
          <li>Overview of all progress</li>
          <li>Total mothers, doctors, visits</li>
          <li>Missed visits &amp; emergencies</li>
          <li>Facility performance at a glance</li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section>
  <div class="container">
    <h2 class="center">Why Mother Nest</h2>
    <div class="grid3" style="margin-top:28px">
      <div class="card"><div class="icon">&#128197;</div><h3>Easy booking</h3><p class="mute">Three simple fields and one button. No long forms.</p></div>
      <div class="card"><div class="icon">&#128276;</div><h3>Reminders</h3><p class="mute">SMS reminders help mothers keep their visits (when enabled).</p></div>
      <div class="card"><div class="icon">&#128221;</div><h3>Notes &amp; alerts</h3><p class="mute">Mothers can message doctors and raise emergency alerts instantly.</p></div>
      <div class="card"><div class="icon">&#128274;</div><h3>Secure</h3><p class="mute">Role-based login. Each user sees only what they need.</p></div>
      <div class="card"><div class="icon">&#128241;</div><h3>Works on any phone</h3><p class="mute">Open it in your browser. Nothing to install.</p></div>
      <div class="card"><div class="icon">&#127909;</div><h3>Preparation videos</h3><p class="mute">Labour, breastfeeding, nutrition and hospital bag guides.</p></div>
    </div>
  </div>
</section>

<section class="alt">
  <div class="container">
    <div class="notice"><b>Please note:</b> Mother Nest only organises appointments and communication. It does not give medical advice, diagnose or treat anyone, and it does not replace your nurse, midwife or doctor. In an emergency go to the nearest health facility or call your clinic.</div>
  </div>
</section>

<section>
  <div class="container">
    <div class="cta">
      <h2>Ready to keep every visit?</h2>
      <p>Join Mother Nest in under a minute.</p>
      <a class="btn" href="register.php">Create your account</a>
      <a class="btn ghost" href="login.php">Log in</a>
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
