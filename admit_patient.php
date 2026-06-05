<?php

// Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$patients = $_POST['patientID'];
$room = $_POST['Room-number'];
$admit = $_POST['Admit-date'];
$discharge = $_POST['0000-00-00'];

//getting patient name 
$sql = "SELECT * FROM patients WHERE patient_id = '$patients'";
$result = $conn->query($sql);

if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $patientname = $row['name'];
    }
}

// Start transaction
$conn->begin_transaction();

try {

    // Insert into admissions
    $insert = "INSERT INTO admissions (patient_id, patient_name, room_number, admit_date, discharge_date)
               VALUES ('$patients', '$patientname', '$room', '$admit', '$discharge')";

    if (!$conn->query($insert)) {
        throw new Exception("Insert failed");
    }

    //  Update room status
    $update = "UPDATE rooms 
               SET status = 'not available' 
               WHERE room_number = '$room'";

    if (!$conn->query($update)) {
        throw new Exception("Room update failed");
    }

    // Commit if both successful
    $conn->commit();

    header("Location: admission.php?success=1");
    exit;

} catch (Exception $e) {

    // If error → rollback everything
    $conn->rollback();
    echo "Transaction Failed: " . $e->getMessage();
}

$conn->close();
?>