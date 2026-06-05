<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$sql = "DELETE FROM appointments WHERE appoinment_id = $id";

if($conn->query($sql)== TRUE){
    header("Location: view-appoinments.php?");
}else{
    echo "Error deleting record";
}

$conn->close();
?>