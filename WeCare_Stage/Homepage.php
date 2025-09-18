<?php
session_start();
include('Db_connection.php');

// Function to get CSS class for status
function getStatusClass($status) {
    switch ($status) {
        case 'confirmed': return 'confirmed';
        case 'completed': return 'completed';
        case 'cancelled': return 'cancelled';
        default: return 'pending';
    }
}

// Fetch appointments for the logged-in user
$appointments = [];

$user_id = $_SESSION['user_id'] ?? null;

if ($user_id) {
    $query = "SELECT a.*, u.name AS doctor_name, diag.name AS diagnosis_name, atype.name AS type_name,
                     c.name AS clinic_name, cl.name AS location_name, cl.address AS location_address
              FROM wecare.appointments a 
              LEFT JOIN wecare.users u ON a.doctor_id = u.user_id 
              LEFT JOIN wecare.diagnosis diag ON a.diagnosis_id = diag.diagnosis_id 
              LEFT JOIN wecare.appointment_types atype ON a.type_id = atype.type_id
              LEFT JOIN wecare.clinics c ON a.clinic_id = c.clinic_id
              LEFT JOIN wecare.clinic_locations cl ON c.location_id = cl.location_id
              WHERE a.patient_id = ? 
              ORDER BY a.appointment_date DESC";
    
    $stmt = $dbh->prepare($query);
    $stmt->execute([$user_id]);
    $appointments = $stmt->fetchAll(PDO::FETCH_ASSOC);
}

?>

<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>WeCare - Home</title>
  <link rel="icon" href="images/logo_site.png">
  <link rel="stylesheet" href="style.css">
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600&display=swap" rel="stylesheet">

  <style>
    /* Appointment Table Styling */
    .appointments {
      
      max-width: 1200px;
      padding: 0 2rem;
    }
    
    .appointments h3 {
      font-size: 1.5rem;
      color: #2c3e50;
      margin-bottom: 1.5rem;
      font-weight: 600;
    }
    
    .appointment-table {
      width: 100%;
      border-collapse: separate;
      border-spacing: 0;
      background: white;
      border-radius: 12px;
      overflow: hidden;
      box-shadow: 0 4px 12px rgba(0,0,0,0.05);
      margin-left: 2em;
    }
    
    .appointment-table thead {
      background-color: #6D75FF;
      color: white;
    }
    
    .appointment-table th {
      padding: 1rem;
      text-align: left;
      font-weight: 500;
    }
    
    .appointment-table td {
      padding: 1.2rem 1rem;
      border-bottom: 1px solid #f0f0f0;
      vertical-align: middle;
    }
    
    .appointment-table tr:last-child td {
      border-bottom: none;
    }
    

    
    .status {
      display: inline-block;
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-size: 0.85rem;
      font-weight: 500;
      text-transform: capitalize;
    }
    
    .status-pending {
      background-color: #FFF3CD;
      color: #856404;
    }
    
    .status-confirmed {
      background-color: #D4EDDA;
      color: #155724;
    }
    
    .status-completed {
      background-color: #D1ECF1;
      color: #0C5460;
    }
    
    .status-cancelled {
      background-color: #F8D7DA;
      color: #721C24;
    }
    
    .doctor-info {
      display: flex;
      align-items: center;
      gap: 1rem;
    }
    
    .doctor-avatar {
      width: 40px;
      height: 40px;
      border-radius: 50%;
      background-color: #6D75FF;
      display: flex;
      align-items: center;
      justify-content: center;
      color: white;
      font-weight: bold;
    }
    
    .time-slot {
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .time-slot i {
      color: #6D75FF;
    }
    
    .location-info {
      margin-top: 0.5rem;
      font-size: 0.9rem;
      color: #666;
    }
    
    
    .no-appointments a {
      color: #6D75FF;
      text-decoration: none;
      font-weight: 500;
    }
    
    .no-appointments a:hover {
      text-decoration: underline;
    }
    
    @media (max-width: 768px) {
      .appointment-table {
        display: block;
        overflow-x: auto;
      }
      
      .appointment-table th, 
      .appointment-table td {
        white-space: nowrap;
      }
    }
  </style>

</head>

<body class="homepage">
  <header>
    <div class="logo">
        <img src="images/logo.svg" alt="WeCare" style="max-width: 100px;">
    </div>
    <nav>
    <ul class="nav-menu">
      <li class="active"><a href="Homepage.php">HOME</a></li>
      <li><a href="Booking.php">APPOINTMENT</a></li>
      <li><a href="about.php">ABOUT</a></li>
      <li><a href="contact.php">CONTACT</a></li>
    </ul>
    </nav>
    <div class="user-dropdown">
    <?php if (isset($_SESSION['name'])): ?>
        <button class="cta-button logged-in">
            <?php echo htmlspecialchars($_SESSION['name']); ?>
            <span class="dropdown-arrow">▼</span>
        </button>
        <div class="dropdown-menu">
            <a href="logout.php" class="logout-link">Logout</a>
        </div>
    <?php else: ?>
        <button class="cta-button" onclick="window.location.href='Login.php'">Create account</button>
    <?php endif; ?>
</div>
  </header>

  <section class="hero">
    <div class="hero-text">
      <h1>Book Appointment<br>With Trusted Clinics</h1>
      <button onclick="window.location.href='Booking.php'">Book appointment →</button>
    </div>
    <div class="hero-img">
      <img class="homepage_img" src="images/doc-header-img.png" alt="Doctors" style="max-width: 700px; max-height: 400px;">
    </div>
  </section>

  <section class="appointments">
    <h3>Your Appointments</h3>
    <?php if (!empty($appointments)): ?>
      <table class="appointment-table">
        <thead>
          <tr>
            <th>Doctor</th>
            <th>Service</th>
            <th>Date & Time</th>
            <th>Location</th>
            <th>Status</th>
          </tr>
        </thead>
        <tbody>
          <?php foreach ($appointments as $appointment): ?>
            <tr>
              <td>
                <div class="doctor-info">
                  <div class="doctor-avatar">
                    <?php echo substr($appointment['doctor_name'] ?? 'U', 0, 1); ?>
                  </div>
                  <div>
                    <?php echo htmlspecialchars($appointment['doctor_name'] ?? 'Unknown Doctor'); ?>
                    <div class="location-info mobile-only">
                      <?php echo htmlspecialchars($appointment['clinic_name'] ?? ''); ?>
                    </div>
                  </div>
                </div>
              </td>
              <td>
                <?php echo htmlspecialchars($appointment['diagnosis_name'] ?? 'No diagnosis'); ?>
                <div class="location-info mobile-only">
                  <?php echo date('d M Y', strtotime($appointment['appointment_date'])); ?>
                </div>
              </td>
              <td>
                <div class="time-slot">
                  <div>
                    <?php echo date('d M Y', strtotime($appointment['appointment_date'])); ?>
                    <br>
                    <?php echo date('h:i A', strtotime($appointment['start_time'])) . ' - ' . date('h:i A', strtotime($appointment['end_time'])); ?>
                  </div>
                </div>
              </td>
              <td>
                <?php if (!empty($appointment['clinic_name'])): ?>
                  <strong><?php echo htmlspecialchars($appointment['clinic_name']); ?></strong>
                  <div class="location-info">
                    <?php echo htmlspecialchars($appointment['location_address'] ?? 'Address not available'); ?>
                  </div>
                <?php else: ?>
                  Not specified
                <?php endif; ?>
              </td>
              <td>
                <span class="status status-<?php echo getStatusClass($appointment['status']); ?>">
                  <?php echo ucfirst($appointment['status']); ?>
                </span>
              </td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="no-appointments">
        <?php if (isset($_SESSION['user_id'])): ?>
          <p>You don't have any appointments yet. <a href="Booking.php">Book your first appointment now!</a></p>
        <?php else: ?>
          <p>Please <a href="Login.php">login</a> to view your appointments.</p>
        <?php endif; ?>
      </div>
    <?php endif; ?>
  </section>

  <footer>
    <div class="footer-columns">
      <div class="column">
        <img src="images/logo.svg" alt="WeCare" style="max-width: 100px;">
        <br>
        <br>
        <p>At WeCare, your health comes first. We make it easy to find trusted clinics and book appointments — all in one place.</p>
        </div>
      <div class="column">
        <h4>COMPANY</h4>
        <p><a href="./Homepage.php">Home</a></p>
        <p><a href="#">About us</a></p>
        <p><a href="#">Contact us</a></p>
        <p><a href="#">Privacy policy</a></p>
      </div>
      <div class="column">
        <h4>GET IN TOUCH</h4>
        <p>+91 7010895653</p>
        <p>wecare@gmail.com</p>
      </div>
    </div>
    <div class="copyright">
    Copyright © 2025 IUT DE LANNION - All Right Reserved.    
  </div>
  </footer>
</body>
<script>
  // JavaScript for dropdown functionality
  document.addEventListener('DOMContentLoaded', function() {
    const dropdowns = document.querySelectorAll('.user-dropdown');
    
    // Toggle dropdown when button is clicked
    dropdowns.forEach(dropdown => {
        const button = dropdown.querySelector('.cta-button.logged-in');
        if (button) {
            button.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdown.classList.toggle('active');
                const menu = dropdown.querySelector('.dropdown-menu');
                menu.classList.toggle('show');
            });
        }
    });
    
    // Close dropdown when clicking outside
    document.addEventListener('click', function() {
        dropdowns.forEach(dropdown => {
            dropdown.classList.remove('active');
            const menu = dropdown.querySelector('.dropdown-menu');
            if (menu) menu.classList.remove('show');
        });
    });
  });
</script>
</html>




