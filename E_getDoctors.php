<?php

$server_name = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($server_name, $username, $password, $database);

if($conn->connect_error){
    die("connection failed! try again" . $conn->connect_error);
}

$sql = "SELECT * FROM doctors";
$result = $conn->query($sql);

$total_doctors = [];

while ($row = $result->fetch_assoc()) {
    $total_doctors = $row;
}

//convert to jason
echo json_encode($total_doctors);

?>