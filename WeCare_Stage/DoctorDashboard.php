<?php
session_start();
include('Db_connection.php');

// Function to get doctor's latest appointments
function getDoctorLatestAppointments($doctorId, $limit = 3) {
    global $dbh;
    $query = "SELECT 
                a.*, 
                u1.name as patient_name, 
                u2.name as doctor_name,
                c.name as clinic_name,
                cl.address as location_address
              FROM wecare.appointments a
              JOIN wecare.users u1 ON a.patient_id = u1.user_id
              JOIN wecare.users u2 ON a.doctor_id = u2.user_id
              JOIN wecare.clinics c ON a.clinic_id = c.clinic_id
              JOIN wecare.clinic_locations cl ON c.location_id = cl.location_id
              WHERE a.doctor_id = :doctor_id
              ORDER BY a.appointment_date DESC, a.start_time DESC
              LIMIT $limit";
    $stmt = $dbh->prepare($query);
    $stmt->bindParam(':doctor_id', $doctorId);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Function to count doctor's appointments
function countDoctorAppointments($doctorId) {
  global $dbh;
  $query = "SELECT COUNT(*) FROM wecare.appointments 
            WHERE doctor_id = :doctor_id 
            AND status IN ('pending', 'confirmed')";
  $stmt = $dbh->prepare($query);
  $stmt->bindParam(':doctor_id', $doctorId);
  $stmt->execute();
  return $stmt->fetchColumn();
}

// Function to count doctor's patients
function countDoctorPatients($doctorId) {
    global $dbh;
    $query = "SELECT COUNT(DISTINCT patient_id) FROM wecare.appointments WHERE doctor_id = :doctor_id";
    $stmt = $dbh->prepare($query);
    $stmt->bindParam(':doctor_id', $doctorId);
    $stmt->execute();
    return $stmt->fetchColumn();
}

// Get doctor ID from session
$doctorId = $_SESSION['user_id'] ?? null;

// Get counts for dashboard
$appointmentCount = $doctorId ? countDoctorAppointments($doctorId) : 0;
$patientCount = $doctorId ? countDoctorPatients($doctorId) : 0;

// Get latest appointments - initialize as empty array if none found
$latestAppointments = $doctorId ? getDoctorLatestAppointments($doctorId) : [];



?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>WeCare - Doctor Dashboard</title>
  <link rel="icon" href="images/logo_site.png" />
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600&display=swap" rel="stylesheet">

  <style>
    body {
      background-color: #baf6f9;
      display: flex;
      flex-direction: column;
    }

    header {
      background-color: #fff;
    }

    .logo img {
      width: 100px;
      height: auto;
    }

    main {
      display: flex;
    }
  </style>
</head>
<body>
  <header>
    <div class="logo">
      <img src="images/logo.svg" alt="WeCare" />
      <span>Doctor</span>
    </div>
    <div class="user-dropdown">
      <?php if (isset($_SESSION['name'])): ?>
        <button class="cta-button doc-admin logged-in">
            <?php echo htmlspecialchars($_SESSION['name']); ?>
            <span class="dropdown-arrow">▼</span>
        </button>
        <div class="dropdown-menu">
            <a href="logout.php" class="logout-link">Logout</a>
        </div>
      <?php else: ?>
        <button class="cta-button doc-admin" onclick="window.location.href='Login.php'">Login</button>
      <?php endif; ?>
    </div>
  </header>

  <main>
    <div class="sidebar">
      <nav>
        <a href="./DoctorDashboard.php" class="sidebar-item active">
          <img src="images/dashboard-icon.png" alt="Dashboard Icon" />
          <span>Dashboard</span>
        </a>
        <a href="./DoctorAppointement.php" class="sidebar-item">
          <img src="images/appointment-icon.png" alt="Appointments Icon" />
          <span>Appointments</span>
        </a>
      </nav>
    </div>

    <div class="dashboard">
      <div class="stats">
        <div class="records">
          <div class="icon-box">
            <img src="images/appointments_icon.svg" alt="Appointments" />
          </div>
          <div class="text">
            <h3><?php echo $appointmentCount; ?></h3>
            <p>Appointments</p>
          </div>
        </div>

        <div class="records">
          <div class="icon-box">
            <img src="images/patients_icon.svg" alt="Patients" />
          </div>
          <div class="text">
            <h3><?php echo $patientCount; ?></h3>
            <p>Patients</p>
          </div>
        </div>
      </div>

      <div class="appointments-box">
  <h4>
    <img src="images/list_icon.svg" alt="Appointments Icon" />
    Latest Appointments
  </h4>

  <?php if (empty($latestAppointments)): ?>
    <div class="no-appointments">
      <p>No appointments found</p>
    </div>
  <?php else: ?>
    <?php foreach ($latestAppointments as $appointment): ?>
      <div class="appointment">
        <div class="appointment-info" onclick="showAppointmentDetails(
          '<?php echo htmlspecialchars($appointment['patient_name'], ENT_QUOTES); ?>',
          '<?php echo htmlspecialchars($appointment['doctor_name'], ENT_QUOTES); ?>',
          '<?php echo htmlspecialchars($appointment['clinic_name'], ENT_QUOTES); ?>',
          '<?php echo htmlspecialchars($appointment['location_address'], ENT_QUOTES); ?>',
          '<?php echo date('jS F, Y', strtotime($appointment['appointment_date'])); ?>',
          '<?php echo date('h:i A', strtotime($appointment['start_time'])); ?>',
          '<?php echo date('h:i A', strtotime($appointment['end_time'])); ?>',
          '<?php echo htmlspecialchars($appointment['status'], ENT_QUOTES); ?>',
          '<?php echo htmlspecialchars($appointment['appointment_id'], ENT_QUOTES); ?>'
          
        )">
          <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($appointment['patient_name']); ?>&background=random" />
          <div>
            <strong><?php echo htmlspecialchars($appointment['patient_name']); ?></strong>
            <span>With <?php echo htmlspecialchars($appointment['doctor_name']); ?> on <?php echo date('jS F, Y', strtotime($appointment['appointment_date'])); ?></span>
          </div>
        </div>

        <div class="appointment-actions">
          <?php if ($appointment['status'] == 'pending'): ?>
            <button onclick="confirmAppointment('<?php echo $appointment['appointment_id']; ?>', event)">✓</button>
            <button class="decline" onclick="cancelAppointment('<?php echo $appointment['appointment_id']; ?>', event)">✕</button>
          <?php elseif ($appointment['status'] == 'confirmed'): ?>
            <div class="status-action-container">
              <span class="status status-confirmed ">Confirmed</span>
              <button onclick="completeAppointment('<?php echo $appointment['appointment_id']; ?>', event)">✓</button>
              <button class="decline" onclick="cancelAppointment('<?php echo $appointment['appointment_id']; ?>', event)">✕</button>
            </div>
          <?php elseif ($appointment['status'] == 'cancelled'): ?>
            <div class="status status-cancelled">Cancelled</div>
          <?php elseif ($appointment['status'] == 'completed'): ?>
            <div class="status status completed">Completed</div>
          <?php endif; ?>
        </div>
      </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div>

    <!-- Appointment Details Overlay -->
    <div id="appointmentOverlay" class="overlay">
      <div class="overlay-content">
        <span class="close-btn" onclick="closeOverlay()">&times;</span>
        <h2>Appointment Details</h2>
        <div class="details-grid">
          <div class="detail-label">Patient:</div>
          <div id="detail-patient" class="detail-value"></div>
          
          <div class="detail-label">Doctor:</div>
          <div id="detail-doctor" class="detail-value"></div>
          
          <div class="detail-label">Clinic:</div>
          <div id="detail-clinic" class="detail-value"></div>
          
          <div class="detail-label">Address:</div>
          <div id="detail-address" class="detail-value"></div>
          
          <div class="detail-label">Date:</div>
          <div id="detail-date" class="detail-value"></div>
          
          <div class="detail-label">Time:</div>
          <div id="detail-time" class="detail-value"></div>
          
          <div class="detail-label">Status:</div>
          <div id="detail-status" class="detail-value"></div>
        </div>
      </div>
    </div>
  </div>
    </div>
  </main>

  <script>
  document.addEventListener('DOMContentLoaded', function () {
    // Prevent event bubbling for action buttons
    function stopPropagation(e) {
      e.stopPropagation();
    }
    
    // Show appointment details
    window.showAppointmentDetails = function(patient, doctor, clinic, address, date, startTime, endTime, status, appointmentId) {
      document.getElementById('detail-patient').textContent = patient;
      document.getElementById('detail-doctor').textContent = doctor;
      document.getElementById('detail-clinic').textContent = clinic;
      document.getElementById('detail-address').textContent = address;
      document.getElementById('detail-date').textContent = date;
      document.getElementById('detail-time').textContent = startTime + ' to ' + endTime;
      
      const statusElement = document.getElementById('detail-status');
      statusElement.textContent = status.charAt(0).toUpperCase() + status.slice(1);
      statusElement.className = 'detail-value status_overlay status-' + status.toLowerCase();
      
      document.getElementById('appointmentOverlay').style.display = 'flex';
    };

    window.closeOverlay = function() {
      document.getElementById('appointmentOverlay').style.display = 'none';
    };

    // Confirm appointment (from pending to confirmed)
    window.confirmAppointment = function(appointmentId, event) {
      if (event) event.stopPropagation();
      if (confirm('Are you sure you want to confirm this appointment?')) {
        updateAppointmentStatus(appointmentId, 'confirmed');
      }
    };

    // Complete appointment (from confirmed to completed)
    window.completeAppointment = function(appointmentId, event) {
      if (event) event.stopPropagation();
      if (confirm('Mark this appointment as completed?')) {
        updateAppointmentStatus(appointmentId, 'completed');
      }
    };

    // Cancel appointment (from pending or confirmed to cancelled)
    window.cancelAppointment = function(appointmentId, event) {
      if (event) event.stopPropagation();
      if (confirm('Are you sure you want to cancel this appointment?')) {
        updateAppointmentStatus(appointmentId, 'cancelled');
      }
    };

    // Generic function to update appointment status
    window.updateAppointmentStatus = function(appointmentId, status) {
        fetch('update_appointment.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                appointment_id: appointmentId,
                status: status
            })
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                location.reload();
            } else {
                alert('Error: ' + (data.message || 'Failed to update appointment'));
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while updating the appointment');
        });
    };

    // Close when clicking outside overlay content
    document.getElementById('appointmentOverlay').addEventListener('click', function(e) {
      if (e.target === this) {
        closeOverlay();
      }
    });
    
    // Add event listeners to all action buttons to prevent event bubbling
    document.querySelectorAll('.appointment-actions button').forEach(button => {
      button.addEventListener('click', stopPropagation);
    });
  });
</script>

  <script src="dropdown.js"></script>
</body>
</html>