<?php
session_start();
include('Db_connection.php');

function getAllDiagnosis(): array {
  global $dbh;
  
  $query = "
      SELECT 
          d.diagnosis_id, 
          d.name AS diagnosis_name, 
          d.description,
          d.duration_minutes,
          d.created_at, 
          u.name AS author_name, 
          u.role AS author_role,
          array_agg(ds.doctor_id) AS doctor_ids,
          array_agg(du.name) AS doctor_names
      FROM wecare.diagnosis d
      LEFT JOIN wecare.users u ON d.created_by = u.user_id
      LEFT JOIN wecare.doctor_specializations ds ON d.diagnosis_id = ds.diagnosis_id
      LEFT JOIN wecare.users du ON ds.doctor_id = du.user_id
      GROUP BY d.diagnosis_id, u.name, u.role
      ORDER BY d.created_at DESC
  ";

  $stmt = $dbh->prepare($query);
  $stmt->execute();
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$diagnosisRecords = getAllDiagnosis();

function getAppointmentTypes() {
  global $dbh;
  $appointmentTypes = [];
  
  $sql = "SELECT at.type_id, at.name AS type_name, at.description, at.created_at, 
                 u.name AS author_name, u.role AS author_role
          FROM wecare.appointment_types at
          JOIN wecare.users u ON at.created_by = u.user_id
          ORDER BY at.created_at DESC";
  
  $stmt = $dbh->prepare($sql);
  $stmt->execute();
  
  if ($stmt->rowCount() > 0) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
          $appointmentTypes[] = $row;
      }
  }
  
  return $appointmentTypes;
}

$appointmentTypes = getAppointmentTypes();

function getClinicLocations() {
  global $dbh;
  $clinicLocations = [];

  $sql = "SELECT 
              location_id, 
              name, 
              address, 
              city, 
              postcode,
              created_at
          FROM wecare.clinic_locations 
          ORDER BY created_at DESC";

  $stmt = $dbh->prepare($sql);
  $stmt->execute();

  if ($stmt->rowCount() > 0) {
      $clinicLocations = $stmt->fetchAll(PDO::FETCH_ASSOC);
  }

  return $clinicLocations;
}

$clinicLocations = getClinicLocations();

function getAllClinics() {
  global $dbh;

  $sql = "
      SELECT 
          c.clinic_id,
          c.name AS clinic_name,
          cl.name AS location_name,
          c.days_opened,
          c.opening_time,
          c.closing_time,
          COALESCE(array_agg(DISTINCT d.name) FILTER (WHERE d.name IS NOT NULL), '{}') AS diagnoses,
          COALESCE(array_agg(DISTINCT at.name) FILTER (WHERE at.name IS NOT NULL), '{}') AS appointment_types
      FROM wecare.clinics c
      JOIN wecare.clinic_locations cl ON c.location_id = cl.location_id
      LEFT JOIN wecare.clinic_diagnosis cd ON cd.clinic_id = c.clinic_id
      LEFT JOIN wecare.diagnosis d ON d.diagnosis_id = cd.diagnosis_id
      LEFT JOIN wecare.clinic_appointment_types cat ON cat.clinic_id = c.clinic_id
      LEFT JOIN wecare.appointment_types at ON at.type_id = cat.type_id
      GROUP BY c.clinic_id, c.name, cl.name, c.days_opened, c.opening_time, c.closing_time
      ORDER BY c.created_at DESC
  ";

  $stmt = $dbh->prepare($sql);
  $stmt->execute();

  return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

$clinics = getAllClinics();

function getAvailableDoctors() {
  global $dbh;
  $doctors = [];
  
  $sql = "SELECT 
              u.user_id, 
              u.name,
              COALESCE(array_agg(ds.diagnosis_id), '{}') as specializations
          FROM wecare.users u
          LEFT JOIN wecare.doctor_specializations ds ON u.user_id = ds.doctor_id
          WHERE u.role = 'doctor'
          GROUP BY u.user_id, u.name
          ORDER BY u.name";
  
  $stmt = $dbh->prepare($sql);
  $stmt->execute();
  
  if ($stmt->rowCount() > 0) {
      while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
          // Convert PostgreSQL array to PHP array
          $row['specializations'] = explode(',', trim($row['specializations'], '{}'));
          $doctors[] = $row;
      }
  }
  
  return $doctors;
}

$availableDoctors = getAvailableDoctors();

$tagColors = ['tag-blue', 'tag-green', 'tag-red', 'tag-purple', 'tag-orange'];
$randomClass = $tagColors[array_rand($tagColors)];

// Handle form submissions

if (isset($_POST['save_diagnosis']) && $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['diagnosis_name'])) {
    $diagnosisName = $_POST['diagnosis_name'];
    $durationMinutes = intval($_POST['duration_minutes']);
    $clinicians = $_POST['clinicians'];
    $createdBy = $_SESSION['user_id'] ?? 'user-1';
    $description = $_POST['description'] ?? null;
  
    try {
        $dbh->beginTransaction();
      
        $insertDiagnosis = $dbh->prepare("
            INSERT INTO wecare.diagnosis (name, duration_minutes, created_by, description)
            VALUES (:name, :duration_minutes, :created_by, :description)
            RETURNING diagnosis_id
        ");
        $insertDiagnosis->execute([
            ':name' => $diagnosisName,
            ':duration_minutes' => $durationMinutes,
            ':created_by' => $createdBy,
            ':description' => $description
        ]);
  
        $newDiagnosis = $insertDiagnosis->fetch(PDO::FETCH_ASSOC);
        $diagnosisId = $newDiagnosis['diagnosis_id'];
  
        $assignClinician = $dbh->prepare("
            INSERT INTO wecare.doctor_specializations (doctor_id, diagnosis_id)
            VALUES (:doctor_id, :diagnosis_id)
        ");
  
        foreach ($clinicians as $doctorId) {
            $assignClinician->execute([
                ':doctor_id' => $doctorId,
                ':diagnosis_id' => $diagnosisId
            ]);
        }
  
        $dbh->commit();
        $_SESSION['success_message'] = "Diagnosis added successfully!";
        header("Location: AdminAppointement.php");
        exit();
    } catch (Exception $e) {
        $dbh->rollBack();
        $_SESSION['error_message'] = "Error saving diagnosis: " . $e->getMessage();
        header("Location: AdminAppointement.php");
        exit();
    }
}
  
if (isset($_POST['save_appointment_type']) && $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['type_name'])) {
    $typeName = $_POST['type_name'];
    $description = $_POST['description'] ?? NULL;
    $createdBy = $_SESSION['user_id'] ?? 'user-1';
  
    try {
        $dbh->beginTransaction();
  
        $insertType = $dbh->prepare("
            INSERT INTO wecare.appointment_types (name, description, created_by)
            VALUES (:name, :description, :created_by)
        ");
        $insertType->execute([
            ':name' => $typeName,
            ':description' => $description,
            ':created_by' => $createdBy
        ]);
  
        $dbh->commit();
        $_SESSION['success_message'] = "Appointment type added successfully!";
        header("Location: AdminAppointement.php");
        exit();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Error saving appointment type: " . $e->getMessage();
        header("Location: AdminAppointement.php");
        exit();
    }
}
  
if (isset($_POST['save_clinic_location']) && $_SERVER['REQUEST_METHOD'] === 'POST' && !empty($_POST['name'])) {
    $name = $_POST['name'];
    $address = $_POST['address'];
    $city = $_POST['city'];
    $postcode = $_POST['postcode'];
    $createdBy = $_SESSION['user_id'] ?? 'user-1';
  
    try {
        $insertLocation = $dbh->prepare("
            INSERT INTO wecare.clinic_locations (name, address, city, postcode, created_by)
            VALUES (:name, :address, :city, :postcode, :created_by)
        ");
        $insertLocation->execute([
            ':name' => $name,
            ':address' => $address,
            ':city' => $city,
            ':postcode' => $postcode,
            ':created_by' => $createdBy
        ]);
  
        $_SESSION['success_message'] = "Clinic location saved successfully!";
        header("Location: AdminAppointement.php");
        exit();
    } catch (Exception $e) {
        $_SESSION['error_message'] = "Error saving clinic location: " . $e->getMessage();
        header("Location: AdminAppointement.php");
        exit();
    }
}
  
if (isset($_POST['save_clinics']) && $_SERVER['REQUEST_METHOD'] === 'POST') {
  
  try {
      $dbh->beginTransaction();
      
      if (!$dbh->inTransaction()) {
          throw new Exception("Failed to start transaction");
      }

      // Get form data
      $clinic_name = $_POST['clinic_name'];
      $location_id = $_POST['location_id'];
      $days_opened = implode(',', $_POST['days_opened'] ?? []);
      $opening_time = $_POST['opening_time'];
      $closing_time = $_POST['closing_time'];
      $created_by = $_SESSION['user_id'] ?? 'user-1';
      
      // Insert clinic
      $stmt = $dbh->prepare("
          INSERT INTO wecare.clinics (name, location_id, days_opened, opening_time, closing_time, created_by) 
          VALUES (?, ?, ?, ?, ?, ?) 
          RETURNING clinic_id
      ");
      
      if (!$stmt->execute([$clinic_name, $location_id, $days_opened, $opening_time, $closing_time, $created_by])) {
          throw new Exception("Failed to insert clinic");
      }
      
      $clinic = $stmt->fetch();
      if (!$clinic) {
          throw new Exception("Failed to get clinic ID");
      }
      
      $clinic_id = $clinic['clinic_id'];
      

      // Add doctors to clinic
      if(isset($clinic_id)) {

      
        if (!empty($_POST['doctors'] )) {
            $stmt = $dbh->prepare("
                INSERT INTO wecare.clinic_doctors (clinic_id, doctor_id) 
                VALUES (?, ?)
            ");
            foreach ($_POST['doctors'] as $doctor_id) {
                if (!$stmt->execute([$clinic_id, $doctor_id])) {
                    throw new Exception("Failed to add doctor to clinic");
                }
            }
        }
        
        // Add appointment types to clinic
        if (!empty($_POST['appointment_types'])) {
            $stmt = $dbh->prepare("
                INSERT INTO wecare.clinic_appointment_types (clinic_id, type_id) 
                VALUES (?, ?)
            ");
            foreach ($_POST['appointment_types'] as $type_id) {
                if (!$stmt->execute([$clinic_id, $type_id])) {
                    throw new Exception("Failed to add appointment type to clinic");
                }
            }
        }
        
        // Add diagnosis types to clinic
        if (!empty($_POST['diagnosis_types'])) {
            $stmt = $dbh->prepare("
                INSERT INTO wecare.clinic_diagnosis (clinic_id, diagnosis_id) 
                VALUES (?, ?)
            ");
            foreach ($_POST['diagnosis_types'] as $diagnosis_id) {
                if (!$stmt->execute([$clinic_id, $diagnosis_id])) {
                    throw new Exception("Failed to add diagnosis to clinic");
                }
            }
        }

      }else {
          var_dump($clinic_id);
          printf("Clinic ID is not set.");
          header("Location: Appointement.php");
          exit();

      }
      
      $dbh->commit();
      $_SESSION['success_message'] = "Clinic added successfully!";
      header("Location: AdminAppointement.php");
      exit();
  } catch (Exception $e) {
      if ($dbh->inTransaction()) {
          $dbh->rollBack();
      }
      error_log("Error saving clinic: " . $e->getMessage());
      $_SESSION['error_message'] = "Error saving clinic: " . $e->getMessage();
      header("Location: AdminAppointement.php");
      exit();
  }
}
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
    .logo img {
      width: 100px;
      height: auto;
    }
    .detail-content {
      padding: 20px;
      background: #f9f9f9;
      border-radius: 8px;
      margin-top: 15px;
    }
    .detail-row {
      display: flex;
      margin-bottom: 10px;
    }
    .detail-label {
      font-weight: 600;
      width: 150px;
      color: #555;
    }
    .detail-value {
      flex: 1;
    }
    .tag-list {
      display: flex;
      flex-wrap: wrap;
      gap: 5px;
      margin-top: 5px;
    }
    tr {
      cursor: pointer;
    }
    tr:hover {
      background-color: #f5f5f5;
    }
    select[multiple] {
      height: auto;
      min-height: 100px;
    }
    .days-list {
      display: flex;
      flex-wrap: wrap;
      gap: 10px;
      margin-top: 5px;
    }
    .day-tag {
      padding: 3px 8px;
      background: #e0e0e0;
      border-radius: 4px;
      font-size: 0.8em;
    }

    .modal-overlay {
  position: fixed;
  top: 0;
  left: 0;
  width: 100vw;
  height: 100vh;
  background-color: rgba(0, 0, 0, 0.5);
  display: none; /* toggle with JS */
  justify-content: center;
  align-items: center;
  z-index: 999;
}

.modal-overlay.show {
  display: flex;
}

.modal-content {
  background-color: #fff;
  border-radius: 10px;
  padding: 2rem;
  width: 90%;
  max-width: 1000px; /* wider than typical modal for landscape effect */
  max-height: 90vh;
  overflow-y: auto;
  display: flex;
  flex-direction: column;
}

.modal-content form {
  display: grid;
  grid-template-columns: repeat(2, 1fr); /* 2 columns for landscape form layout */
  gap: 1rem;
}

.modal-content form label {
  grid-column: span 2; /* full width label for clarity */
  font-weight: bold;
  margin-top: 0.5rem;
}

.modal-content form input,
.modal-content form select,
.modal-content form .days-list {
  grid-column: span 2; /* let inputs take full row space */
}

.modal-content form .save-btn {
  grid-column: span 2;
  padding: 0.75rem 1.5rem;
  background-color: #4CAF50;
  color: white;
  border: none;
  cursor: pointer;
  border-radius: 5px;
  margin-top: 1rem;
}

.close-btn {
  position: absolute;
  top: 1rem;
  right: 1rem;
  background: transparent;
  border: none;
  font-size: 1.5rem;
  cursor: pointer;
}


  </style>
</head>
<body id="AdminAppointement">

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

  <?php if (isset($_SESSION['error_message'])): ?>
    <div class="notification error-message">
        <?php echo htmlspecialchars($_SESSION['error_message']); ?>
        <?php unset($_SESSION['error_message']); ?>
    </div>
<?php endif; ?>

<?php if (isset($_SESSION['success_message'])): ?>
    <div class="notification success-message">
        <?php echo htmlspecialchars($_SESSION['success_message']); ?>
        <?php unset($_SESSION['success_message']); ?>
    </div>
<?php endif; ?>

  <main>
    <div class="sidebar">
      <nav>
        <a href="./AdminDashboard.php" class="sidebar-item">
          <img src="images/dashboard-icon.png" alt="Dashboard Icon" />
          <span>Dashboard</span>
        </a>
        <a href="./AdminAppointement.php" class="sidebar-item active">
          <img src="images/appointment-icon.png" alt="Appointments Icon" />
          <span>Appointments</span>
        </a>
      </nav>
    </div>


    
    <div class="content">
      <!-- Diagnosis Section -->
      <section class="section">
        <div class="section-header">
          <h2>Diagnosis Records</h2>
          <button class="add-btn" id="openDiagnosisModal">
            <span>+</span> Add New
          </button>
        </div>
        <div class="table-container">
          <table id="diagnosisTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Diagnosis Type</th>
                <th>Date</th>
                <th>Author</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($diagnosisRecords)): ?>
                  <?php foreach ($diagnosisRecords as $index => $record): ?>
                      <tr data-diagnosis-id="<?= htmlspecialchars($record['diagnosis_id']) ?>">
                          <td><?= $index + 1 ?></td>
                          <td>
                              <?php $randomClass = $tagColors[array_rand($tagColors)]; ?>
                              <span class="tag <?= $randomClass ?>">
                                  <?= htmlspecialchars($record['diagnosis_name']) ?>
                              </span>
                          </td>
                          <td><?= date('d/m/Y', strtotime($record['created_at'])) ?></td>
                          <td><?= htmlspecialchars(ucfirst($record['author_role']) . " (" . $record['author_name'] . ")") ?></td>
                      </tr>
                  <?php endforeach; ?>
              <?php else: ?>
                  <tr>
                      <td colspan="4">No diagnosis records found.</td>
                  </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>

      <!-- Appointment Type Section -->
      <section class="section">
        <div class="section-header">
          <h2>Appointment Types</h2>
          <button class="add-btn" id="openAppointmentModal">
            <span>+</span> Add New
          </button>
        </div>
        <div class="table-container">
          <table id="appointmentTypeTable">
            <thead>
              <tr>
                <th>#</th>
                <th>Appointment Type</th>
                <th>Date</th>
                <th>Author</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($appointmentTypes)): ?>
                  <?php foreach ($appointmentTypes as $index => $type): ?>
                      <tr data-type-id="<?= htmlspecialchars($type['type_id']) ?>">
                          <td><?= $index + 1 ?></td>
                          <td>
                              <?php $randomClass = $tagColors[array_rand($tagColors)]; ?>
                              <span class="tag <?= $randomClass ?>">
                                  <?= htmlspecialchars($type['type_name']) ?>
                              </span>
                          </td>
                          <td><?= date('d/m/Y', strtotime($type['created_at'])) ?></td>
                          <td><?= htmlspecialchars(ucfirst($type['author_role']) . " (" . $type['author_name'] . ")") ?></td>
                      </tr>
                  <?php endforeach; ?>
              <?php else: ?>
                  <tr>
                      <td colspan="4">No appointment types found.</td>
                  </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </section>
   
      <!-- Clinic Locations Section -->
      <section class="section">
        <div class="section-header">
            <h2>Clinic Locations</h2>
            <button class="add-btn" id="openClinicModal">
                <span>+</span> Add New
            </button>
        </div>
        <div class="table-container">
            <table id="clinicLocationTable">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Clinic Name</th>
                        <th>Address</th>
                        <th>City</th>
                        <th>Post Code</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (!empty($clinicLocations)) : ?>
                        <?php foreach ($clinicLocations as $index => $clinic) : ?>
                            <tr data-location-id="<?= htmlspecialchars($clinic['location_id']) ?>">
                                <td><?= $index + 1 ?></td>
                                <td><?= htmlspecialchars($clinic['name']) ?></td>
                                <td><?= htmlspecialchars($clinic['address']) ?></td>
                                <td><?= htmlspecialchars($clinic['city']) ?></td>
                                <td><?= htmlspecialchars($clinic['postcode']) ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <tr>
                            <td colspan="5">No clinic locations found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
      </section>

      <!-- Clinics Section -->
      <section class="section">
          <div class="section-header">
              <h2>Clinics</h2>
              <button class="add-btn" id="openClinicsModal">
                  <span>+</span> Add New
              </button>
          </div>
          <div class="table-container">
              <table id="clinicsTable">
                  <thead>
                      <tr>
                          <th>#</th>
                          <th>Clinic Name</th>
                          <th>Location</th>
                          <th>Diagnosis type</th>
                          <th>Appointment type</th>
                          <th>Time</th>
                      </tr>
                  </thead>
                  <tbody>
                      <?php if (!empty($clinics)) : ?>
                          <?php foreach ($clinics as $index => $clinic) : ?>
                              <tr data-clinic-id="<?= htmlspecialchars($clinic['clinic_id']) ?>">
                                  <td><?= $index + 1 ?></td>
                                  <td><?= htmlspecialchars($clinic['clinic_name']) ?></td>
                                  <td><?= htmlspecialchars($clinic['location_name']) ?></td>
                                  <td>
                                    <?php 
                                        $diagnoses = explode(',', trim($clinic['diagnoses'], '{}'));
                                        $diagnosisId = uniqid('diag_');
                                        echo '<span>' . $diagnoses[0] . '</span>';
                                        if (count($diagnoses) > 1) {
                                            echo ' <a href="javascript:void(0);" onclick="toggleList(\'' . $diagnosisId . '\')">+ ' . (count($diagnoses) - 1) . '</a>';
                                            echo '<div id="' . $diagnosisId . '" style="display:none; font-size: 0.9em; color: #555; margin-top: 4px;">';
                                            for ($i = 1; $i < count($diagnoses); $i++) {
                                                echo htmlentities($diagnoses[$i]) . '<br>';
                                            }
                                            echo '</div>';
                                        }
                                    ?>
                                  </td>
                                  <td>
                                      <?php 
                                          $apptTypes = explode(',', trim($clinic['appointment_types'], '{}'));
                                          $apptId = uniqid('appt_');
                                          echo '<span>' . $apptTypes[0] . '</span>';
                                          if (count($apptTypes) > 1) {
                                              echo ' <a href="javascript:void(0);" onclick="toggleList(\'' . $apptId . '\')">+ ' . (count($apptTypes) - 1) . '</a>';
                                              echo '<div id="' . $apptId . '" style="display:none; font-size: 0.9em; color: #555; margin-top: 4px;">';
                                              for ($i = 1; $i < count($apptTypes); $i++) {
                                                  echo htmlentities($apptTypes[$i]) . '<br>';
                                              }
                                              echo '</div>';
                                          }
                                      ?>
                                  </td>
                                  <td>
                                      <?= date('h:iA', strtotime($clinic['opening_time'])) ?> - 
                                      <?= date('h:iA', strtotime($clinic['closing_time'])) ?>
                                  </td>
                              </tr>
                          <?php endforeach; ?>
                      <?php else : ?>
                          <tr>
                              <td colspan="6">No clinics found.</td>
                          </tr>
                      <?php endif; ?>
                  </tbody>
              </table>
          </div>
      </section>
    </div>
  </main>

  <!-- Diagnosis Modal -->
  <div id="diagnosisModal" class="modal-overlay">
    <div class="modal-content">
      <button class="close-btn" id="closeDiagnosisModal">✖</button>
      <h3>Add Diagnosis</h3>
      <form method="POST" action="AdminAppointement.php">
        <label>Diagnosis name</label>
        <input type="text" name="diagnosis_name" placeholder="Enter diagnosis name" required>

        <label>Description</label>
        <textarea name="description" placeholder="Enter description (optional)"></textarea>

        <label>Duration (minutes)</label>
        <input type="number" name="duration_minutes" value="30" min="15" step="15" required>

        <label>Select Clinicians</label>
        <select name="clinicians[]" multiple required style="height: auto;">
          <?php foreach ($availableDoctors as $doctor): ?>
              <option value="<?= $doctor['user_id'] ?>"><?= htmlspecialchars($doctor['name']) ?></option>
          <?php endforeach; ?>
        </select>

        <button type="submit" class="save-btn" name="save_diagnosis">Save</button>
      </form>
    </div>
  </div>

  <!-- Appointment Modal -->
  <div id="appointmentModal" class="modal-overlay">
    <div class="modal-content">
      <button class="close-btn" id="closeAppointmentModal">✖</button>
      <h3>Add Appointment Type</h3>
      <form method="POST" action="AdminAppointement.php">
        <label>Appointment type</label>
        <input type="text" name="type_name" placeholder="Enter appointment type" required>
        
        <label>Description</label>
        <textarea name="description" placeholder="Enter description (optional)"></textarea>
        
        <button type="submit" class="save-btn" name="save_appointment_type">Save</button>
      </form>
    </div>
  </div>

  <!-- Clinic Modal -->
  <div id="clinicModal" class="modal-overlay">
    <div class="modal-content">
      <button class="close-btn" id="closeClinicModal">✖</button>
      <h3>Add Clinic Location</h3>
      <form method="POST" action="AdminAppointement.php">
        <label>Clinic name</label>
        <input type="text" name="name" placeholder="Enter clinic name" required>
        
        <label>Address</label>
        <input type="text" name="address" placeholder="Enter address" required>
        
        <label>City</label>
        <input type="text" name="city" placeholder="Enter city" required>
        
        <label>Postcode</label>
        <input type="text" name="postcode" placeholder="Enter postcode" required>
        
        <button type="submit" class="save-btn" name="save_clinic_location">Save</button>
      </form>
    </div>
  </div>

  <!-- Clinics Modal -->
  <div id="clinicsModal" class="modal-overlay">
    <div class="modal-content">
      <button class="close-btn" id="closeClinicsModal">✖</button>
      <h3>Add Clinic</h3>
      <!-- In your clinics modal form -->
      <form method="POST" action="AdminAppointement.php">
        <label>Clinic name</label>
        <input type="text" name="clinic_name" placeholder="Enter clinic name" required>
        
        <label>Select Location</label>
        <select name="location_id" required>
          <option value="">Select location</option>
          <?php foreach ($clinicLocations as $location): ?>
            <option value="<?= htmlspecialchars($location['location_id']) ?>">
              <?= htmlspecialchars($location['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        
        <label>Days Open</label>
        <div class="days-list">
          <label><input type="checkbox" name="days_opened[]" value="mon"> Mon</label>
          <label><input type="checkbox" name="days_opened[]" value="tue"> Tue</label>
          <label><input type="checkbox" name="days_opened[]" value="wed"> Wed</label>
          <label><input type="checkbox" name="days_opened[]" value="thu"> Thu</label>
          <label><input type="checkbox" name="days_opened[]" value="fri"> Fri</label>
          <label><input type="checkbox" name="days_opened[]" value="sat"> Sat</label>
          <label><input type="checkbox" name="days_opened[]" value="sun"> Sun</label>
        </div>
        
        <label>Opening Time</label>
        <input type="time" name="opening_time" required>
        
        <label>Closing Time</label>
        <input type="time" name="closing_time" required>
        
        <label>Select Diagnosis Types</label>
        <select name="diagnosis_types[]" id="diagnosisSelect" multiple style="height: auto;" required onchange="updateDoctorsList()">
          <?php foreach ($diagnosisRecords as $diagnosis): ?>
            <option value="<?= htmlspecialchars($diagnosis['diagnosis_id']) ?>">
              <?= htmlspecialchars($diagnosis['diagnosis_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        
        <label>Select Doctors</label>
        <select name="doctors[]" id="doctorsSelect" multiple style="height: auto;">
          <?php foreach ($availableDoctors as $doctor): ?>
            <option value="<?= htmlspecialchars($doctor['user_id']) ?>" 
                    data-specializations="<?= htmlspecialchars(implode(',', $doctor['specializations'])) ?>">
              <?= htmlspecialchars($doctor['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        
        <label>Select Appointment Types</label>
        <select name="appointment_types[]" multiple style="height: auto;" required>
          <?php foreach ($appointmentTypes as $type): ?>
            <option value="<?= htmlspecialchars($type['type_id']) ?>">
              <?= htmlspecialchars($type['type_name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
        
        <button type="submit" class="save-btn" name="save_clinics">Save</button>
      </form>
    </div>
  </div>

  <script>
    // Add this function to your existing JavaScript
    function updateDoctorsList() {
      const diagnosisSelect = document.getElementById('diagnosisSelect');
      const doctorOptions = document.querySelectorAll('#doctorsSelect option');
      const selectedDiagnoses = Array.from(diagnosisSelect.selectedOptions).map(opt => opt.value);
      
      doctorOptions.forEach(option => {
        const specializations = option.dataset.specializations.split(',');
        // Show doctor if they specialize in any of the selected diagnoses
        const shouldShow = selectedDiagnoses.length === 0 || 
                         selectedDiagnoses.some(diag => specializations.includes(diag));
        option.style.display = shouldShow ? '' : 'none';
        if (!shouldShow) option.selected = false;
      });
    }

  </script>

  <!-- Detail View Modal -->
  <div id="detailModal" class="modal-overlay">
    <div class="modal-content" style="max-width: 800px;">
      <button class="close-btn" id="closeDetailModal">✖</button>
      <h3 id="detailModalTitle">Details</h3>
      <div id="detailModalContent" class="detail-content">
        <!-- Content will be loaded here -->
      </div>
    </div>
  </div>

  <script>
    // Detail View Modal
    const detailModal = document.getElementById("detailModal");
    const closeDetailBtn = document.getElementById("closeDetailModal");
    const detailModalTitle = document.getElementById("detailModalTitle");
    const detailModalContent = document.getElementById("detailModalContent");

    // Close modal
    closeDetailBtn.addEventListener("click", () => {
      detailModal.style.display = "none";
    });

    // Close when clicking outside
    window.addEventListener("click", (e) => {
      if (e.target === detailModal) {
        detailModal.style.display = "none";
      }
    });

    // Function to show details
    function showDetails(data, type) {
      detailModalTitle.textContent = `${type} Details`;
      let html = '';
      
      switch(type) {
        case 'Diagnosis':
        let doctorNames = [];

        if (typeof data.doctor_names === 'string') {
          try {
            // Attempt to parse JSON string
            const parsed = JSON.parse(data.doctor_names);

            if (Array.isArray(parsed)) {
              doctorNames = parsed;
            } else if (typeof parsed === 'string') {
              // Remove braces/quotes if string is like '{"Dr. Smith"}'
              doctorNames = [parsed.replace(/^{|}$/g, '').replace(/^"|"$/g, '')];
            }
          } catch {
            // Fallback: clean the string manually
            doctorNames = data.doctor_names
              .replace(/[\{\}\[\]"]/g, '') // remove braces, brackets, quotes
              .split(',')                 // split if multiple names
              .map(name => name.trim()); // clean extra spaces
          }
        } else if (Array.isArray(data.doctor_names)) {
          doctorNames = data.doctor_names;
        }

        html = `
          <div class="detail-row">
            <div class="detail-label">Name:</div>
            <div class="detail-value">${data.diagnosis_name}</div>
          </div>
          <div class="detail-row">
            <div class="detail-label">Description:</div>
            <div class="detail-value">${data.description || 'N/A'}</div>
          </div>
          <div class="detail-row">
            <div class="detail-label">Duration:</div>
            <div class="detail-value">${data.duration_minutes} minutes</div>
          </div>
          <div class="detail-row">
            <div class="detail-label">Created At:</div>
            <div class="detail-value">${new Date(data.created_at).toLocaleString()}</div>
          </div>
          <div class="detail-row">
            <div class="detail-label">Author:</div>
            <div class="detail-value">${data.author_name} (${data.author_role})</div>
          </div>
          <div class="detail-row">
            <div class="detail-label">Assigned Clinicians:</div>
            <div class="detail-value">
              <div class="tag-list">
                ${
                  doctorNames.length > 0
                    ? doctorNames.map(name => `<span class="tag tag-blue">${name}</span>`).join('')
                    : 'No clinicians assigned'
                }
              </div>
            </div>
          </div>
        `;
        break;

        case 'Appointment Type':
          html = `
            <div class="detail-row">
              <div class="detail-label">Type:</div>
              <div class="detail-value">${data.type_name}</div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Description:</div>
              <div class="detail-value">${data.description || 'N/A'}</div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Created At:</div>
              <div class="detail-value">${new Date(data.created_at).toLocaleString()}</div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Author:</div>
              <div class="detail-value">${data.author_name} (${data.author_role})</div>
            </div>
          `;
          break;
          
        case 'Clinic Location':
          html = `
            <div class="detail-row">
              <div class="detail-label">Name:</div>
              <div class="detail-value">${data.name}</div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Address:</div>
              <div class="detail-value">${data.address}</div>
            </div>
            <div class="detail-row">
              <div class="detail-label">City:</div>
              <div class="detail-value">${data.city}</div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Postcode:</div>
              <div class="detail-value">${data.postcode}</div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Created At:</div>
              <div class="detail-value">${new Date(data.created_at).toLocaleString()}</div>
            </div>
          `;
          break;
          
        case 'Clinic':
          const diagnoses = data.diagnoses.replace(/{|}/g, '').split(',');
          const appointmentTypes = data.appointment_types.replace(/{|}/g, '').split(',');
          const daysOpened = data.days_opened.split(',');
          
          html = `
            <div class="detail-row">
              <div class="detail-label">Clinic Name:</div>
              <div class="detail-value">${data.clinic_name}</div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Location:</div>
              <div class="detail-value">${data.location_name}</div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Days Open:</div>
              <div class="detail-value">
                <div class="days-list">
                  ${daysOpened.map(day => `<span class="day-tag">${day}</span>`).join('')}
                </div>
              </div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Opening Hours:</div>
              <div class="detail-value">
                ${data.opening_time} - ${data.closing_time}
              </div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Diagnosis Types:</div>
              <div class="detail-value">
                <div class="tag-list">
                  ${diagnoses.map(d => `<span class="tag tag-green">${d}</span>`).join('')}
                </div>
              </div>
            </div>
            <div class="detail-row">
              <div class="detail-label">Appointment Types:</div>
              <div class="detail-value">
                <div class="tag-list">
                  ${appointmentTypes.map(a => `<span class="tag tag-blue">${a}</span>`).join('')}
                </div>
              </div>
            </div>
          `;
          break;
      }
      
      detailModalContent.innerHTML = html;
      detailModal.style.display = "flex";
    }

    // Add click handlers to all table rows
    document.addEventListener('DOMContentLoaded', function() {
      // Diagnosis table rows
      document.querySelectorAll('#diagnosisTable tbody tr').forEach(row => {
        row.addEventListener('click', function() {
          const diagnosisId = this.getAttribute('data-diagnosis-id');
          const diagnosis = <?php echo json_encode($diagnosisRecords); ?>.find(d => d.diagnosis_id == diagnosisId);
          showDetails(diagnosis, 'Diagnosis');
        });
      });
      
      // Appointment Type table rows
      document.querySelectorAll('#appointmentTypeTable tbody tr').forEach(row => {
        row.addEventListener('click', function() {
          const typeId = this.getAttribute('data-type-id');
          const appointmentType = <?php echo json_encode($appointmentTypes); ?>.find(t => t.type_id == typeId);
          showDetails(appointmentType, 'Appointment Type');
        });
      });
      
      // Clinic Location table rows
      document.querySelectorAll('#clinicLocationTable tbody tr').forEach(row => {
        row.addEventListener('click', function() {
          const locationId = this.getAttribute('data-location-id');
          const clinicLocation = <?php echo json_encode($clinicLocations); ?>.find(l => l.location_id == locationId);
          showDetails(clinicLocation, 'Clinic Location');
        });
      });
      
      // Clinics table rows
      document.querySelectorAll('#clinicsTable tbody tr').forEach(row => {
        row.addEventListener('click', function() {
          const clinicId = this.getAttribute('data-clinic-id');
          const clinic = <?php echo json_encode($clinics); ?>.find(c => c.clinic_id == clinicId);
          showDetails(clinic, 'Clinic');
        });
      });
    });

    // Original modal toggle functions
    const openDiagnosisBtn = document.getElementById("openDiagnosisModal");
    const closeDiagnosisBtn = document.getElementById("closeDiagnosisModal");
    const diagnosisModal = document.getElementById("diagnosisModal");

    openDiagnosisBtn.addEventListener("click", () => {
      diagnosisModal.style.display = "flex";
    });

    closeDiagnosisBtn.addEventListener("click", () => {
      diagnosisModal.style.display = "none";
    });

    const openAppointmentBtn = document.getElementById("openAppointmentModal");
    const closeAppointmentBtn = document.getElementById("closeAppointmentModal");
    const appointmentModal = document.getElementById("appointmentModal");

    openAppointmentBtn.addEventListener("click", () => {
      appointmentModal.style.display = "flex";
    });

    closeAppointmentBtn.addEventListener("click", () => {
      appointmentModal.style.display = "none";
    });

    const openClinicBtn = document.getElementById("openClinicModal");
    const closeClinicBtn = document.getElementById("closeClinicModal");
    const clinicModal = document.getElementById("clinicModal");

    openClinicBtn.addEventListener("click", () => {
      clinicModal.style.display = "flex";
    });

    closeClinicBtn.addEventListener("click", () => {
      clinicModal.style.display = "none";
    });

    const openClinicsBtn = document.getElementById("openClinicsModal");
    const closeClinicsBtn = document.getElementById("closeClinicsModal");
    const clinicsModal = document.getElementById("clinicsModal");

    openClinicsBtn.addEventListener("click", () => {
      clinicsModal.style.display = "flex";
    });

    closeClinicsBtn.addEventListener("click", () => {
      clinicsModal.style.display = "none";
    });

    window.addEventListener("click", (e) => {
      if (e.target === diagnosisModal) {
        diagnosisModal.style.display = "none";
      }
      if (e.target === appointmentModal) {
        appointmentModal.style.display = "none";
      }
      if (e.target === clinicModal) {
        clinicModal.style.display = "none";
      }
      if (e.target === clinicsModal) {
        clinicsModal.style.display = "none";
      }

      if (e.target === detailModal) {
        detailModal.style.display = "none";
      }

    });

    function toggleList(id) {
      var element = document.getElementById(id);
      if (element.style.display === "none") {
        element.style.display = "block";
      } else {
        element.style.display = "none";
      }
    }
  </script>
  <script src="dropdown.js"></script>
  <script src="notifiction.js"></script>
</body>
</html>