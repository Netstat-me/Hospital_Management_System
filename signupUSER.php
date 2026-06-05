<?php

// Database connection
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
$patient = $_POST['P_name'];
$pass = $_POST['password'];
$utype = $_POST['user'];

// profile picture UPLOAD safely
if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) {

    $filename = $_FILES['image']['name'];
    $tempname = $_FILES['image']['tmp_name'];
    $folder = "profile_pic/" . $filename;

    if (move_uploaded_file($tempname, $folder)) {
        $img = $filename;
    } else {
        $img = NULL;
    }

} else {
    $img = NULL;
}

//geting patient ID
$patsql = "SELECT * FROM patients WHERE name = '$patient'";
$result = $conn->query($patsql);

if($result && $result->num_rows > 0){
    while ($row = $result->fetch_assoc()) {
        $patientID = $row['patient_id'];
    }
}

//  HASH PASSWORD
$hashedPassword = password_hash($pass, PASSWORD_DEFAULT); 

// PREPARED STATEMENT - safe for insert sensetive data
$sql = "INSERT INTO p_users (profile_image, patient_id, patient_name, password, user_type) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);


$stmt->bind_param("sssss", $img, $patientID, $patient, $hashedPassword, $utype);

// execute
if ($stmt->execute()) {
    header("Location: login.php?success=1");
    exit;
} else {
    echo "Error: " . $stmt->error;
}

$conn->close();

?>