<?php

//Database Connection
$servername = "localhost";
$usernaem = "root";
$password = "";
$database = "my_hospital";

$conn  = new mysqli($servername, $usernaem, $password, $database);

//checking the connection
if ($conn -> connect_error){
    die("Connection failed: " . $conn->connect_error);
}

//getting data from inputs
$patientID = $_POST['patientID'];
$doctorID = $_POST['doctorID'];
$date = $_POST['Date'];
$time = $_POST['Time'];

//getting patient name
$sql = "SELECT * FROM patients WHERE patient_id = '$patientID'";
$result = $conn->query($sql);

if($result && $result->num_rows > 0){
    while($row = $result->fetch_assoc()){
        $patientname = $row['name'];
    }
}

//getting doctor name
$doctors = "SELECT * FROM doctors WHERE doc_id = '$doctorID'";
$docresult = $conn->query($doctors);

if($docresult && $docresult->num_rows > 0){
    while($docrow = $docresult->fetch_assoc()){
        $doctorname = $docrow['name'];
    }
}

//insert into appointment table
$sql = "INSERT INTO appointments(patient_id, patient_name, doc_id , doctor_name, date, time) 
        VALUES('$patientID', '$patientname', '$doctorID', '$doctorname', '$date', '$time')";

//checking if data passed
if ($conn->query($sql) === TRUE) {
    header("Location:E_patients.php?success=1");
    exit;
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>