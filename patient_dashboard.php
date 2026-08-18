<?php
/**
 * Patient Dashboard & Portal (With Strict Date & Time Validation v2.8)
 */
require_once __DIR__ . '/config/db.php';
require_role('patient');

$pdo = Database::getConnection();
$user_id = $_SESSION['user_id'];
$user_name = $_SESSION['name'];

// Fetch available doctors for appointment booking
$doctorsList = [];
if ($pdo) {
    $doctorsList = $pdo->query("SELECT id, doctor_name, department, room_number, consultation_fee FROM doctors WHERE status != 'off_duty'")->fetchAll();
} else {
    $doctorsList = $_SESSION['demo_db']['doctors'];
}

$today_date = date('Y-m-d');
$default_future_time = date('H:i', strtotime('+10 minutes'));
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediQueue & Care - Patient Portal</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  
  <!-- Cache Busting Stylesheet & Script -->
  <link rel="stylesheet" href="assets/css/style.css?v=9.2">
</head>
<body>

  <!-- Animated Background Medical Symbols (Red Cross, Tablets, Injections) -->
  <div class="bg-medical-symbols">
    <i class="bi bi-plus-lg medical-symbol red-cross" style="top: 15%; left: 5%; animation-delay: 0s;"></i>
    <i class="bi bi-capsule medical-symbol tablet" style="top: 25%; left: 85%; animation-delay: 4s;"></i>
    <i class="bi bi-node-plus-fill medical-symbol injection" style="top: 70%; left: 10%; animation-delay: 8s;"></i>
    <i class="bi bi-plus-lg medical-symbol red-cross" style="top: 80%; left: 90%; animation-delay: 12s;"></i>
    <i class="bi bi-capsule-pill medical-symbol tablet" style="top: 10%; left: 55%; animation-delay: 16s;"></i>
  </div>

  <!-- Top Glass Navbar -->
  <nav class="navbar navbar-expand-lg navbar-glass sticky-top py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="patient_dashboard.php">
        <span class="red-cross-badge fs-5 me-1"><i class="bi bi-heart-pulse-fill"></i></span>
        <span class="brand-gradient fs-4">MediQueue & Care</span>
        <span class="badge bg-soft-info ms-1 d-none d-sm-inline-block" style="font-size: 0.75rem;">Patient Portal</span>
      </a>

      <div class="d-flex align-items-center gap-2 flex-wrap">
        <!-- DEDICATED MY HISTORY BUTTON IN NAVBAR -->
        <button class="btn btn-outline-primary btn-sm fw-bold shadow-sm" data-bs-toggle="modal" data-bs-target="#patientHistoryModal" onclick="fetchPatientVisitHistory()">
          <i class="bi bi-journal-medical me-1"></i> My History
        </button>

        <span class="d-none d-md-inline patient-welcome-text fw-bold ms-2 me-1">Welcome, <strong><?php echo htmlspecialchars($user_name); ?></strong></span>
        <button class="theme-toggle-btn" id="theme-toggle" title="Toggle Dark/Light Mode">
          <i class="bi bi-moon-stars-fill" id="theme-icon"></i>
        </button>
        <a href="api/auth.php?action=logout" class="btn btn-outline-danger btn-sm">
          <i class="bi bi-box-arrow-right me-1"></i> Logout
        </a>
      </div>
    </div>
  </nav>

  <div class="container py-4">

    <!-- Active Token Banner & Queue Status -->
    <div class="row mb-4">
      <div class="col-12">

        <!-- Active Queue Token Card (Displaying Patients Ahead & Waiting Time) -->
        <div id="patient-active-queue-card" class="d-none">
          <div class="token-card mb-4">
            <div class="row align-items-center">
              <div class="col-md-7 mb-3 mb-md-0">
                <div class="d-flex align-items-center gap-2 mb-2 flex-wrap">
                  <span class="badge px-3 py-2 fs-6 fw-bold" style="background-color: rgba(255, 255, 255, 0.28) !important; color: #ffffff !important; border: 1px solid rgba(255, 255, 255, 0.5) !important;">
                    <i class="bi bi-ticket-perforated me-1"></i> Digital Queue Token Pass
                  </span>
                  <span id="token-status-badge" class="badge bg-cyan text-white px-3 py-2 fs-6 fw-bold" style="background-color: #06b6d4 !important;">CHECKED IN</span>
                  <div class="pulse-badge active text-white bg-transparent border-light ms-auto d-none d-md-flex">
                    <span class="pulse-dot"></span> Live OPD Queue
                  </div>
                </div>

                <small class="text-white-50 text-uppercase tracking-wider fw-bold">YOUR DIGITAL TOKEN NUMBER</small>
                <div class="token-number my-1" id="token-number-display">TK-000</div>
                
                <p class="mb-1 fs-5"><i class="bi bi-person-circle me-1"></i> Patient: <strong id="token-patient-name-display"><?php echo htmlspecialchars($user_name); ?></strong></p>
                <p class="mb-2 fs-5"><i class="bi bi-person-badge me-1"></i> Doctor: <strong id="doctor-assigned-display">Doctor Name</strong></p>
                <small class="text-white-50 d-block"><i class="bi bi-geo-alt-fill"></i> Location: <span id="room-number-display" class="text-white fw-bold">Room 101</span></small>

                <div class="mt-3 d-flex gap-2 flex-wrap">
                  <button id="btn-checkin-now" class="btn-token-checkin me-1">
                    <i class="bi bi-qr-code-scan me-1"></i> Simulate QR Check-In Now
                  </button>
                  <button class="btn btn-outline-light btn-sm fw-semibold" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i> Print Token Pass
                  </button>
                  <button id="btn-cancel-token" class="btn btn-outline-danger btn-sm text-white fw-semibold">
                    <i class="bi bi-x-circle me-1"></i> Cancel Token
                  </button>
                </div>
              </div>

              <!-- Patients Ahead & Waiting Time Display + Mobile Scannable QR -->
              <div class="col-md-5 text-md-end border-start border-white border-opacity-25 ps-md-4">
                <div class="bg-white bg-opacity-10 rounded-3 p-3 text-center mb-3">
                  <div class="row">
                    <div class="col-6 border-end border-white border-opacity-25">
                      <small class="text-white-50 d-block text-uppercase fw-bold"><i class="bi bi-people-fill me-1"></i> PATIENTS AHEAD</small>
                      <span class="fs-1 fw-extrabold text-white" id="patients-ahead-display">0</span>
                    </div>
                    <div class="col-6">
                      <small class="text-white-50 d-block text-uppercase fw-bold"><i class="bi bi-clock-history me-1"></i> EST. WAIT TIME</small>
                      <span class="fs-1 fw-extrabold text-warning" id="est-wait-display">0 mins</span>
                    </div>
                  </div>
                </div>

                <div class="text-center text-md-end">
                  <small class="text-white-50 d-block mb-1 fs-7"><i class="bi bi-phone me-1"></i> Scan QR with Mobile Camera:</small>
                  <div id="token-qr-code" class="p-2 bg-white rounded shadow-sm d-inline-block"></div>
                  <div class="mt-2">
                    <small class="text-white-50 d-block mb-1 fs-7"><i class="bi bi-link-45deg me-1"></i> Scannable Token URL:</small>
                    <a id="token-qr-link" href="#" target="_blank" class="badge bg-white text-dark font-monospace text-wrap text-break p-2 shadow-sm border text-decoration-none">Loading URL...</a>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- No Active Queue Alert -->
        <div id="no-active-queue-msg" class="glass-card p-4 text-center mb-4">
          <div class="stat-icon redcross mx-auto mb-3">
            <i class="bi bi-plus-lg"></i>
          </div>
          <h4 class="fw-bold">No Active Queue Token Today</h4>
          <p class="text-muted">Reserve a digital queue token to see your live position & estimated wait time.</p>
          <div class="d-flex justify-content-center gap-2 flex-wrap">
            <button class="btn btn-primary-custom" data-bs-toggle="modal" data-bs-target="#bookAppointmentModal">
              <i class="bi bi-plus-lg me-1"></i> Book New Appointment
            </button>
            <button class="btn btn-outline-secondary glass-card" data-bs-toggle="modal" data-bs-target="#patientHistoryModal" onclick="fetchPatientVisitHistory()">
              <i class="bi bi-clock-history me-1"></i> View My History
            </button>
          </div>
        </div>

      </div>
    </div>

    <!-- Main Grid: Medicine Reminder Manager & Quick Actions -->
    <div class="row g-4 mb-4">
      
      <!-- Medicine Reminders Section -->
      <div class="col-lg-7">
        <div class="glass-card p-4 h-100">
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
              <h4 class="fw-bold mb-1"><i class="bi bi-capsule text-primary me-2"></i> Medicine Reminders</h4>
              <p class="text-muted small mb-0">Automated alarm clock & dose tracker (Auto-added by Doctor)</p>
            </div>
            <button class="btn btn-sm btn-primary-custom" data-bs-toggle="modal" data-bs-target="#addReminderModal">
              <i class="bi bi-plus-circle me-1"></i> Add Reminder
            </button>
          </div>

          <!-- Adherence Progress Meter -->
          <div class="bg-soft-primary p-3 rounded-3 mb-3 border">
            <div class="d-flex align-items-center justify-content-between mb-1">
              <small class="fw-bold text-primary"><i class="bi bi-activity"></i> Today's Dose Adherence</small>
              <small class="fw-bold text-success" id="adherence-percent-text">100% Completed</small>
            </div>
            <div class="progress" style="height: 8px;">
              <div class="progress-bar bg-success progress-bar-striped progress-bar-animated" role="progressbar" style="width: 100%" id="adherence-progress-bar"></div>
            </div>
          </div>

          <div id="medicine-reminders-list">
            <div class="text-center py-4 text-muted">
              <div class="spinner-border text-primary spinner-border-sm" role="status"></div> Loading reminders...
            </div>
          </div>
        </div>
      </div>

      <!-- Quick Action Cards & Live OPD Summary -->
      <div class="col-lg-5">
        <div class="glass-card p-4 mb-4">
          <h5 class="fw-bold mb-3"><i class="bi bi-lightning-charge text-warning me-2"></i> Quick Actions</h5>
          <div class="d-grid gap-2">
            <button class="btn btn-outline-primary text-start p-3 rounded-3" data-bs-toggle="modal" data-bs-target="#bookAppointmentModal">
              <div class="fw-bold"><i class="bi bi-calendar-check-fill me-2"></i> Book Doctor Consultation</div>
              <small class="text-muted ps-4">Select doctor & reserve digital queue token</small>
            </button>

            <button class="btn btn-outline-success text-start p-3 rounded-3" data-bs-toggle="modal" data-bs-target="#patientHistoryModal" onclick="fetchPatientVisitHistory()">
              <div class="fw-bold"><i class="bi bi-clock-history me-2"></i> My History & Past Consultations</div>
              <small class="text-muted ps-4">View your completed doctor visits & prescriptions</small>
            </button>

            <button class="btn btn-outline-danger text-start p-3 rounded-3" onclick="playLoudMedicineAlarm(); showToast('Testing loud medicine alarm chime!', 'danger');">
              <div class="fw-bold"><i class="bi bi-alarm-fill me-2 text-danger"></i> Test Loud Medicine Alarm Sound</div>
              <small class="text-muted ps-4">Simulate reminder clock alarm chime</small>
            </button>
          </div>
        </div>

        <div class="glass-card p-4">
          <h5 class="fw-bold mb-3"><i class="bi bi-building text-info me-2"></i> OPD Clinic Department Queues</h5>
          <div id="doctors-queue-summary" class="row g-2">
            <!-- Loaded via JS -->
          </div>
        </div>
      </div>

    </div>

  </div>

  <!-- DEDICATED SEPARATE "MY HISTORY" MODAL -->
  <div class="modal fade" id="patientHistoryModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content glass-card border-0">
        <div class="modal-header border-bottom-0">
          <h5 class="modal-title fw-bold">
            <i class="bi bi-journal-medical text-success me-2"></i> My History - Medical Consultations & Doctor Visits
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body" style="max-height: 70vh; overflow-y: auto;">
          <p class="text-muted small mb-3">Complete consultation log recorded every time you visit the doctor</p>

          <div id="patient-visit-history-container">
            <div class="text-center py-4 text-muted">
              <div class="spinner-border spinner-border-sm text-primary"></div> Loading your consultation history...
            </div>
          </div>
        </div>
        <div class="modal-footer border-top-0">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
          <button type="button" class="btn btn-primary-custom" onclick="fetchPatientVisitHistory()">
            <i class="bi bi-arrow-clockwise me-1"></i> Refresh History
          </button>
        </div>
      </div>
    </div>
  </div>

  <!-- MEDICINE ALARM POPUP MODAL -->
  <div class="modal fade" id="medicineAlarmModal" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content glass-card border-danger border-2 text-center p-4">
        <div class="modal-body">
          <div class="stat-icon warning mx-auto mb-3" style="width: 70px; height: 70px; font-size: 2.2rem;">
            <i class="bi bi-bell-fill text-danger animate-bounce"></i>
          </div>

          <span class="badge bg-danger text-white px-3 py-1 fs-6 rounded-pill mb-2">⏰ MEDICINE REMINDER ALARM</span>
          <h3 class="fw-extrabold mb-1" id="alarm-med-name">Medicine Name</h3>
          <p class="fs-5 text-muted mb-2">Dosage: <strong class="text-dark" id="alarm-med-dosage">1 Tablet</strong></p>

          <div class="d-flex justify-content-center gap-2 mb-4">
            <span class="badge bg-primary fs-6" id="alarm-med-timing">AFTER MEAL</span>
            <span class="badge bg-secondary fs-6" id="alarm-med-time">08:00 AM</span>
          </div>

          <input type="hidden" id="alarm-reminder-id">

          <div class="d-grid gap-2">
            <button type="button" class="btn btn-success-custom btn-lg py-3 fw-bold shadow" onclick="markMedicineLog(document.getElementById('alarm-reminder-id').value, 'taken'); closeBootstrapModal('medicineAlarmModal');">
              <i class="bi bi-check-circle-fill me-2"></i> I Took My Medicine Now
            </button>

            <button type="button" class="btn btn-outline-warning text-dark py-2 fw-semibold" onclick="stopMedicineAlarmSound(); closeBootstrapModal('medicineAlarmModal'); showToast('Snoozed reminder for 15 mins', 'warning');">
              <i class="bi bi-alarm me-1"></i> Snooze (15 Mins)
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- BOOK APPOINTMENT MODAL (WITH STRICT MIN DATE & FUTURE TIME VALIDATION) -->
  <div class="modal fade" id="bookAppointmentModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content glass-card border-0">
        <div class="modal-header border-bottom-0">
          <h5 class="modal-title fw-bold" style="color: #0f172a !important;"><i class="bi bi-calendar-plus text-primary me-2"></i> Book Doctor Appointment</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="book-appointment-form">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-semibold" style="color: #0f172a !important;">Select Specialist Doctor</label>
              <select name="doctor_id" id="book-doctor-select" class="form-select" required>
                <option value="">-- Choose Doctor --</option>
                <?php $first = true; foreach ($doctorsList as $doc): ?>
                  <option value="<?php echo $doc['id']; ?>" <?php if ($first) { echo 'selected'; $first = false; } ?>>
                    <?php echo htmlspecialchars($doc['doctor_name'] . ' (' . $doc['department'] . ') - ' . $doc['room_number']); ?>
                  </option>
                <?php endforeach; ?>
              </select>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold" style="color: #0f172a !important;">Appointment Date</label>
                <!-- min attribute strictly prevents selecting past dates in browser datepicker calendar -->
                <input type="date" id="book-appt-date" name="appointment_date" class="form-control" value="<?php echo $today_date; ?>" min="<?php echo $today_date; ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold" style="color: #0f172a !important;">Preferred Time Slot</label>
                <!-- defaults to smart future time (+10 mins from current time) -->
                <input type="time" id="book-appt-time" name="appointment_time" class="form-control" value="<?php echo $default_future_time; ?>" required>
              </div>
            </div>

            <div class="mb-3">
              <label class="form-label fw-semibold" style="color: #0f172a !important;">Symptoms / Health Concern</label>
              <textarea name="symptoms" class="form-control" rows="3" placeholder="Describe symptoms (e.g., fever, cough, joint pain)..."></textarea>
            </div>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" id="btn-submit-booking" class="btn btn-primary-custom">
              <i class="bi bi-ticket-perforated me-1"></i> Reserve Token & Book
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- ADD MEDICINE REMINDER MODAL -->
  <div class="modal fade" id="addReminderModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content glass-card border-0">
        <div class="modal-header border-bottom-0">
          <h5 class="modal-title fw-bold" style="color: #0f172a !important;"><i class="bi bi-capsule text-primary me-2"></i> Add Medicine Reminder</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form id="add-reminder-form">
          <div class="modal-body">
            <div class="mb-3">
              <label class="form-label fw-semibold" style="color: #0f172a !important;">Medicine / Drug Name</label>
              <input type="text" name="medicine_name" class="form-control" placeholder="e.g. Paracetamol 650mg" required>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold" style="color: #0f172a !important;">Dosage</label>
                <input type="text" name="dosage" class="form-control" placeholder="e.g. 1 Tablet" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold" style="color: #0f172a !important;">Frequency</label>
                <select name="frequency" class="form-select">
                  <option value="Daily">Daily</option>
                  <option value="Twice Daily">Twice Daily</option>
                  <option value="Weekly">Weekly</option>
                  <option value="As Needed">As Needed</option>
                </select>
              </div>
            </div>

            <div class="row">
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold" style="color: #0f172a !important;">Reminder Time</label>
                <input type="time" name="reminder_time" class="form-control" value="<?php echo date('H:i'); ?>" required>
              </div>
              <div class="col-md-6 mb-3">
                <label class="form-label fw-semibold" style="color: #0f172a !important;">Meal Instruction</label>
                <select name="meal_timing" class="form-select">
                  <option value="after_meal">After Meal</option>
                  <option value="before_meal">Before Meal</option>
                  <option value="with_meal">With Meal</option>
                </select>
              </div>
            </div>
          </div>
          <div class="modal-footer border-top-0">
            <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-success-custom">
              <i class="bi bi-bell-fill me-1"></i> Save Reminder
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/app.js?v=9.2"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      fetchPatientVisitHistory();
    });

    function fetchPatientVisitHistory() {
      fetch('api/patient_history.php?action=list')
        .then(res => res.json())
        .then(data => {
          if (!data.success) return;
          const container = document.getElementById('patient-visit-history-container');
          if (!container) return;

          const visits = data.visits || [];
          if (visits.length === 0) {
            container.innerHTML = `
              <div class="text-center py-4 text-muted">
                <i class="bi bi-journal-check fs-2 d-block mb-2 text-success"></i>
                No past completed doctor visits recorded yet.
              </div>
            `;
            return;
          }

          container.innerHTML = visits.map(v => `
            <div class="glass-card p-3 mb-3 border-start border-4 border-success">
              <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-2">
                <div>
                  <span class="badge bg-success me-2"><i class="bi bi-check-circle-fill me-1"></i> Completed Visit</span>
                  <strong class="fs-6" style="color: #0f172a !important;">${escapeHtml(v.doctor_name)} (${escapeHtml(v.department)})</strong>
                </div>
                <small class="text-muted fw-bold"><i class="bi bi-calendar-event me-1"></i> ${escapeHtml(v.appointment_date)} &bull; Token: ${escapeHtml(v.token_code)}</small>
              </div>

              <div class="row g-2 text-sm mt-1">
                <div class="col-md-6">
                  <small class="text-muted d-block">Location:</small>
                  <strong style="color: #0f172a !important;">${escapeHtml(v.room_number || 'OPD Clinic')}</strong>
                </div>
                <div class="col-md-6">
                  <small class="text-muted d-block">Symptoms / Reason:</small>
                  <span style="color: #0f172a !important;">${escapeHtml(v.symptoms || 'General OPD Checkup')}</span>
                </div>
              </div>

              ${v.prescription_notes ? `
                <div class="mt-3 p-3 bg-soft-info rounded-3 border">
                  <small class="fw-bold text-primary d-block mb-1"><i class="bi bi-capsule me-1"></i> Doctor's Prescription & Clinical Advice:</small>
                  <p class="mb-0 text-dark small" style="white-space: pre-line;">${escapeHtml(v.prescription_notes)}</p>
                </div>
              ` : ''}
            </div>
          `).join('');
        });
    }

    function closeBootstrapModal(modalId) {
      const modalEl = document.getElementById(modalId);
      if (!modalEl) return;
      try {
        const instance = bootstrap.Modal.getInstance(modalEl) || bootstrap.Modal.getOrCreateInstance(modalEl);
        if (instance) instance.hide();
      } catch (e) {
        console.log('Modal hide fallback:', e);
      }
      modalEl.classList.remove('show');
      modalEl.style.display = 'none';
      document.body.classList.remove('modal-open');
      const backdrops = document.querySelectorAll('.modal-backdrop');
      backdrops.forEach(b => b.remove());
    }

    // STRICT CLIENT-SIDE DATE & TIME VALIDATION HANDLER
    document.getElementById('book-appointment-form').onsubmit = function(e) {
      e.preventDefault();

      const dateInput = document.getElementById('book-appt-date').value;
      const timeInput = document.getElementById('book-appt-time').value;

      const now = new Date();
      const year = now.getFullYear();
      const month = String(now.getMonth() + 1).padStart(2, '0');
      const day = String(now.getDate()).padStart(2, '0');
      const todayStr = `${year}-${month}-${day}`;

      const currentMinutes = now.getHours() * 60 + now.getMinutes();
      const timeParts = timeInput.split(':');
      const selectedMinutes = parseInt(timeParts[0]) * 60 + parseInt(timeParts[1]);

      // 1. Check if selected date is in the past
      if (dateInput < todayStr) {
        showToast('⚠️ Cannot book appointments for past dates! Please select today or a future date.', 'danger');
        return;
      }

      // 2. Allow selected time if it's within current minute or future (allow 5-min buffer)
      if (dateInput === todayStr && selectedMinutes < (currentMinutes - 5)) {
        showToast(`⚠️ Selected time slot (${formatTime(timeInput)}) has already passed today! Current time is ${formatTime(String(now.getHours()).padStart(2,'0')+':'+String(now.getMinutes()).padStart(2,'0'))}. Please choose a future time slot.`, 'danger');
        return;
      }

      const btn = document.getElementById('btn-submit-booking');
      if (btn) btn.disabled = true;

      const formData = new FormData(this);
      fetch('api/appointments.php?action=book', {
        method: 'POST',
        body: formData
      })
      .then(async res => {
        const data = await res.json();
        if (btn) btn.disabled = false;
        if (data.success) {
          playChimeSound();
          showToast(data.message, 'success');
          closeBootstrapModal('bookAppointmentModal');
          fetchPatientQueueStatus();
        } else {
          showToast(data.message || 'Booking failed. Please try a future time slot.', 'danger');
        }
      })
      .catch(err => {
        if (btn) btn.disabled = false;
        showToast('Failed to process booking. Please select a valid future date & time.', 'danger');
      });
    };

    document.getElementById('add-reminder-form').onsubmit = function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      fetch('api/reminders.php?action=create', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast(data.message, 'success');
          closeBootstrapModal('addReminderModal');
          fetchMedicineReminders();
        } else {
          showToast(data.message, 'danger');
        }
      });
    };
  </script>
</body>
</html>
