<?php
/**
 * Tabbed Login & Role-Based Registration Portal
 */
require_once __DIR__ . '/config/db.php';

if (isset($_SESSION['user_id'])) {
    header('Location: ' . ($_SESSION['role'] === 'doctor' ? 'doctor_dashboard.php' : 'patient_dashboard.php'));
    exit;
}

$defaultRole = $_GET['role'] ?? 'patient';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>MediQueue & Care - Login & Registration Portal</title>
  
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css?v=2.0">
</head>
<body class="d-flex flex-column min-vh-100 justify-content-center py-4">

  <!-- Animated Background Medical Symbols (Red Cross, Tablets, Injections) -->
  <div class="bg-medical-symbols">
    <i class="bi bi-plus-lg medical-symbol red-cross" style="top: 15%; left: 5%; animation-delay: 0s;"></i>
    <i class="bi bi-capsule medical-symbol tablet" style="top: 25%; left: 85%; animation-delay: 4s;"></i>
    <i class="bi bi-node-plus-fill medical-symbol injection" style="top: 70%; left: 10%; animation-delay: 8s;"></i>
    <i class="bi bi-plus-lg medical-symbol red-cross" style="top: 80%; left: 90%; animation-delay: 12s;"></i>
    <i class="bi bi-capsule-pill medical-symbol tablet" style="top: 10%; left: 55%; animation-delay: 16s;"></i>
  </div>

  <div class="container">
    <div class="row justify-content-center">
      <div class="col-md-7 col-lg-6">
        
        <div class="text-center mb-4">
          <a href="index.php" class="text-decoration-none">
            <span class="brand-gradient fs-3 fw-bold"><i class="bi bi-plus-circle-fill text-danger me-1"></i> MediQueue & Care</span>
          </a>
          <p class="text-muted small mb-0">Smart Queue Portal & Doctor Console</p>
        </div>

        <div class="glass-card p-4 p-md-5">
          <!-- Navigation Tabs -->
          <ul class="nav nav-pills nav-justified mb-4" id="authTabs" role="tablist">
            <li class="nav-item">
              <button class="nav-link <?php echo $defaultRole === 'patient' ? 'active' : ''; ?>" id="patient-tab" data-bs-toggle="pill" data-bs-target="#patient-panel">
                <i class="bi bi-person-fill me-1"></i> Patient Login
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link <?php echo $defaultRole === 'doctor' ? 'active' : ''; ?>" id="doctor-tab" data-bs-toggle="pill" data-bs-target="#doctor-panel">
                <i class="bi bi-person-badge-fill me-1"></i> Doctor Login
              </button>
            </li>
            <li class="nav-item">
              <button class="nav-link" id="register-tab" data-bs-toggle="pill" data-bs-target="#register-panel">
                <i class="bi bi-person-plus-fill me-1"></i> Register
              </button>
            </li>
          </ul>

          <div class="tab-content" id="authTabsContent">
            
            <!-- PATIENT LOGIN PANEL -->
            <div class="tab-pane fade <?php echo $defaultRole === 'patient' ? 'show active' : ''; ?>" id="patient-panel">
              <form id="patient-login-form">
                <input type="hidden" name="role" value="patient">
                <div class="mb-3">
                  <label class="form-label fw-semibold">Email Address</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                    <input type="email" id="patient-email-input" name="email" class="form-control" placeholder="john.doe@gmail.com" value="john.doe@gmail.com" required>
                  </div>
                </div>
                <div class="mb-4">
                  <label class="form-label fw-semibold">Password</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" id="patient-pass-input" name="password" class="form-control" value="password123" required>
                  </div>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100 py-2">
                  <i class="bi bi-box-arrow-in-right me-1"></i> Patient Login
                </button>
              </form>

              <div class="alert alert-info mt-3 py-2 small d-flex align-items-center justify-content-between">
                <div>
                  <i class="bi bi-info-circle-fill me-1"></i> <strong>Demo Patient:</strong><br>
                  john.doe@gmail.com / password123
                </div>
                <button class="btn btn-sm btn-outline-primary ms-2" onclick="fillPatientDemo()">Use Demo</button>
              </div>
            </div>

            <!-- DOCTOR LOGIN PANEL -->
            <div class="tab-pane fade <?php echo $defaultRole === 'doctor' ? 'show active' : ''; ?>" id="doctor-panel">
              <form id="doctor-login-form">
                <input type="hidden" name="role" value="doctor">
                <div class="mb-3">
                  <label class="form-label fw-semibold">Doctor Email Address</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-envelope-at"></i></span>
                    <input type="email" id="doctor-email-input" name="email" class="form-control" placeholder="dr.smith@hospital.org" value="dr.smith@hospital.org" required>
                  </div>
                </div>
                <div class="mb-4">
                  <label class="form-label fw-semibold">Password</label>
                  <div class="input-group">
                    <span class="input-group-text"><i class="bi bi-lock"></i></span>
                    <input type="password" id="doctor-pass-input" name="password" class="form-control" value="password123" required>
                  </div>
                </div>
                <button type="submit" class="btn btn-primary-custom w-100 py-2">
                  <i class="bi bi-shield-lock-fill me-1"></i> Doctor Console Login
                </button>
              </form>

              <div class="alert alert-warning mt-3 py-2 small d-flex align-items-center justify-content-between">
                <div>
                  <i class="bi bi-shield-check me-1"></i> <strong>Demo Doctor:</strong><br>
                  dr.smith@hospital.org / password123
                </div>
                <button class="btn btn-sm btn-outline-warning text-dark ms-2" onclick="fillDoctorDemo()">Use Demo</button>
              </div>
            </div>

            <!-- ROLE-BASED REGISTRATION PANEL -->
            <div class="tab-pane fade" id="register-panel">
              <form id="patient-register-form">
                
                <!-- Account Type Selector -->
                <div class="mb-4">
                  <label class="form-label fw-semibold d-block">I am registering as:</label>
                  <div class="btn-group w-100" role="group" aria-label="Registration Role">
                    <input type="radio" class="btn-check" name="role" id="role-patient" value="patient" checked onchange="toggleRegistrationRole('patient')">
                    <label class="btn btn-outline-primary py-2 fw-semibold" for="role-patient">
                      <i class="bi bi-person-heart me-1"></i> Patient
                    </label>

                    <input type="radio" class="btn-check" name="role" id="role-doctor" value="doctor" onchange="toggleRegistrationRole('doctor')">
                    <label class="btn btn-outline-primary py-2 fw-semibold" for="role-doctor">
                      <i class="bi bi-person-badge-fill me-1"></i> Doctor / Specialist
                    </label>
                  </div>
                </div>

                <!-- Basic Fields -->
                <div class="mb-3">
                  <label class="form-label fw-semibold">Full Name</label>
                  <input type="text" name="name" class="form-control" placeholder="Dr. Jane Smith or John Connor" required>
                </div>

                <div class="row">
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control" placeholder="user@hospital.org" required>
                  </div>
                  <div class="col-md-6 mb-3">
                    <label class="form-label fw-semibold">Phone Number</label>
                    <input type="tel" name="phone" class="form-control" placeholder="+1 555-0199">
                  </div>
                </div>

                <div class="mb-3">
                  <label class="form-label fw-semibold">Password</label>
                  <input type="password" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <!-- DOCTOR SPECIFIC FIELDS (Hidden by default) -->
                <div id="doctor-fields-container" class="d-none border-top pt-3 mt-3 bg-soft-primary p-3 rounded-3 border mb-3">
                  <h6 class="fw-bold text-primary mb-3"><i class="bi bi-card-heading me-1"></i> Doctor Profile Details (Displayed on Clinic Token Cards)</h6>
                  
                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Department</label>
                      <select name="department" class="form-select">
                        <option value="General Medicine">General Medicine</option>
                        <option value="Cardiology">Cardiology</option>
                        <option value="Pediatrics">Pediatrics</option>
                        <option value="Dermatology">Dermatology</option>
                        <option value="Neurology">Neurology</option>
                        <option value="Orthopedics">Orthopedics</option>
                        <option value="ENT Specialist">ENT Specialist</option>
                        <option value="Gynecology">Gynecology</option>
                      </select>
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Specialization / Degree</label>
                      <input type="text" name="specialization" class="form-control" placeholder="e.g. MD - Internal Medicine">
                    </div>
                  </div>

                  <div class="row">
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Consultation Room / Block</label>
                      <input type="text" name="room_number" class="form-control" placeholder="e.g. Room 104 - Block B">
                    </div>
                    <div class="col-md-6 mb-3">
                      <label class="form-label fw-semibold">Avg Consultation (Mins)</label>
                      <input type="number" name="avg_consult_time" class="form-control" value="12" min="5" max="60">
                    </div>
                  </div>

                  <div class="mb-2">
                    <label class="form-label fw-semibold">Consultation Fee ($ / ₹)</label>
                    <input type="number" step="0.01" name="consultation_fee" class="form-control" value="50.00">
                  </div>
                </div>

                <button type="submit" class="btn btn-success-custom w-100 py-2">
                  <i class="bi bi-person-check-fill me-1"></i> Register Account
                </button>
              </form>
            </div>

          </div>
        </div>

        <div class="text-center mt-4">
          <a href="index.php" class="text-muted text-decoration-none small">
            <i class="bi bi-arrow-left me-1"></i> Return to Homepage
          </a>
        </div>

      </div>
    </div>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
  <script src="assets/js/app.js?v=2.0"></script>
  <script>
    document.getElementById('patient-login-form').onsubmit = handleAuthSubmit;
    document.getElementById('doctor-login-form').onsubmit = handleAuthSubmit;

    document.getElementById('patient-register-form').onsubmit = function(e) {
      e.preventDefault();
      const formData = new FormData(this);
      fetch('api/auth.php?action=register', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast(data.message, 'success');
          setTimeout(() => window.location.href = data.redirect, 600);
        } else {
          showToast(data.message, 'danger');
        }
      });
    };

    function toggleRegistrationRole(role) {
      const docFields = document.getElementById('doctor-fields-container');
      if (role === 'doctor') {
        docFields.classList.remove('d-none');
      } else {
        docFields.classList.add('d-none');
      }
    }

    function handleAuthSubmit(e) {
      e.preventDefault();
      const formData = new FormData(this);
      fetch('api/auth.php?action=login', {
        method: 'POST',
        body: formData
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          showToast(data.message, 'success');
          setTimeout(() => window.location.href = data.redirect, 600);
        } else {
          showToast(data.message, 'danger');
        }
      });
    }

    function fillPatientDemo() {
      document.getElementById('patient-email-input').value = 'john.doe@gmail.com';
      document.getElementById('patient-pass-input').value = 'password123';
    }

    function fillDoctorDemo() {
      document.getElementById('doctor-email-input').value = 'dr.smith@hospital.org';
      document.getElementById('doctor-pass-input').value = 'password123';
    }
  </script>
</body>
</html>
