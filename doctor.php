<?php
// doctor dashboard - notes and alerts from mothers, missed visits, write a note after a visit
require 'includes/db.php';
require 'includes/auth.php';
$user = require_role('doctor');
$page_title = 'Doctor dashboard';
$active = '';
$msg = '';

// first, mark old scheduled visits as missed (past date + still scheduled = missed)
$stmt = $conn->prepare("UPDATE appointments SET status = 'missed' WHERE status = 'scheduled' AND visit_date < CURDATE() AND facility_id = ?");
$stmt->bind_param('i', $user['facility_id']);
$stmt->execute();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // mark a mother note as read
    if ($action === 'read') {
        $note_id = (int)($_POST['note_id'] ?? 0);
        $stmt = $conn->prepare('UPDATE mother_notes SET is_read = 1, read_at = NOW() WHERE id = ?');
        $stmt->bind_param('i', $note_id);
        $stmt->execute();
        $stmt->close();
        $msg = 'Marked as read.';
    }

    // write a note after a visit - this marks the visit attended
    if ($action === 'doctor_note') {
        $appt_id = (int)($_POST['appointment_id'] ?? 0);
        $note = trim($_POST['note'] ?? '');
        $next = trim($_POST['next_visit_advice'] ?? '');
        if ($appt_id <= 0 || $note === '') {
            $msg = 'Please select an appointment and write a note.';
        } else {
            // check the visit is at this doctor's facility
            $stmt = $conn->prepare('SELECT id FROM appointments WHERE id = ? AND facility_id = ?');
            $stmt->bind_param('ii', $appt_id, $user['facility_id']);
            $stmt->execute();
            $stmt->store_result();
            $ok = $stmt->num_rows > 0;
            $stmt->close();
            if (!$ok) {
                $msg = 'That visit is not at your facility.';
            } else {
                $stmt = $conn->prepare('INSERT INTO doctor_notes (appointment_id, doctor_id, note, next_visit_advice) VALUES (?, ?, ?, ?)');
                $stmt->bind_param('iiss', $appt_id, $user['id'], $note, $next);
                $stmt->execute();
                $stmt->close();
                // a doctor note means the visit happened
                $stmt = $conn->prepare("UPDATE appointments SET status = 'attended' WHERE id = ?");
                $stmt->bind_param('i', $appt_id);
                $stmt->execute();
                $stmt->close();
                $msg = 'Note saved and visit marked as attended.';
            }
        }
    }
}

// counts for the top cards
$stmt = $conn->prepare("SELECT COUNT(*) FROM appointments WHERE facility_id = ? AND status = 'missed'");
$stmt->bind_param('i', $user['facility_id']);
$stmt->execute();
$count_missed = $stmt->get_result()->fetch_row()[0];
$stmt->close();
$stmt = $conn->prepare('SELECT COUNT(*) FROM mother_notes WHERE is_read = 0 AND (doctor_id = ? OR doctor_id IS NULL)');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$count_notes = $stmt->get_result()->fetch_row()[0];
$stmt->close();
$stmt = $conn->prepare('SELECT COUNT(*) FROM mother_notes WHERE is_emergency = 1 AND is_read = 0 AND (doctor_id = ? OR doctor_id IS NULL)');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$count_emerg = $stmt->get_result()->fetch_row()[0];
$stmt->close();

// missed visits at this facility, most overdue first
$stmt = $conn->prepare("SELECT a.id, a.visit_date, a.visit_type, u.full_name, u.phone, DATEDIFF(CURDATE(), a.visit_date) AS days_overdue FROM appointments a JOIN users u ON u.id = a.mother_id WHERE a.facility_id = ? AND a.status = 'missed' ORDER BY a.visit_date ASC");
$stmt->bind_param('i', $user['facility_id']);
$stmt->execute();
$missed = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// unread notes from mothers, emergencies first
$stmt = $conn->prepare('SELECT n.id, n.message, n.is_emergency, n.created_at, u.full_name, u.phone FROM mother_notes n JOIN users u ON u.id = n.mother_id WHERE n.is_read = 0 AND (n.doctor_id = ? OR n.doctor_id IS NULL) ORDER BY n.is_emergency DESC, n.created_at DESC');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$notes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// visits to pick from when writing a note
$stmt = $conn->prepare("SELECT a.id, a.visit_date, a.visit_type, a.status, u.full_name FROM appointments a JOIN users u ON u.id = a.mother_id WHERE a.facility_id = ? AND a.status IN ('scheduled', 'attended', 'missed') ORDER BY a.visit_date DESC");
$stmt->bind_param('i', $user['facility_id']);
$stmt->execute();
$candidates = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

// facility name for the title
$stmt = $conn->prepare('SELECT name FROM facilities WHERE id = ?');
$stmt->bind_param('i', $user['facility_id']);
$stmt->execute();
$fac = $stmt->get_result()->fetch_assoc();
$stmt->close();

require 'includes/header.php';
?>

<div class="page-title">
  <div class="container">
    <h1>Doctor dashboard</h1>
    <p class="lead" style="margin:.4em 0 0"><?php echo e($fac['name'] ?? 'Your facility'); ?> &middot; <?php echo e($user['full_name']); ?></p>
  </div>
</div>

<div class="portal">
  <div class="container">
    <?php if ($msg): ?><div class="msg show ok"><?php echo e($msg); ?></div><?php endif; ?>

    <div class="grid3" style="margin-bottom:24px">
      <div class="card"><div class="mute">Missed visits</div><div class="bigstat"><?php echo (int)$count_missed; ?></div></div>
      <div class="card"><div class="mute">Unread messages</div><div class="bigstat"><?php echo (int)$count_notes; ?></div></div>
      <div class="card"><div class="mute">Emergency alerts</div><div class="bigstat" style="color:var(--danger)"><?php echo (int)$count_emerg; ?></div></div>
    </div>

    <div class="card" style="margin-bottom:24px">
      <h2>Messages &amp; emergency alerts from mothers</h2>
      <?php if (!$notes): ?>
        <p class="mute">No new messages.</p>
      <?php else: ?>
        <?php foreach ($notes as $n): ?>
          <div class="note-item" style="flex-direction:column;align-items:stretch;background:<?php echo $n['is_emergency'] ? '#fdecea' : 'transparent'; ?>;padding:12px;border-radius:12px;margin-bottom:8px">
            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
              <div>
                <b><?php echo e($n['full_name']); ?></b>
                <?php if ($n['is_emergency']): ?><span class="badge-emergency">Emergency</span><?php endif; ?>
              </div>
              <span class="mute"><?php echo e($n['created_at']); ?></span>
            </div>
            <p style="margin-bottom:8px"><?php echo e($n['message']); ?></p>
            <div style="display:flex;gap:8px;align-items:center">
              <span class="mute">&#128222; <?php echo e($n['phone']); ?></span>
              <form method="post" action="doctor.php">
                <input type="hidden" name="action" value="read">
                <input type="hidden" name="note_id" value="<?php echo (int)$n['id']; ?>">
                <button class="btn sm" type="submit">Mark as read</button>
              </form>
            </div>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="card" style="margin-bottom:24px">
      <h2>Missed visits</h2>
      <?php if (!$missed): ?>
        <p class="mute">No missed visits right now. Great work!</p>
      <?php else: ?>
        <?php foreach ($missed as $a): ?>
          <div class="appt-item">
            <div>
              <b><?php echo e($a['full_name']); ?></b>
              <div class="mute"><?php echo e($a['visit_type']); ?> &middot; <?php echo e(show_date($a['visit_date'])); ?> &middot; <?php echo (int)$a['days_overdue']; ?> day(s) overdue</div>
              <div class="mute">&#128222; <?php echo e($a['phone']); ?></div>
            </div>
            <span class="tag Missed">Missed</span>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>

    <div class="card">
      <h2>Write note after a visit</h2>
      <p class="mute" style="margin-bottom:12px">Select a scheduled or recent appointment and add your clinical note. <span class="req">*</span> A note is required after every visit — saving it marks the visit as attended.</p>
      <form method="post" action="doctor.php">
        <input type="hidden" name="action" value="doctor_note">
        <label for="dnAppt">Appointment <span class="req">*</span></label>
        <select id="dnAppt" name="appointment_id" required>
          <?php if (!$candidates): ?>
            <option value="">No appointments</option>
          <?php else: ?>
            <?php foreach ($candidates as $c): ?>
              <option value="<?php echo (int)$c['id']; ?>"><?php echo e($c['full_name']); ?> – <?php echo e($c['visit_type']); ?> – <?php echo e($c['visit_date']); ?> (<?php echo e($c['status']); ?>)</option>
            <?php endforeach; ?>
          <?php endif; ?>
        </select>
        <label for="dnText">Doctor note <span class="req">*</span></label>
        <textarea id="dnText" name="note" rows="4" required placeholder="Findings, advice, observations…"></textarea>
        <label for="dnNext">Next visit advice (optional)</label>
        <input id="dnNext" name="next_visit_advice" placeholder="e.g. Return in 2 weeks for ANC 4">
        <button class="btn block" type="submit" style="margin-top:16px">Save note &amp; mark attended</button>
      </form>
    </div>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
