<?php
session_start();
include('Db_connection.php');

// Get doctor ID from session
$doctorId = $_SESSION['user_id'] ?? null;

// Function to get doctor's appointments
function getDoctorAppointments($doctorId) {
    global $dbh;
    $query = "SELECT 
                a.*, 
                u1.name as patient_name, 
                u1.user_id as patient_id,
                u2.name as doctor_name,
                c.name as clinic_name,
                cl.address as location_address,
                d.name as diagnosis_name,
                at.name as appointment_type,
                EXTRACT(YEAR FROM AGE(u1.created_at)) as patient_age
              FROM wecare.appointments a
              JOIN wecare.users u1 ON a.patient_id = u1.user_id
              JOIN wecare.users u2 ON a.doctor_id = u2.user_id
              JOIN wecare.clinics c ON a.clinic_id = c.clinic_id
              JOIN wecare.clinic_locations cl ON c.location_id = cl.location_id
              LEFT JOIN wecare.diagnosis d ON a.diagnosis_id = d.diagnosis_id
              LEFT JOIN wecare.appointment_types at ON a.type_id = at.type_id
              WHERE a.doctor_id = :doctor_id
              ORDER BY a.appointment_date DESC, a.start_time DESC";
    $stmt = $dbh->prepare($query);
    $stmt->bindParam(':doctor_id', $doctorId);
    $stmt->execute();
    return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Get doctor's appointments
$appointments = $doctorId ? getDoctorAppointments($doctorId) : [];
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>WeCare - Doctor Appointments</title>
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

  <main id="DoctorAppointement">
    <!-- Sidebar -->
    <div class="sidebar">
      <nav>
        <a href="./DoctorDashboard.php" class="sidebar-item">
          <img src="images/dashboard-icon.png" alt="Dashboard Icon" />
          <span>Dashboard</span>
        </a>
        <a href="./DoctorAppointement.php" class="sidebar-item active">
          <img src="images/appointment-icon.png" alt="Appointments Icon" />
          <span>Appointments</span>
        </a>
      </nav>
    </div>
    <div class="main-content">
      <div class="appointments-table">
        <table>
          <thead>
            <tr>
              <th>#</th>
              <th>Patient</th>
              <th>Date & Time</th>
              <th>Status</th>
              <th colspan="2">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php if (empty($appointments)): ?>
              <tr>
                <td colspan="7" style="text-align: center;">No appointments found</td>
              </tr>
            <?php else: ?>
              <?php foreach ($appointments as $index => $appointment): ?>
                <tr>
                  <td><?php echo $index + 1; ?></td>
                  <td>
                    <div class="patient-info" onclick="showAppointmentDetails(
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
                      <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($appointment['patient_name']); ?>&background=random" alt="Patient">
                      <?php echo htmlspecialchars($appointment['patient_name']); ?>
                    </div>
                  </td>
                  <td>
                    <?php echo date('jS F, Y', strtotime($appointment['appointment_date'])); ?><br>
                    <?php echo date('h:i A', strtotime($appointment['start_time'])); ?> - <?php echo date('h:i A', strtotime($appointment['end_time'])); ?>
                  </td>
                  <td>
                    <span class="status status-<?php echo strtolower($appointment['status']); ?>">
                      <?php echo ucfirst($appointment['status']); ?>
                    </span>
                  </td>
                  <td>
                    <?php if ($appointment['status'] == 'pending'): ?>
                      <div class="appointment-actions">
                        <button class="accept" onclick="confirmAppointment('<?php echo $appointment['appointment_id']; ?>', event)">✓</button>
                        <button class="decline" onclick="cancelAppointment('<?php echo $appointment['appointment_id']; ?>', event)">✖</button>
                      </div>
                    <?php elseif ($appointment['status'] == 'confirmed'): ?>
                      <div class="appointment-actions">
                        <button class="accept" onclick="completeAppointment('<?php echo $appointment['appointment_id']; ?>', event)">✓</button>
                        <button class="decline" onclick="cancelAppointment('<?php echo $appointment['appointment_id']; ?>', event)">✖</button>
                      </div>
                    
                    <?php endif; ?>
                  </td>
                  
                </tr>
              <?php endforeach; ?>
            <?php endif; ?>
          </tbody>
        </table>

        <!-- Appointment Details Overlay -->
        <div id="appointmentOverlay" class="overlay">
          <div class="overlay-content">
            <button class="close-btn" onclick="closeOverlay()">✖</button>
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

        <!-- Appointment Review Modal -->
        <div class="modal-overlay" id="appointmentModal">
          <div class="modal-content">
            <button class="close-btn" id="closeModal">✖</button>
            <h2>Appointment review</h2>
            <form id="appointmentForm">
              <input type="hidden" id="editAppointmentId" name="appointment_id">
              <div class="form-row">
                <div class="form-group1">
                  <label>Patient name</label>
                  <input type="text" id="editPatientName" placeholder="Patient name" readonly />
                </div>
                <div class="form-group1">
                  <label>Status</label>
                  <select id="editStatus" name="status">
                    <option value="pending">Pending</option>
                    <option value="confirmed">Confirmed</option>
                    <option value="completed">Completed</option>
                    <option value="cancelled">Cancelled</option>
                  </select>
                </div>
              </div>
              <div class="form-group1">
                <label>Notes</label>
                <textarea id="editNotes" name="notes" rows="5" placeholder="Write notes here..."></textarea>
              </div>
              <button type="submit" class="save-btn">Save</button>
            </form>
          </div>
        </div>
      </div>
    </div>
  </main>

  <script>
    const modal = document.getElementById('appointmentModal');
    const detailsOverlay = document.getElementById('appointmentOverlay');
    const closeBtn = document.getElementById('closeModal');
    const appointmentForm = document.getElementById('appointmentForm');

    // Open modal with appointment data
    function openEditModal(appointmentId, patientName, status, notes) {
      document.getElementById('editAppointmentId').value = appointmentId;
      document.getElementById('editPatientName').value = patientName;
      document.getElementById('editStatus').value = status;
      document.getElementById('editNotes').value = notes;
      modal.style.display = 'flex';
    }

    // Show appointment details
    function showAppointmentDetails(patient, doctor, clinic, address, date, startTime, endTime, status, appointmentId) {
      document.getElementById('detail-patient').textContent = patient;
      document.getElementById('detail-doctor').textContent = doctor;
      document.getElementById('detail-clinic').textContent = clinic;
      document.getElementById('detail-address').textContent = address;
      document.getElementById('detail-date').textContent = date;
      document.getElementById('detail-time').textContent = startTime + ' to ' + endTime;
      
      const statusElement = document.getElementById('detail-status');
      statusElement.textContent = status.charAt(0).toUpperCase() + status.slice(1);
      statusElement.className = 'detail-value status_overlay status-' + status.toLowerCase();
      
      detailsOverlay.style.display = 'flex';
    }

    function closeOverlay() {
      detailsOverlay.style.display = 'none';
    }

    // Close modal
    closeBtn.addEventListener('click', () => {
      modal.style.display = 'none';
    });

    // Close modals on outside click
    window.addEventListener('click', (e) => {
      if (e.target === modal) {
        modal.style.display = 'none';
      }
      if (e.target === detailsOverlay) {
        detailsOverlay.style.display = 'none';
      }
    });

    // Confirm appointment (from pending to confirmed)
    function confirmAppointment(appointmentId, event) {
      if (event) event.stopPropagation();
      if (confirm('Are you sure you want to confirm this appointment?')) {
        updateAppointmentStatus(appointmentId, 'confirmed');
      }
    }

    // Complete appointment (from confirmed to completed)
    function completeAppointment(appointmentId, event) {
      if (event) event.stopPropagation();
      if (confirm('Mark this appointment as completed?')) {
        updateAppointmentStatus(appointmentId, 'completed');
      }
    }

    // Cancel appointment (from pending or confirmed to cancelled)
    function cancelAppointment(appointmentId, event) {
      if (event) event.stopPropagation();
      if (confirm('Are you sure you want to cancel this appointment?')) {
        updateAppointmentStatus(appointmentId, 'cancelled');
      }
    }

    // Generic function to update appointment status
    function updateAppointmentStatus(appointmentId, status) {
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
    }

    // Handle form submission for editing appointment
    appointmentForm.addEventListener('submit', function(e) {
      e.preventDefault();
      
      const formData = new FormData(this);
      const data = {};
      formData.forEach((value, key) => data[key] = value);
      
      fetch('update_appointment.php', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
        },
        body: JSON.stringify(data)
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
    });

    // Prevent event bubbling for action buttons
    function stopPropagation(e) {
      e.stopPropagation();
    }
    
    // Add event listeners to all action buttons to prevent event bubbling
    document.querySelectorAll('.appointment-actions button').forEach(button => {
      button.addEventListener('click', stopPropagation);
    });
  </script>
  <script src="dropdown.js"></script>
</body>
</html>