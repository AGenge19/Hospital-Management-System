<?php
session_start();
require_once '../dbCon.php';

if (!isset($_SESSION['userID']) || $_SESSION['role'] !== 'patient') {
    header('Location: ...HTML5Froms/Login.html');
    exit();
}

if ($_SESSION['REQUEST_METHOD'] === 'POST') {

$doctorId = filter_input(INPUT_POST, 'doctorId', FILTER_SANITIZE_NUMBER_INT);
$apptDate = filter_input(INPUT_POST, 'apptDate', FILTER_SANITIZE_SPECIAL_CHARS);
$apptTime = filter_input(INPUT_POST, 'apptTime', FILTER_SANITIZE_SPECIAL_CHARS);
$notes = filter_input(INPUT_POST, 'notes', FILTER_SANITIZE_SPECIAL_CHARS);

$apptDatetime = $apptDate . ' ' . $apptTime . ':00';

$stmt = $pdo->prepare("SELECT patientId FROM Patient WHERE userOd = :userId");
$stmt-> execute([':userId' = $_SESSION['userId']]);
$patient = $stmt->fetch(PDO::FETCH_ASSOC);

&stmt = $pdo->prepare( "INSERT INTO Appointment (patientId, doctorId, apptDate, statud, notes)
                        VALUES (:patientId, :doctorId, apptDate, 'rquested' :notes)"
);
$stmt->execute([
    ':patientId' => $pateint['patientId'],
    ':doctorId' => doctorId,
    ':apptDate' => $apptDatetime,
    ':notes' => $notes,
]);

$_SESSION['Ssuccess'] = "appointment booked successfully";
header('Location: ../HTML%Forms/patient_dashboard.html');
exit();

}

?>