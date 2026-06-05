<?php
//database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername, $username, $password, $database);

if($conn->connect_error){
    die("connection failed: " . $conn->connect_error);
}

$id = $_GET['id'];

$sql = "DELETE FROM billing WHERE bill_id = $id";

if($conn->query($sql)== TRUE){
    header("Location: payment_history.php?");
}else{
    echo "Error deleting record";
}

$conn->close();
?>