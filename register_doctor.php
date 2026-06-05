<?php

//Database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// getting data from inputs

$fname = $_POST['Name'];
$gender = $_POST['Gender'];
$contact = $_POST['Mobile-Number'];
$specs = $_POST['Specialization'];

//mobile number validation
if(!preg_match("/^07[0-9]{8}$/", $contact)){
    header("Location:doctors.php?error=Mobile-Number");
    exit;
}

//DR word validation
if(!preg_match("/^Dr\.\s.+$/", $fname)){
    header("Location:doctors.php?error=Name");
    exit;
}

//insert into doctor table
$sql = "INSERT INTO doctors (name, gender, phone, specialization) VALUES('$fname', '$gender', '$contact', '$specs')";

//checking if data passed
if ($conn->query($sql) === TRUE) {
    header("Location: doctors.php?success=1");
    exit;
} else {
    echo "Error: " . $conn->error;
}

$conn->close();

?>