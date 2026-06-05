<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = intval($_GET['id']); // safety

$conn->begin_transaction();

try {

    // delete child records FIRST
    $conn->query("DELETE FROM admissions WHERE patient_id = $id");
    $conn->query("DELETE FROM billing WHERE patient_id = $id");
    $conn->query("DELETE FROM appointments WHERE patient_id = $id");
    $conn->query("DELETE FROM lab_reports WHERE patient_id = $id");

    // then delete patient
    $conn->query("DELETE FROM patients WHERE patient_id = $id");

    $conn->commit();

    header("Location: view-patients.php?deleted=1");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    echo "Delete failed: " . $e->getMessage();
}

$conn->close();
?>