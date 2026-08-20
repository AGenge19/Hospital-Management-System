<?php
session_start();
require_once '../dbCon.php';

$stmt = $pdo->prepare(query: "DELETE FROM appointment WHERE patientId : patientId");
$stmt->execute(params: ["patientId" => "1"]);

echo "Appointment deleted from Appointments.";


?>