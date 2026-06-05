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
    $conn->query("DELETE FROM appointments WHERE doc_id = $id");

    // then delete patient
    $conn->query("DELETE FROM doctors WHERE doc_id = $id");

    $conn->commit();

    header("Location: view-doctors.php?deleted=1");
    exit;

} catch (Exception $e) {
    $conn->rollback();
    echo "Delete failed: " . $e->getMessage();
}

$conn->close();
?>