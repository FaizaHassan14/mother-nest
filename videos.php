<?php
// videos page - the list comes from the database, not from the page itself
require 'includes/db.php';
require 'includes/auth.php';
$page_title = 'Preparation videos';
$active = 'videos';

// read the active videos, in the order set in the database
$stmt = $conn->prepare('SELECT title, description, youtube_id, category, duration_min FROM educational_videos WHERE is_active = 1 ORDER BY sort_order, id');
$stmt->execute();
$videos = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

require 'includes/header.php';
?>

<div class="page-title">
  <div class="container">
    <h1>Preparation videos</h1>
    <p class="lead" style="margin:.4em 0 0">Short, calm guides to help you get ready for labour and your baby</p>
  </div>
</div>

<section>
  <div class="container">
    <p class="mute" style="margin-bottom:28px;max-width:640px">
      These videos are general educational resources. They do not replace advice from your midwife or doctor.
      Always follow the guidance of your health facility.
    </p>
    <div class="grid2">
      <?php if (!$videos): ?>
        <p class="mute">No videos yet.</p>
      <?php else: ?>
        <?php foreach ($videos as $v): ?>
          <div class="video-card">
            <div class="thumb" style="position:relative;padding-bottom:56.25%;height:0">
              <iframe width="100%" height="100%" src="https://www.youtube.com/embed/<?php echo e($v['youtube_id']); ?>"
                title="<?php echo e($v['title']); ?>" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                allowfullscreen style="position:absolute;inset:0;border:none;border-radius:16px 16px 0 0"></iframe>
            </div>
            <div class="body">
              <div class="cat"><?php echo e($v['category']); ?> &middot; approx. <?php echo (int)$v['duration_min']; ?> min</div>
              <h3><?php echo e($v['title']); ?></h3>
              <p class="mute" style="font-size:.9rem;margin-top:4px"><?php echo e($v['description']); ?></p>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
    <p class="mute" style="margin-top:20px;font-size:.85rem">Videos are hosted on YouTube by NHS trusts and a doctor educator. Durations are approximate — see YouTube for the exact length.</p>
  </div>
</section>

<section class="alt">
  <div class="container">
    <div class="notice">
      <b>Tip:</b> Watch one video at a time when you are relaxed. You can come back any time.
      If something worries you after watching, talk to your doctor or midwife at your next visit or use the “Message your doctor” feature after you log in.
    </div>
  </div>
</section>

<?php require 'includes/footer.php'; ?>
