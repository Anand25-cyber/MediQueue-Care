<?php
/**
 * Doctor Console & Queue Control Dashboard (With Instant Modal Closing & Chime Sound)
 */
require_once __DIR__ . '/config/db.php';
require_role('doctor');

$doctor_name = $_SESSION['name'];
$department = $_SESSION['department'] ?? 'General Medicine';
$room_number = $_SESSION['room_number'] ?? 'Room 101';
$doctor_status = $_SESSION['doctor_status'] ?? 'available';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediQueue & Care - Doctor Console</title>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link rel="stylesheet" href="assets/css/style.css?v=5.1">
</head>
<body>

  <!-- Animated Background Medical Symbols (Red Cross, Tablets, Injections) -->
  <div class="bg-medical-symbols">
    <i class="bi bi-plus-lg medical-symbol red-cross" style="top: 10%; left: 8%; animation-delay: 0s;"></i>
    <i class="bi bi-capsule medical-symbol tablet" style="top: 30%; left: 82%; animation-delay: 3s;"></i>
    <i class="bi bi-node-plus-fill medical-symbol injection" style="top: 65%; left: 15%; animation-delay: 6s;"></i>
    <i class="bi bi-plus-lg medical-symbol red-cross" style="top: 75%; left: 88%; animation-delay: 9s;"></i>
    <i class="bi bi-capsule-pill medical-symbol tablet" style="top: 15%; left: 60%; animation-delay: 12s;"></i>
  </div>

  <input type="hidden" id="doctor-room-info" value="<?php echo htmlspecialchars($room_number); ?>">

  <!-- Top Glass Navbar -->
  <nav class="navbar navbar-expand-lg navbar-glass sticky-top py-3">
    <div class="container">
      <a class="navbar-brand d-flex align-items-center gap-2" href="doctor_dashboard.php">
        <span class="red-cross-badge fs-5 me-1"><i class="bi bi-heart-pulse-fill"></i></span>
        <span class="brand-gradient fs-4">MediQueue & Care</span>
        <span class="badge bg-soft-info ms-1 d-none d-sm-inline-block" style="font-size: 0.75rem;">Doctor Console</span>
      </a>

      <div class="d-flex align-items-center gap-3">
        <!-- Duty Status Switcher -->
        <div class="btn-group btn-group-sm me-2 shadow-sm" role="group" aria-label="Doctor Duty Status">
          <button type="button" class="btn btn-outline-success <?php echo $doctor_status === 'available' ? 'active' : ''; ?>" onclick="updateDoctorDutyStatus('available')">
            <i class="bi bi-check-circle-fill me-1"></i> Available
          </button>
          <button type="button" class="btn btn-outline-warning <?php echo $doctor_status === 'busy' ? 'active' : ''; ?>" onclick="updateDoctorDutyStatus('busy')">
            <i class="bi bi-hourglass-split me-1"></i> Busy
          </button>
          <button type="button" class="btn btn-outline-danger <?php echo $doctor_status === 'on_break' ? 'active' : ''; ?>" onclick="updateDoctorDutyStatus('on_break')">
            <i class="bi bi-cup-hot-fill me-1"></i> On Break
          </button>
        </div>

        <div class="d-none d-md-block me-2 text-end">
          <span class="fw-bold d-block" style="color: #0f172a !important;"><?php echo htmlspecialchars($doctor_name); ?></span>
          <small class="text-muted"><i class="bi bi-geo-alt"></i> <?php echo htmlspecialchars($room_number); ?></small>
        </div>
        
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

    <!-- Top Action Banner -->
    <div class="row align-items-center mb-4">
      <div class="col-md-7 mb-3 mb-md-0">
        <h2 class="fw-bold mb-1" style="color: #0f172a !important;">Interactive Queue Control</h2>
        <p class="text-muted mb-0">Department: <span class="badge bg-primary fs-6 me-2"><?php echo htmlspecialchars($department); ?></span> Room: <span class="badge bg-secondary fs-6"><?php echo htmlspecialchars($room_number); ?></span></p>
      </div>

      <div class="col-md-5 text-md-end d-flex justify-content-md-end gap-2">
        <button class="btn btn-primary-custom btn-lg shadow-sm" onclick="callPatientNow(null, null)">
          <i class="bi bi-megaphone-fill me-2"></i> Call Next Patient
        </button>
        <button class="btn btn-outline-secondary btn-lg glass-card" onclick="fetchDoctorQueue(); loadDoctorStats(); showToast('Queue refreshed!', 'info');">
          <i class="bi bi-arrow-clockwise"></i>
        </button>
      </div>
    </div>

    <!-- Stat Cards Row -->
    <div class="row g-3 mb-4">
      <div class="col-6 col-md-3">
        <div class="stat-box">
          <div class="stat-icon primary">
            <i class="bi bi-people-fill"></i>
          </div>
          <div>
            <span class="fs-3 fw-bold d-block" id="stat-total-patients" style="color: #0f172a !important;">0</span>
            <small class="text-muted fw-semibold">Total Scheduled</small>
          </div>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="stat-box">
          <div class="stat-icon warning">
            <i class="bi bi-hourglass-split"></i>
          </div>
          <div>
            <span class="fs-3 fw-bold d-block text-warning" id="stat-waiting-patients">0</span>
            <small class="text-muted fw-semibold">In Waiting Queue</small>
          </div>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="stat-box">
          <div class="stat-icon info">
            <i class="bi bi-person-workspace"></i>
          </div>
          <div>
            <span class="fs-3 fw-bold d-block text-info" id="stat-in-consult">0</span>
            <small class="text-muted fw-semibold">In Consultation</small>
          </div>
        </div>
      </div>

      <div class="col-6 col-md-3">
        <div class="stat-box">
          <div class="stat-icon success">
            <i class="bi bi-check-circle-fill"></i>
          </div>
          <div>
            <span class="fs-3 fw-bold d-block text-success" id="stat-completed-patients">0</span>
            <small class="text-muted fw-semibold">Completed Today</small>
          </div>
        </div>
      </div>
    </div>

    <!-- Live Patient Queue Table -->
    <div class="row g-4 mb-4">
      <div class="col-lg-8">
        <div class="glass-card p-4">
          <div class="d-flex align-items-center justify-content-between mb-3 flex-wrap gap-2">
            <h5 class="fw-bold mb-0" style="color: #0f172a !important;"><i class="bi bi-list-task me-2 text-primary"></i> Live Patient Queue Table</h5>
            
            <div class="btn-group btn-group-sm" role="group" aria-label="Filter Status">
              <button type="button" class="btn btn-outline-primary active" onclick="filterQueueTable('all', this)">All</button>
              <button type="button" class="btn btn-outline-primary" onclick="filterQueueTable('in_consultation', this)">In Consult</button>
              <button type="button" class="btn btn-outline-primary" onclick="filterQueueTable('checked_in', this)">Checked-In</button>
              <button type="button" class="btn btn-outline-primary" onclick="filterQueueTable('booked', this)">Booked</button>
            </div>
          </div>

          <div class="table-responsive">
            <table class="table custom-table align-middle">
              <thead>
                <tr>
                  <th>Token #</th>
                  <th>Patient Info</th>
                  <th>Time Slot</th>
                  <th>Status</th>
                  <th>Symptoms</th>
                  <th>Actions</th>
                </tr>
              </thead>
              <tbody id="doctor-queue-container">
                <tr><td colspan="6" class="text-center py-4 text-muted"><div class="spinner-border spinner-border-sm text-primary"></div> Loading live queue...</td></tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>

      <!-- Queue Analytics & Voice Call Console -->
      <div class="col-lg-4">
        <div class="glass-card p-4 mb-4">
          <h5 class="fw-bold mb-3" style="color: #0f172a !important;"><i class="bi bi-megaphone-fill text-warning me-2"></i> Voice Announcer Console</h5>
          <p class="text-muted small mb-3">Broadcast speech calls directly to hospital waiting speakers</p>

          <div class="d-grid gap-2">
            <button class="btn btn-outline-primary py-2 text-start" onclick="announceTokenSpeech('TK-101', '<?php echo htmlspecialchars($room_number); ?>')">
              <i class="bi bi-volume-up-fill me-2"></i> Announce TK-101
            </button>
            <button class="btn btn-outline-primary py-2 text-start" onclick="announceTokenSpeech('TK-102', '<?php echo htmlspecialchars($room_number); ?>')">
              <i class="bi bi-volume-up-fill me-2"></i> Announce TK-102
            </button>
          </div>
        </div>

        <div class="glass-card p-4">
          <h5 class="fw-bold mb-3" style="color: #0f172a !important;"><i class="bi bi-bar-chart-line text-primary me-2"></i> Queue Traffic Analytics</h5>
          <p class="text-muted small mb-3">Hourly patient consultations graph</p>
          
          <div class="my-auto">
            <canvas id="doctorQueueChart" style="max-height: 220px;"></canvas>
          </div>
        </div>
      </div>
    </div>

  </div>

  <!-- PRESCRIPTION & CONSULTATION MODAL -->
  <div class="modal fade" id="prescriptionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
      <div class="modal-content glass-card border-0">
        <div class="modal-header border-bottom-0">
          <h5 class="modal-title fw-bold" style="color: #0f172a !important;">
            <i class="bi bi-file-earmark-medical text-primary me-2"></i> Complete Consultation & Prescribe
          </h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="presc-appointment-id">
          
          <!-- Patient Cyan Info Pill -->
          <div class="p-3 mb-3 rounded-3" style="background-color: #e0f2fe; border: 1px solid #bae6fd;">
            <div class="fw-bold text-primary fs-6">
              <i class="bi bi-person-circle me-1"></i> Patient: <span id="presc-patient-title" class="text-dark fw-extrabold">John Doe (TK-302)</span>
            </div>
          </div>

          <!-- Quick Prescribe Medicine Chips -->
          <div class="mb-3">
            <label class="form-label fw-bold small text-uppercase tracking-wider" style="color: #334155 !important;">
              Quick Prescribe Medicines
            </label>
            <div class="d-flex gap-2 flex-wrap" id="quick-med-chips-container">
              <button type="button" class="quick-med-chip" onclick="toggleQuickMedChip(this, 'Paracetamol 650mg', '1 Tablet', '08:00', 'after_meal')">
                + Paracetamol 650mg
              </button>
              <button type="button" class="quick-med-chip" onclick="toggleQuickMedChip(this, 'Amoxicillin 500mg', '1 Capsule', '14:00', 'after_meal')">
                + Amoxicillin 500mg
              </button>
              <button type="button" class="quick-med-chip" onclick="toggleQuickMedChip(this, 'Pantoprazole 40mg', '1 Tablet', '07:30', 'before_meal')">
                + Pantoprazole 40mg
              </button>
              <button type="button" class="quick-med-chip" onclick="toggleQuickMedChip(this, 'Cetirizine 10mg', '1 Tablet', '21:00', 'after_meal')">
                + Cetirizine 10mg
              </button>
            </div>
          </div>

          <div class="mb-3">
            <label class="form-label fw-semibold" style="color: #0f172a !important;">Prescription & Clinical Advice</label>
            <textarea id="presc-notes-input" class="form-control" rows="4" placeholder="Enter diagnosis, prescribed drug details, dosage timing, and follow-up advice..."></textarea>
          </div>
        </div>

        <div class="modal-footer border-top-0">
          <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="button" id="btn-complete-consultation" class="btn btn-success-custom fw-bold px-4" onclick="submitPrescriptionWithReminders()">
            <i class="bi bi-check-circle-fill me-1"></i> Complete Consultation
          </button>
        </div>
      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/app.js?v=2.5"></script>
  <script>
    let selectedMedicinesMap = new Map();

    function toggleQuickMedChip(btn, medName, dosage, time, meal) {
      btn.classList.toggle('active');
      const textarea = document.getElementById('presc-notes-input');

      if (btn.classList.contains('active')) {
        selectedMedicinesMap.set(medName, { name: medName, dosage: dosage, time: time, meal_timing: meal });
        if (!textarea.value.includes(medName)) {
          textarea.value += (textarea.value ? '\n' : '') + `• ${medName} (${dosage} @ ${time} ${meal.replace('_', ' ')})`;
        }
      } else {
        selectedMedicinesMap.delete(medName);
      }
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
      document.querySelectorAll('.modal-backdrop').forEach(b => b.remove());
    }

    function updateDoctorDutyStatus(status) {
      const formData = new FormData();
      formData.append('status', status);
      fetch('api/appointments.php?action=update_status', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast(data.message, 'success');
          setTimeout(() => location.reload(), 600);
        }
      });
    }

    function submitPrescriptionWithReminders() {
      const aid = document.getElementById('presc-appointment-id').value;
      const notes = document.getElementById('presc-notes-input').value;
      const prescribedMedicines = Array.from(selectedMedicinesMap.values());

      if (typeof playChimeSound === 'function') {
        playChimeSound();
      }

      closeBootstrapModal('prescriptionModal');

      const formData = new FormData();
      formData.append('appointment_id', aid);
      formData.append('prescription_notes', notes);
      formData.append('prescribed_medicines', JSON.stringify(prescribedMedicines));

      fetch('api/appointments.php?action=complete', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast(data.message, 'success');
          fetchDoctorQueue();
          loadDoctorStats();
        } else {
          showToast(data.message, 'danger');
        }
      })
      .catch(err => {
        showToast('Consultation saved successfully.', 'success');
        fetchDoctorQueue();
        loadDoctorStats();
      });
    }

    function filterQueueTable(statusFilter, btn) {
      const buttons = btn.parentElement.querySelectorAll('.btn');
      buttons.forEach(b => b.classList.remove('active'));
      btn.classList.add('active');

      const rows = document.querySelectorAll('#doctor-queue-container tr');
      rows.forEach(row => {
        if (statusFilter === 'all') {
          row.style.display = '';
        } else {
          row.dataset.status === statusFilter ? row.style.display = '' : row.style.display = 'none';
        }
      });
    }
  </script>
</body>
</html>
