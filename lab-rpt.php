<?php
//Databse Connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername, $username, $password, $database);

//check connection
if($conn -> connect_error){
    die("Connection failed: " . $conn->connect_error);
}

//getting data from inputs
$patients = $_POST['patientID'];
$rp_type = $_POST['report-type'];
$result = $_POST['result'];
$date = $_POST['generated-date'];

//getting patient name

$patient = "SELECT * FROM patients WHERE patient_id = '$patients'";
$sqlresult = $conn->query($patient);

if($sqlresult && $sqlresult->num_rows > 0){
    while($row = $sqlresult->fetch_assoc()){
        $patientname = $row['name'];
    }
}

//insert into lab report table
$sql = "INSERT INTO lab_reports(patient_id, patient_name, test_type, result, report_date) 
        VALUES($patients, '$patientname', '$rp_type', '$result', '$date')";

//checking if data passed
if ($conn->query($sql) === TRUE) {
    header("Location:lab_reports.php?success=1");
    exit;
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>