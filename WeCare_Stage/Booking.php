<?php
session_start();
include('Db_connection.php');

// Error logging setup
error_reporting(E_ALL);
ini_set('display_errors', 1);

$user_id = $_SESSION['user_id'] ?? null;
$user_name = '';
$user_email = '';

if ($user_id) {
  $stmt = $dbh->prepare("SELECT name, email FROM wecare.users WHERE user_id = ?");
  $stmt->execute([$user_id]);
  $user = $stmt->fetch(PDO::FETCH_ASSOC);
  if ($user) {
      $user_name = $user['name'];
      $user_email = ltrim($user['email'], '_'); // Remove leading underscore(s)
  }
}

// Get all diagnoses
$diagnoses = $dbh->query("SELECT * FROM wecare.diagnosis")->fetchAll(PDO::FETCH_ASSOC);

// Initialize selected values
$selected_diagnosis = $_POST['diagnosis_id'] ?? null;
$selected_clinic = $_POST['clinic_id'] ?? null;
$selected_doctor = $_POST['doctor_id'] ?? null;
$selected_type = $_POST['type_id'] ?? null;
$selected_day = $_POST['day'] ?? null;
$selected_slot = $_POST['slot'] ?? null;

// Debug output
error_log("POST data: " . print_r($_POST, true));
error_log("Selected values - Diagnosis: $selected_diagnosis, Clinic: $selected_clinic, Doctor: $selected_doctor, Type: $selected_type, Day: $selected_day, Slot: $selected_slot");

$available_slots = [];
$appointment_types = [];
$days = [];
$clinics = [];
$doctors = [];
$duration_minutes = 0;

// Always fetch clinics if diagnosis is selected
if ($selected_diagnosis) {
    $stmt = $dbh->prepare("
        SELECT c.clinic_id, c.name, cl.address, c.opening_time, c.closing_time
        FROM wecare.clinic_diagnosis cd
        JOIN wecare.clinics c ON cd.clinic_id = c.clinic_id
        JOIN wecare.clinic_locations cl ON c.location_id = cl.location_id
        WHERE cd.diagnosis_id = ?
    ");
    $stmt->execute([$selected_diagnosis]);
    $clinics = $stmt->fetchAll(PDO::FETCH_ASSOC);
    error_log("Clinics fetched: " . count($clinics));
}

// Fetch doctors if clinic is selected - filtered by diagnosis specialization
if ($selected_clinic && $selected_diagnosis) {
    try {
        $stmt = $dbh->prepare("
            SELECT u.user_id as doctor_id, u.name, d.name as specialization, d.duration_minutes
            FROM wecare.clinic_doctors cd
            JOIN wecare.users u ON cd.doctor_id = u.user_id
            JOIN wecare.doctor_specializations ds ON u.user_id = ds.doctor_id
            JOIN wecare.diagnosis d ON ds.diagnosis_id = d.diagnosis_id
            WHERE cd.clinic_id = ? 
            AND ds.diagnosis_id = ?
            AND u.role = 'doctor'
        ");
        $stmt->execute([$selected_clinic, $selected_diagnosis]);
        $doctors = $stmt->fetchAll(PDO::FETCH_ASSOC);
        error_log("Doctors fetched: " . count($doctors));
        
        // Get duration from the first doctor's specialization
        if (!empty($doctors)) {
            $duration_minutes = $doctors[0]['duration_minutes'];
            error_log("Duration minutes: $duration_minutes");
        }
    } catch (PDOException $e) {
        error_log("Database query error: " . $e->getMessage());
        $doctors = [];
    }
}

// Fetch types and days if doctor and clinic are selected
if ($selected_doctor && $selected_clinic) {
    // Get appointment types - filtered by doctor's clinic
    $stmt = $dbh->prepare("
        SELECT at.* 
        FROM wecare.clinic_appointment_types cat
        JOIN wecare.appointment_types at ON cat.type_id = at.type_id
        WHERE cat.clinic_id = ?
    ");
    $stmt->execute([$selected_clinic]);
    $appointment_types = $stmt->fetchAll(PDO::FETCH_ASSOC);
    error_log("Appointment types fetched: " . count($appointment_types));

    // Get working days
    $stmt = $dbh->prepare("
        SELECT days_opened 
        FROM wecare.clinics 
        WHERE clinic_id = ?
    ");
    $stmt->execute([$selected_clinic]);
    $days_available = explode(',', $stmt->fetchColumn());
    error_log("Days available: " . print_r($days_available, true));

    $day_map = ['mon' => 'MON', 'tue' => 'TUE', 'wed' => 'WED', 'thu' => 'THU', 'fri' => 'FRI', 'sat' => 'SAT', 'sun' => 'SUN'];
    $days = array_map(function ($d) use ($day_map) {
        return $day_map[trim($d)] ?? ucfirst(trim($d));
    }, $days_available);
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['day'])) {
        // Get clinic opening hours
        $stmt = $dbh->prepare("
            SELECT opening_time, closing_time 
            FROM wecare.clinics 
            WHERE clinic_id = ?
        ");
        $stmt->execute([$selected_clinic]);
        $clinic_hours = $stmt->fetch(PDO::FETCH_ASSOC);

        $opening_time = strtotime($clinic_hours['opening_time']);
        $closing_time = strtotime($clinic_hours['closing_time']);
        $duration = $duration_minutes * 60;

        $date = date('Y-m-d', strtotime("next $selected_day"));
        $stmt = $dbh->prepare("
            SELECT start_time, end_time 
            FROM wecare.appointments 
            WHERE clinic_id = ? AND doctor_id = ? AND appointment_date = ?
        ");
        $stmt->execute([$selected_clinic, $selected_doctor, $date]);
        $booked_slots = $stmt->fetchAll(PDO::FETCH_ASSOC);
        error_log("Booked slots: " . count($booked_slots));

        $booked_times = array_map(fn($slot) => [
            'start' => strtotime($slot['start_time']),
            'end' => strtotime($slot['end_time'])
        ], $booked_slots);

        $current_time = $opening_time;
        while ($current_time + $duration <= $closing_time) {
            $slot_start = $current_time;
            $slot_end = $current_time + $duration;

            $conflict = false;
            foreach ($booked_times as $booked) {
                if (
                    ($slot_start >= $booked['start'] && $slot_start < $booked['end']) ||
                    ($slot_end > $booked['start'] && $slot_end <= $booked['end']) ||
                    ($slot_start <= $booked['start'] && $slot_end >= $booked['end'])
                ) {
                    $conflict = true;
                    break;
                }
            }

            if (!$conflict) {
                $available_slots[] = [
                    'start' => date('H:i:s', $slot_start),
                    'end' => date('H:i:s', $slot_end),
                    'display_start' => date('g:i a', $slot_start),
                    'display_end' => date('g:i a', $slot_end)
                ];
            }

            $current_time += $duration;
        }
        error_log("Available slots generated: " . count($available_slots));

      } 
      
      if (isset($_POST['book_appointment'])) {
        error_log("=== STARTING BOOKING PROCESS ===");
        
        // Validate all required fields are present
        $required_fields = ['clinic_id', 'doctor_id', 'diagnosis_id', 'type_id', 'day', 'slot'];
        $missing_fields = [];
        
        foreach ($required_fields as $field) {
            if (empty($_POST[$field])) {
                $missing_fields[] = $field;
                error_log("Missing required field: $field");
            }
        }
        
        if (!empty($missing_fields)) {
            $error = "Missing required fields: " . implode(', ', $missing_fields);
            error_log($error);
        } else {
            // Booking logic
            $clinic_id = $_POST['clinic_id'];
            $doctor_id = $_POST['doctor_id'];
            $diagnosis_id = $_POST['diagnosis_id'];
            $type_id = $_POST['type_id'];
            $day = $_POST['day'];
            $slot = $_POST['slot'];
            
            error_log("Attempting to book appointment with:");
            error_log("- Clinic ID: $clinic_id");
            error_log("- Doctor ID: $doctor_id");
            error_log("- Diagnosis ID: $diagnosis_id");
            error_log("- Type ID: $type_id");
            error_log("- Day: $day");
            error_log("- Slot: $slot");
            error_log("- User ID: $user_id");

            // Calculate end time based on diagnosis duration
            try {
                $stmt = $dbh->prepare("SELECT duration_minutes FROM wecare.diagnosis WHERE diagnosis_id = ?");
                $stmt->execute([$diagnosis_id]);
                $duration = $stmt->fetchColumn();
                
                if (!$duration) {
                    $error = "Invalid diagnosis duration";
                    error_log("Error: $error");
                } else {
                    error_log("Duration minutes: $duration");
                    $end_time = date('H:i:s', strtotime("+$duration minutes", strtotime($slot)));
                    error_log("Calculated end time: $end_time");
                    
                    $appointment_date = date('Y-m-d', strtotime("next $day"));
                    error_log("Appointment date: $appointment_date");

                    // Check for duplicate appointment
                    $stmt = $dbh->prepare("
                        SELECT COUNT(*) 
                        FROM wecare.appointments 
                        WHERE doctor_id = ? 
                        AND appointment_date = ? 
                        AND start_time = ?
                    ");
                    $stmt->execute([$doctor_id, $appointment_date, $slot]);
                    $existing_count = $stmt->fetchColumn();
                    
                    if ($existing_count > 0) {
                        $error = "This time slot is no longer available. Please choose another time.";
                        error_log("Error: Time slot already booked");
                    } else {
                        try {
                            $stmt = $dbh->prepare("
                                INSERT INTO wecare.appointments (
                                    patient_id, clinic_id, doctor_id, diagnosis_id, type_id,
                                    appointment_date, start_time, end_time, status
                                ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending')
                            ");
                            
                            error_log("Preparing to execute booking query");
                            $success = $stmt->execute([
                                $user_id, $clinic_id, $doctor_id, $diagnosis_id, $type_id, 
                                $appointment_date, $slot, $end_time
                            ]);

                            if ($success) {
                                $rows_affected = $stmt->rowCount();
                                error_log("Booking successful. Rows affected: $rows_affected");
                                
                                // Get the last insert ID for confirmation
                                $appointment_id = $dbh->lastInsertId();
                                error_log("New appointment ID: $appointment_id");
                                
                                header("Location: Homepage.php");
                                exit();
                            } else {
                                $error = "Failed to book appointment. Please try again.";
                                error_log("Booking failed - no rows affected");
                                
                                // Get PDO error info
                                $errorInfo = $stmt->errorInfo();
                                error_log("PDO Error: " . print_r($errorInfo, true));
                            }
                        } catch (PDOException $e) {
                            $error = "Database error: " . $e->getMessage();
                            error_log("Database exception during booking: " . $e->getMessage());
                            error_log("SQL State: " . $e->getCode());
                            error_log("Error Info: " . print_r($dbh->errorInfo(), true));
                        }
                    }
                }
            } catch (PDOException $e) {
                $error = "Error calculating appointment duration: " . $e->getMessage();
                error_log("Duration calculation error: " . $e->getMessage());
            }
        }
        error_log("=== BOOKING PROCESS COMPLETED ===");
    }
  }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>WeCare - Booking Appointment</title>
  <link rel="icon" href="images/logo_site.png">
  <link rel="stylesheet" href="style.css" />
  <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@400;600&display=swap" rel="stylesheet">
  <style>



.booking-section {
  display: flex;
  flex-direction: column; /* Stack type and day vertically */
  gap: 1rem; /* Space between type and day sections */
  flex: 1;
  margin-bottom: 2rem;
  margin-top: 2rem; /* Space above the booking section */
}

/* Specific styling for the type and day sections */
.options-container, .days {
  display: flex;
  gap: 1rem;
  flex-wrap: wrap;
}

/* Adjust day styling to match your design */
.day {
  padding: 1.5rem 1rem;
  text-align: center;
  min-width: 80px;
}

    .slot-container {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
      margin-top: 2rem; /* Added space above slots */
    }
    .slot {
      border: 1px solid #ccc;
      padding: 1rem;
      border-radius: 0.5rem;
      cursor: pointer;
      transition: all 0.3s ease;
      min-width: 120px;
      text-align: center;
    }
    .slot:hover {
      background-color: #f0f0f0;
    }
    .slot.active {
      background-color: #6D75FF;
      color: white;
      border-color: transparent;
    }
    .slot-time {
      font-weight: bold;
      display: block;
    }
    .slot-duration {
      font-size: 0.8rem;
      color: inherit;
      display: block;
    }
    .active .slot-duration {
      color: rgba(255,255,255,0.8);
    }

    .Bookingpage {
      width: 1038px;
      margin: 5rem auto;
      padding: 2rem;
      display: flex;
      flex-direction: column;
      gap: 2rem;
    }

    .Bookingpage h3 {
      font-weight: 600;
      font-size: 1.1rem;
      margin-bottom: 0.5rem;
    }

    .card {
      border: 1px solid #aaa;
      border-radius: 1rem;
      padding: 2rem;
    }

    .form-group {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
    }

    .form-group div {
      flex: 1;
      min-width: 250px;
    }

    .form-group label {
      font-size: 0.9rem;
      margin-bottom: 0.3rem;
      display: block;
    }

    .form-group input, .form-group select {
      width: 100%;
      padding: 0.8rem 1rem;
      border-radius: 1rem;
      border: 1px solid #aaa;
      font-size: 1rem;
    }

    .selection-row {
      display: flex;
      flex-wrap: wrap;
      gap: 2rem;
      width: 100%;
    }

    .selection-section {
      flex: 1;
      min-width: 250px;
      background: #fff;
      border-radius: 1rem;
      padding: 2rem;
      border: 1px solid #aaa;
    }

    .selection-section h3 {
      font-weight: 600;
      font-size: 1.1rem;
      margin-bottom: 1.5rem;
    }

    .clinic-options, .doctor-options {
      display: flex;
      flex-direction: column;
      gap: 1rem;
    }

    .clinic, .doctor {
      background-color: #fff;
      color: black;
      padding: 2rem;
      border-radius: 2rem;
      text-align: center;
      font-weight: 600;
      border: 1px solid #ccc;
      cursor: pointer;
      transition: all 0.3s ease;
    }

    .clinic:hover, .doctor:hover {
      transform: translateY(-2px);
      box-shadow: 0 4px 8px rgba(0,0,0,0.1);
    }

    .clinic.active, .doctor.active {
      background-color: #6D75FF;
      color: white;
      border: none;
      box-shadow: 0 0 10px rgba(109, 117, 255, 0.4);
    }

    .doctor-info {
      font-size: 0.9rem;
      font-weight: normal;
      margin-top: 0.5rem;
      color: inherit;
    }

    .option, .slot, .day {
      border: 1px solid #ccc;
      padding: 0.8rem 1.6rem;
      border-radius: 2rem;
      cursor: pointer;
      font-weight: 500;
      transition: all 0.3s ease;
    }

    .day {
      padding: 1.5rem 1rem;
      text-align: center;
      min-width: 80px;
    }

    .option.active, .slot.active, .day.active {
      background-color: #6D75FF;
      color: white;
      border-color: transparent;
    }

    .submit-btn {
      background-color: #6D75FF;
      color: white;
      border: none;
      padding: 1rem 2.5rem;
      border-radius: 2rem;
      font-size: 1rem;
      cursor: pointer;
      font-weight: 500;
      margin-top: 2rem;
      width: 100%;
    }

    input[type="radio"] {
      display: none;
    }

    .error-message {
      color: #ff3333;
      padding: 1rem;
      background-color: #ffeeee;
      border-radius: 0.5rem;
      margin-bottom: 1rem;
      text-align: center;
    }


 

  </style>
</head>
<body>
<header>
    <div class="logo">
        <img src="images/logo.svg" alt="WeCare" style="max-width: 100px;">
    </div>
    <nav>
    <ul class="nav-menu">
      <li><a href="Homepage.php">HOME</a></li>
      <li class="active"><a href="Booking.php">APPOINTMENT</a></li>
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

<main class="Bookingpage">
  
<?php if (isset($error)): ?>
        <div class="error-message"><?php echo htmlspecialchars($error); ?></div>
    <?php endif; ?>
    
    <h3>Your details</h3>
    <div class="card">
      <div class="form-group">
        <div>
          <label>Patient name</label>
          <input type="text" value="<?php echo htmlspecialchars($user_name); ?>" readonly />
        </div>
        <div>
          <label>E-Mail</label>
          <input type="email" value="<?php echo htmlspecialchars($user_email); ?>" readonly />
        </div>
        <div>
          <label>Diagnosis</label>
          <form method="post" id="diagnosis-form">
            <select name="diagnosis_id" onchange="this.form.submit()" required>
              <option value="">Select a diagnosis</option>
              <?php foreach ($diagnoses as $diagnosis): ?>
                <option value="<?php echo $diagnosis['diagnosis_id']; ?>" 
                  <?php if ($selected_diagnosis == $diagnosis['diagnosis_id']) echo 'selected'; ?>>
                  <?php echo htmlspecialchars($diagnosis['name']); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </form>
        </div>
      </div>
    </div>

    <?php if ($selected_diagnosis): ?>
    <form method="post" id="main-form">
      <input type="hidden" name="diagnosis_id" value="<?php echo $selected_diagnosis; ?>">
      
      <div class="selection-row">
        <?php if (!empty($clinics)): ?>
        <div class="selection-section">
          <h3>Clinic Locations</h3>
          <div class="clinic-options">
            <?php foreach ($clinics as $clinic): ?>
              <label class="clinic <?php if ($selected_clinic == $clinic['clinic_id']) echo 'active'; ?>">
                <input type="radio" name="clinic_id" value="<?php echo $clinic['clinic_id']; ?>" 
                  <?php if ($selected_clinic == $clinic['clinic_id']) echo 'checked'; ?> 
                  onchange="document.getElementById('main-form').submit()">
                <strong><?php echo htmlspecialchars($clinic['name']); ?></strong><br />
                <?php echo htmlspecialchars($clinic['address']); ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <?php if ($selected_clinic && !empty($doctors)): ?>
        <div class="selection-section">
          <h3>Select Doctor</h3>
          <div class="doctor-options">
            <?php foreach ($doctors as $doctor): ?>
              <label class="doctor <?php if ($selected_doctor == $doctor['doctor_id']) echo 'active'; ?>">
                <input type="radio" name="doctor_id" value="<?php echo $doctor['doctor_id']; ?>" 
                  <?php if ($selected_doctor == $doctor['doctor_id']) echo 'checked'; ?> 
                  onchange="document.getElementById('main-form').submit()">
                <strong><?php echo htmlspecialchars($doctor['name']); ?></strong>
                <div class="doctor-info">Specialization: <?php echo htmlspecialchars($doctor['specialization'] ?? 'General'); ?></div>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>

      <?php if ($selected_doctor && $selected_clinic): ?>
      <div class="booking-container">
        <?php if (!empty($appointment_types)): ?>
        <div class="booking-section">
          <h3>Appointment Type</h3>
          <div class="options-container">
            <?php foreach ($appointment_types as $type): ?>
              <label class="option <?php if ($selected_type == $type['type_id']) echo 'active'; ?>">
                <input type="radio" name="type_id" value="<?php echo $type['type_id']; ?>" 
                  <?php if ($selected_type == $type['type_id']) echo 'checked'; ?> 
                  onchange="document.getElementById('main-form').submit()">
                <?php echo htmlspecialchars($type['name']); ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>

        <?php if (!empty($days)): ?>
        <div class="booking-section">
          <h3>Booking Day</h3>
          <div class="days">
            <?php foreach ($days as $day): ?>
              <label class="day <?php if ($selected_day == strtolower($day)) echo 'active'; ?>">
                <input type="radio" name="day" value="<?php echo strtolower($day); ?>" 
                  <?php if ($selected_day == strtolower($day)) echo 'checked'; ?> 
                  onchange="document.getElementById('main-form').submit()">
                <?php echo $day; ?>
              </label>
            <?php endforeach; ?>
          </div>
        </div>
        <?php endif; ?>
      </div>

<!-- In the PHP section, no changes needed to the backend logic -->

<!-- In the HTML section, modify the slot container part: -->
  <?php if ($selected_day): ?>
<div class="selection-section">
    <h3>Available Slots For Next week (Duration: <?php echo $duration_minutes; ?> minutes)</h3>
    <div class="slot-container">
        <?php if (!empty($available_slots)): ?>
            <?php foreach ($available_slots as $slot): ?>
                <label class="slot <?php if ($selected_slot == $slot['start']) echo 'active'; ?>">
                    <input type="radio" name="slot" value="<?php echo $slot['start']; ?>" 
                        <?php if ($selected_slot == $slot['start']) echo 'checked'; ?>
                        onchange="document.getElementById('main-form').submit()">
                    <span class="slot-time"><?php echo $slot['display_start']; ?></span>
                    <span class="slot-duration">to <?php echo $slot['display_end']; ?></span>
                </label>
            <?php endforeach; ?>

        <?php else: ?>
            <p>No available slots for this day. Please choose another day.</p>
        <?php endif; ?>
    </div>
</div>

<?php if ($selected_slot): ?>
                <div class="booking-confirmation">
                    <button type="submit" name="book_appointment" class="submit-btn">Book an appointment</button>
                </div>
            <?php endif; ?>

<?php endif; ?>
      <?php endif; ?>
    </form>
    <?php endif; ?>
</main>

<footer>
    <div class="footer-columns">
      <div class="column">
        <img src="images/logo.svg" alt="WeCare" style="max-width: 100px;" /><br />
        <p>At WeCare, your health comes first. We make it easy to find trusted clinics and book appointments — all in one place.</p>
      </div>
      <div class="column">
        <h4>COMPANY</h4>
        <p><a href="./Homepage.php">HOME</a></p>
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

<script>
    document.addEventListener('DOMContentLoaded', function() {
        // User dropdown functionality
        const dropdownButton = document.querySelector('.user-dropdown .logged-in');
        if (dropdownButton) {
            dropdownButton.addEventListener('click', function() {
                document.querySelector('.dropdown-menu').classList.toggle('show');
            });
        }

        // Close dropdown when clicking outside
        window.addEventListener('click', function(e) {
            if (!e.target.matches('.logged-in') && !e.target.matches('.dropdown-arrow')) {
                const dropdowns = document.querySelectorAll('.dropdown-menu');
                dropdowns.forEach(dropdown => {
                    if (dropdown.classList.contains('show')) {
                        dropdown.classList.remove('show');
                    }
                });
            }
        });
        
        // Debugging - log all form data before submission
        const mainForm = document.getElementById('main-form');
        if (mainForm) {
            mainForm.addEventListener('submit', function(e) {
                if (e.submitter && e.submitter.name === 'book_appointment') {
                    const formData = new FormData(mainForm);
                    console.log("Form data being submitted:", Object.fromEntries(formData.entries()));
                }
            });
        }
    });
</script>

</body>
</html>