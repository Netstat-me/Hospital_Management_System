<?php
session_start();

$conn = new mysqli("localhost", "root", "", "my_hospital");

if ($conn->connect_error) {
    die("Connection failed");
}

// get inputs safely
$type = $_POST['usertype'];
$password = $_POST['password'];

if ($type == "admin") {

    // ADMIN LOGIN
    $username = $_POST['username'];

    $sql = "SELECT * FROM admin_users WHERE user_name=? AND user_type=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $username, $type); // check credentials

} else {

    // PATIENT LOGIN
    $patientID = $_POST['P_ID'];

    $sql = "SELECT * FROM p_users WHERE patient_id=? AND user_type=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ss", $patientID, $type);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {

    $row = $result->fetch_assoc();

    if (password_verify($password, $row['password'])) {

        // SESSION VARIABLES
        $_SESSION['user_type'] = $type;

        if ($type == "admin") {

            $_SESSION['admin_id'] = $row['user_id'];

            header("Location: dashboard.php");

        } else {

            $_SESSION['patient_id'] = $row['patient_id'];

            header("Location: E_patients.php");
        }

        exit;

    } else {
        echo "Invalid password!";
    }

} else {
    echo "User not found!";
}
?>