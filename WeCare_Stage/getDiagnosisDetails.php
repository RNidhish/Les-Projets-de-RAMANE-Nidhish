<?php
session_start();
include('Db_connection.php');

if (isset($_POST['diagnosis_id'])) {
    $diagnosisId = $_POST['diagnosis_id'];
    var_dump($diagnosisId); // Debugging line

    try {
        // Fetch diagnosis details
        $stmt = $dbh->prepare("SELECT * FROM wecare.diagnosis WHERE diagnosis_id = :diagnosis_id");
        $stmt->execute([':diagnosis_id' => $diagnosisId]);
        $diagnosis = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($diagnosis) {
            // Fetch clinicians associated with the diagnosis
            $stmtClinicians = $dbh->prepare("
                SELECT u.name FROM wecare.users u
                JOIN wecare.doctor_specializations ds ON u.user_id = ds.doctor_id
                WHERE ds.diagnosis_id = :diagnosis_id
            ");
            $stmtClinicians->execute([':diagnosis_id' => $diagnosisId]);
            $clinicians = $stmtClinicians->fetchAll(PDO::FETCH_COLUMN);

            // Prepare response
            $response = [
                'diagnosis_name' => $diagnosis['name'],
                'description' => $diagnosis['description'],
                'duration_minutes' => $diagnosis['duration_minutes'],
                'clinicians' => $clinicians,
                'created_by' => $diagnosis['created_by'],
                'created_at' => $diagnosis['created_at']
            ];

            echo json_encode($response);
        } else {
            echo json_encode(['error' => 'Diagnosis not found']);
        }
    } catch (Exception $e) {
        echo json_encode(['error' => 'Error fetching details: ' . $e->getMessage()]);
    }
}
?>
