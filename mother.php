<?php
// mother dashboard - book visits, write notes, raise an emergency alert
require 'includes/db.php';
require 'includes/auth.php';
$user = require_role('mother');
$page_title = 'My dashboard';
$active = '';
$msg = '';
$msg_type = 'ok';

// --- what she sent ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    // book a visit
    if ($action === 'book') {
        $date = trim($_POST['visit_date'] ?? '');
        $facility_id = (int)($_POST['facility_id'] ?? 0);
        $time = trim($_POST['visit_time'] ?? '09:00');
        $visit_type = trim($_POST['visit_type'] ?? 'ANC');
        if ($date === '' || $facility_id <= 0) {
            $msg = 'Please choose a date and facility.';
            $msg_type = 'err';
        } elseif ($date < date('Y-m-d')) {
            $msg = 'Please pick today or a future date.';
            $msg_type = 'err';
        } else {
            // save the booking
            $stmt = $conn->prepare('INSERT INTO appointments (mother_id, facility_id, visit_date, visit_time, visit_type, status) VALUES (?, ?, ?, ?, ?, "scheduled")');
            $stmt->bind_param('iisss', $user['id'], $facility_id, $date, $time, $visit_type);
            $stmt->execute();
            $stmt->close();
            $msg = 'Visit booked successfully!';
        }
    }

    // cancel a visit (only her own, only if still scheduled)
    if ($action === 'cancel') {
        $appt_id = (int)($_POST['appointment_id'] ?? 0);
        $stmt = $conn->prepare("UPDATE appointments SET status = 'cancelled' WHERE id = ? AND mother_id = ? AND status = 'scheduled'");
        $stmt->bind_param('ii', $appt_id, $user['id']);
        $stmt->execute();
        $stmt->close();
        $msg = 'Visit cancelled.';
    }

    // write a note to the doctor, or raise an emergency alert
    if ($action === 'note') {
        $message = trim($_POST['message'] ?? '');
        $is_emergency = isset($_POST['is_emergency']) ? 1 : 0;
        if ($message === '') {
            $msg = 'Please write a message.';
            $msg_type = 'err';
        } else {
            $stmt = $conn->prepare('INSERT INTO mother_notes (mother_id, message, is_emergency) VALUES (?, ?, ?)');
            $stmt->bind_param('isi', $user['id'], $message, $is_emergency);
            $stmt->execute();
            $stmt->close();
            if ($is_emergency) {
                $msg = 'Emergency alert sent to the doctor. If you are in serious pain, also go to the nearest facility or call your clinic.';
                $msg_type = 'err';
            } else {
                $msg = 'Message sent to the doctor.';
            }
        }
    }
}

// --- her profile (due date) ---
$stmt = $conn->prepare('SELECT expected_delivery FROM mother_profiles WHERE user_id = ?');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$profile = $stmt->get_result()->fetch_assoc();
$stmt->close();
$due = $profile['expected_delivery'] ?? null;
$week = null;
if ($due) {
    // pregnancy is about 40 weeks (280 days) before the due date
    $start = strtotime($due . ' -280 days');
    $week = max(0, min(42, (int)floor((time() - $start) / (7 * 86400))));
}

// --- facilities for the booking form ---
$facilities = [];
$res = $conn->prepare('SELECT id, name, location FROM facilities ORDER BY name');
$res->execute();
$facilities = $res->get_result()->fetch_all(MYSQLI_ASSOC);
$res->close();

// --- her appointments, newest first ---
$stmt = $conn->prepare('SELECT a.id, a.visit_date, a.visit_time, a.visit_type, a.status, f.name AS facility_name FROM appointments a JOIN facilities f ON f.id = a.facility_id WHERE a.mother_id = ? ORDER BY a.visit_date DESC, a.visit_time DESC');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$appts = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$upcoming = array_filter($appts, fn($a) => $a['status'] === 'scheduled');
$history = array_filter($appts, fn($a) => $a['status'] !== 'scheduled');

// --- doctor notes after her visits ---
$stmt = $conn->prepare('SELECT d.note, d.next_visit_advice, d.created_at, a.visit_type FROM doctor_notes d JOIN appointments a ON a.id = d.appointment_id WHERE a.mother_id = ? ORDER BY d.created_at DESC');
$stmt->bind_param('i', $user['id']);
$stmt->execute();
$doc_notes = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();

$first = explode(' ', $user['full_name'])[0];
require 'includes/header.php';
?>

<div class="page-title">
  <div class="container">
    <h1>Hello, <?php echo e($first); ?></h1>
    <p class="lead" style="margin:.4em 0 0">Manage your antenatal care visits &amp; stay in touch with your doctor</p>
  </div>
</div>

<div class="portal">
  <div class="container">
    <?php if ($msg): ?><div class="msg show <?php echo $msg_type; ?>"><?php echo e($msg); ?></div><?php endif; ?>

    <div class="card" style="margin-bottom:24px">
      <h2>My pregnancy progress</h2>
      <?php if ($due): ?>
        <p><b>Due date:</b> <?php echo e(show_date($due)); ?> &nbsp;&middot;&nbsp; <b>About week <?php echo $week; ?> of 40</b></p>
        <p class="mute" style="margin-top:4px">Your doctor can update this at your visits.</p>
        <div class="progress-bar" style="margin-top:12px"><span style="width:<?php echo round($week / 40 * 100); ?>%"></span></div>
      <?php else: ?>
        <p class="mute">Add your expected date of delivery in your profile to see your progress here.</p>
        <div class="progress-bar" style="margin-top:12px"><span style="width:0%"></span></div>
      <?php endif; ?>
    </div>

    <div class="portal-grid">
      <div class="card">
        <h2>Book a visit</h2>
        <form method="post" action="mother.php">
          <input type="hidden" name="action" value="book">
          <label for="bd">Date <span class="req">*</span></label>
          <input id="bd" name="visit_date" type="date" min="<?php echo date('Y-m-d'); ?>" required>
          <label for="bf">Facility <span class="req">*</span></label>
          <select id="bf" name="facility_id" required>
            <?php foreach ($facilities as $f): ?>
              <option value="<?php echo (int)$f['id']; ?>"><?php echo e($f['name']); ?> – <?php echo e($f['location']); ?></option>
            <?php endforeach; ?>
          </select>
          <label for="bt">Time <span class="req">*</span></label>
          <input id="bt" name="visit_time" type="time" value="09:00" required>
          <label for="bv">Visit type <span class="req">*</span></label>
          <select id="bv" name="visit_type" required>
            <option>ANC 1</option>
            <option>ANC 2</option>
            <option selected>ANC 3</option>
            <option>ANC 4</option>
            <option>ANC 5+</option>
            <option>Other</option>
          </select>
          <button class="btn block" type="submit" style="margin-top:18px">Confirm booking</button>
        </form>
      </div>

      <div class="card">
        <h2>Upcoming visits</h2>
        <?php if (!$upcoming): ?>
          <p class="mute">No upcoming visits yet. Book one on the left.</p>
        <?php else: ?>
          <?php foreach ($upcoming as $a): ?>
            <div class="appt-item">
              <div>
                <b><?php echo e($a['visit_type']); ?></b>
                <div class="mute"><?php echo e(show_date($a['visit_date'])); ?> · <?php echo e(substr($a['visit_time'], 0, 5)); ?> · <?php echo e($a['facility_name']); ?></div>
              </div>
              <div style="display:flex;gap:8px;align-items:center">
                <span class="tag Scheduled">Scheduled</span>
                <form method="post" action="mother.php" onsubmit="return confirm('Cancel this visit?');">
                  <input type="hidden" name="action" value="cancel">
                  <input type="hidden" name="appointment_id" value="<?php echo (int)$a['id']; ?>">
                  <button class="btn sm ghost" type="submit">Cancel</button>
                </form>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="portal-grid" style="margin-top:24px">
      <div class="card">
        <h2>Message your doctor</h2>
        <p class="mute" style="margin-bottom:12px">Write a note or raise an emergency alert if you are in pain or worried.</p>
        <form method="post" action="mother.php">
          <input type="hidden" name="action" value="note">
          <label for="nm">Your message <span class="req">*</span></label>
          <textarea id="nm" name="message" rows="4" maxlength="800" placeholder="How are you feeling? Any questions or concerns?" required></textarea>
          <div class="emergency-box">
            <label class="check">
              <input id="ne" name="is_emergency" type="checkbox">
              <span style="color:var(--danger);font-weight:700">&#128680; This is an emergency / I am in pain</span>
            </label>
            <p class="mute" style="font-size:.85rem;margin-top:6px">Tick this if you are in pain, bleeding, or worried something is wrong. Your doctor will see this as an emergency alert straight away. In a serious emergency, also go to the nearest health facility.</p>
          </div>
          <button class="btn block" type="submit" style="margin-top:14px">Send to doctor</button>
        </form>
      </div>

      <div class="card">
        <h2>Doctor notes after visits</h2>
        <?php if (!$doc_notes): ?>
          <p class="mute">No doctor notes yet. They will appear here after your visits.</p>
        <?php else: ?>
          <?php foreach ($doc_notes as $n): ?>
            <div class="note-item" style="flex-direction:column;align-items:stretch">
              <div style="display:flex;justify-content:space-between;margin-bottom:6px">
                <b><?php echo e($n['visit_type']); ?></b>
                <span class="mute"><?php echo e($n['created_at']); ?></span>
              </div>
              <p style="margin-bottom:6px"><?php echo e($n['note']); ?></p>
              <?php if ($n['next_visit_advice']): ?><p class="mute"><b>Next:</b> <?php echo e($n['next_visit_advice']); ?></p><?php endif; ?>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>
    </div>

    <div class="card" style="margin-top:24px">
      <h2>Visit history</h2>
      <?php if (!$history): ?>
        <p class="mute">No past visits yet.</p>
      <?php else: ?>
        <?php foreach ($history as $a): ?>
          <div class="appt-item">
            <div>
              <b><?php echo e($a['visit_type']); ?></b>
              <div class="mute"><?php echo e(show_date($a['visit_date'])); ?> · <?php echo e(substr($a['visit_time'], 0, 5)); ?> · <?php echo e($a['facility_name']); ?></div>
            </div>
            <span class="tag <?php echo ucfirst(e($a['status'])); ?>"><?php echo e($a['status']); ?></span>
          </div>
        <?php endforeach; ?>
      <?php endif; ?>
    </div>
  </div>
</div>

<?php require 'includes/footer.php'; ?>
