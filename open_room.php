<?php

//database connection
$serername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername, $username, $password, $database);

if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

//getting data from inputs
$roomtype = $_POST['room-type'];
$roomstatus = $_POST['room-status'];

//insert into database
$sql = "INSERT INTO rooms(type, status) VALUES('$roomtype', '$roomstatus')";

//check if data passed
if($conn->query($sql) == TRUE){
    header("Location:room.php?success=1");
    exit;
}else{
    echo "Error: " . $conn->error;
}

$conn->close();

?>