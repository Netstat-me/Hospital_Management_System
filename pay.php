<?php

//Database Connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn  = new mysqli($servername, $username, $password, $database);

//checking the connection
if ($conn -> connect_error){
    die("Connection failed: " . $conn->connect_error);
}


//getting data from inputs
$patientID = $_POST['patientID'];
$amount = $_POST['total-amount'];
$status = $_POST['bill-status'];
$p_method = $_POST['payment-method'];

//getting patient name
$patient = "SELECT * FROM patients WHERE patient_id = '$patientID'";
$result = $conn->query($patient);

if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $patientname = $row['name'];
    }
}

//insert into patient table
$sql = "INSERT INTO billing(patient_id, patient_name, total_amount_Rs, bill_status, payment_method) 
        VALUES('$patientID', '$patientname', '$amount', '$status', '$p_method')";


//checking if data passed
if ($conn->query($sql) === TRUE) {
     header("Location: payment.php?success=1");
    exit;
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>