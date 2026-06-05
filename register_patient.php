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

//gwetting data from inputs
$name = $_POST['Name'];
$age = $_POST['Age'];
$gender = $_POST['Gender'];
$contact = $_POST['Mobile-Number'];
$address = $_POST['Address'];

//mobile number validation
if(!preg_match("/^07[0-9]{8}$/", $contact)){
    header("Location:patient.php?error=Mobile-Number");
    exit;
}

//insert into patient table
$sql = "INSERT INTO patients(name, age, phone, gender, address) VALUES('$name', $age, '$contact', '$gender', '$address')";

//checking if data passed
if ($conn->query($sql) === TRUE) {
    header("Location: patient.php?success=1");
    exit;
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>