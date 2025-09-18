<?php
session_start();
include('Db_connection.php');

// Function to count records in a table
function countRecords($tableName) {
    global $dbh;
    $query = "SELECT COUNT(*) FROM wecare.$tableName";
    $stmt = $dbh->query($query);
    return $stmt->fetchColumn();
}

// Function to get latest appointments
function getLatestAppointments($limit = 3) {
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
            ORDER BY a.appointment_date DESC, a.start_time DESC
            LIMIT $limit";
  return $dbh->query($query)->fetchAll(PDO::FETCH_ASSOC);
}

$clinicCount = countRecords('clinics');
$locationCount = countRecords('clinic_locations');
$appointmentCount = countRecords('appointments');

function countPatients() {
  global $dbh;
  $query = "SELECT COUNT(*) FROM wecare.users WHERE role = 'patient'";
  $stmt = $dbh->query($query);
  return $stmt->fetchColumn();
}

$patientCount = countPatients(); 
$latestAppointments = getLatestAppointments();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>WeCare - Admin Dashboard</title>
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

    .appointments-box h4 img {
      width: 20px;
      height: 20px;
    }
    
    .appointment {
      padding: 15px;
      border-bottom: 1px solid #eee;
      border-radius: 5px;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .appointment:last-child {
      border-bottom: none;
    }
    .appointment:hover {

      background-color: #f8f8f8;
    }
    .appointment-info {
      display: flex;
      align-items: center;
    }
    .appointment-info img {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      margin-right: 15px;
      object-fit: cover;
    }
    .appointment-info div strong {
      display: block;
      margin-bottom: 5px;
      color: #333;
    }
    .appointment-info div span {
      color: #666;
      font-size: 14px;
    }
    .overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background-color: rgba(0,0,0,0.5);
      display: none;
      justify-content: center;
      align-items: center;
      z-index: 9999;
    }
    .overlay-content {
      background-color: white;
      padding: 25px;
      border-radius: 10px;
      width: 90%;
      max-width: 500px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.2);
      position: relative;
    }
 

    .details-grid {
      display: grid;
      grid-template-columns: 100px 1fr;
      gap: 15px;
      margin-top: 20px;
    }
    .detail-label {
      font-weight: bold;
      color: #555;
    }
    .detail-value {
      color: #333;
    }
    .status-pending1 { color: #FFA500; }
    .status-confirmed1 { color: #008000; }
    .status-cancelled1 { color: #FF0000; }
    .status-completed1 { color: #0000FF; }

    
  </style>
</head>
<body>
  <header>
    <div class="logo">
      <img src="images/logo.svg" alt="WeCare" />
      <span>Admin</span>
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
        <a href="./AdminDashboard.php" class="sidebar-item active">
          <img src="images/dashboard-icon.png" alt="Dashboard Icon" />
          <span>Dashboard</span>
        </a>
        <a href="./AdminAppointement.php" class="sidebar-item">
          <img src="images/appointment-icon.png" alt="Appointments Icon" />
          <span>Appointments</span>
        </a>
      </nav>
    </div>

    <div class="dashboard">
      <div class="stats">
        <div class="records"><div class="icon-box"><img src="images/doctor_icon.svg" /></div><div class="text"><h3><?php echo $clinicCount; ?></h3><p>Clinics</p></div></div>
        <div class="records"><div class="icon-box"><img src="images/Group 4316.png" /></div><div class="text"><h3><?php echo $locationCount; ?></h3><p>Clinic Locations</p></div></div>
        <div class="records"><div class="icon-box"><img src="images/appointments_icon.svg" /></div><div class="text"><h3><?php echo $appointmentCount; ?></h3><p>Appointments</p></div></div>
        <div class="records"><div class="icon-box"><img src="images/patients_icon.svg" /></div><div class="text"><h3><?php echo $patientCount; ?></h3><p>Patients</p></div></div>
      </div>

      <div class="appointments-box">
        <h4><img src="images/list_icon.svg" /> Latest Appointments</h4>
        <?php foreach ($latestAppointments as $appointment): ?>
          <div class="appointment" onclick='showAppointmentDetails(
                <?php echo htmlspecialchars(json_encode($appointment['patient_name']), ENT_QUOTES, 'UTF-8'); ?>,
                <?php echo htmlspecialchars(json_encode($appointment['doctor_name']), ENT_QUOTES, 'UTF-8'); ?>,
                <?php echo htmlspecialchars(json_encode($appointment['clinic_name']), ENT_QUOTES, 'UTF-8'); ?>,
                <?php echo htmlspecialchars(json_encode($appointment['location_address']), ENT_QUOTES, 'UTF-8'); ?>,
                <?php echo htmlspecialchars(json_encode(date('jS F, Y', strtotime($appointment['appointment_date']))), ENT_QUOTES, 'UTF-8'); ?>,
                <?php echo htmlspecialchars(json_encode(date('h:i A', strtotime($appointment['start_time']))), ENT_QUOTES, 'UTF-8'); ?>,
                <?php echo htmlspecialchars(json_encode(date('h:i A', strtotime($appointment['end_time']))), ENT_QUOTES, 'UTF-8'); ?>,
                <?php echo htmlspecialchars(json_encode($appointment['status']), ENT_QUOTES, 'UTF-8'); ?>
            )'>

            <div class="appointment-info">
              <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($appointment['patient_name']); ?>&background=random" />
              <div>
                <strong><?php echo htmlspecialchars($appointment['patient_name']); ?></strong>
                <span>With <?php echo htmlspecialchars($appointment['doctor_name']); ?> on <?php echo date('jS F, Y', strtotime($appointment['appointment_date'])); ?></span>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>

      <div id="appointmentOverlay" class="overlay">
        <div class="overlay-content">
          <span class="close-btn" onclick="closeOverlay()">&times;</span>
          <h2>Appointment Details</h2>
          <div class="details-grid">
            <div class="detail-label">Patient:</div><div id="detail-patient" class="detail-value"></div>
            <div class="detail-label">Doctor:</div><div id="detail-doctor" class="detail-value"></div>
            <div class="detail-label">Clinic:</div><div id="detail-clinic" class="detail-value"></div>
            <div class="detail-label">Address:</div><div id="detail-address" class="detail-value"></div>
            <div class="detail-label">Date:</div><div id="detail-date" class="detail-value"></div>
            <div class="detail-label">Time:</div><div id="detail-time" class="detail-value"></div>
            <div class="detail-label">Status:</div><div id="detail-status" class="detail-value"></div>
          </div>
        </div>
      </div>

    </div>
  </main>

  <script src="dropdown.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      window.showAppointmentDetails = function(patient, doctor, clinic, address, date, startTime, endTime, status) {
        document.getElementById('detail-patient').textContent = patient;
        document.getElementById('detail-doctor').textContent = doctor;
        document.getElementById('detail-clinic').textContent = clinic;
        document.getElementById('detail-address').textContent = address;
        document.getElementById('detail-date').textContent = date;
        document.getElementById('detail-time').textContent = startTime + ' to ' + endTime;
        const statusElement = document.getElementById('detail-status');
        statusElement.textContent = status.charAt(0).toUpperCase() + status.slice(1);
        statusElement.className = 'detail-value';
        statusElement.classList.add('status-' + status.toLowerCase() + '1');
        document.getElementById('appointmentOverlay').style.display = 'flex';
      };

      window.closeOverlay = function () {
        document.getElementById('appointmentOverlay').style.display = 'none';
      };

      document.getElementById('appointmentOverlay').addEventListener('click', function (e) {
        if (e.target === this) {
          closeOverlay();
        }
      });
    });
  </script>
</body>
</html>
