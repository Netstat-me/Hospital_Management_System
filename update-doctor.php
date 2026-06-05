<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername,$username,$password,$database);

if($conn->connect_error){
    die("Connection failed: ".$conn->connect_error);
}

$id = $_GET['id'];

$sql = "SELECT * FROM doctors WHERE doc_id=$id";
$result = $conn->query($sql);
$row = $result->fetch_assoc();

if(isset($_POST['update'])){

$name = $_POST['name'];
$phone = $_POST['phone'];
$gender = $_POST['gender'];
$specialization = $_POST['specialization'];

$update = "UPDATE doctors 
SET name='$name', phone='$phone', gender='$gender', specialization='$specialization'
WHERE doc_id=$id";

if ($conn->query($update) === TRUE) {
    header("Location: view-doctors.php?success=1");
    exit;
} else {
    echo "Error: " . $conn->error;
}

$conn->close();
}

?>

<!DOCTYPE html>
<html>
<head>

<title>AEGIS HOSPITALS</title>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

<style>

*{
margin:0;
padding:0;
box-sizing:border-box;
font-family:"Segoe UI",sans-serif;
}

body{
background:#f4f6f9;
display:flex;
justify-content:center;
align-items:center;
height:100vh;
}

.container{
width:420px;
background:white;
padding:35px;
border-radius:20px;
box-shadow:0 5px 20px rgba(0,0,0,0.08);
border-left:4px solid #ffcc00;
}

.container h2{
color:#002147;
margin-bottom:25px;
display:flex;
align-items:center;
gap:10px;
}

.form-group{
margin-bottom:18px;
}

label{
font-weight:600;
color:#002147;
display:block;
margin-bottom:6px;
}

input,select{
width:100%;
padding:10px;
border-radius:10px;
border:1px solid #ccc;
font-size:14px;
}

input:focus,select:focus{
outline:none;
border-color:#002147;
box-shadow:0 0 6px rgba(0,33,71,0.2);
}

.update-btn{
width:100%;
padding:12px;
background:#002147;
color:white;
border:none;
border-radius:12px;
font-size:15px;
font-weight:bold;
cursor:pointer;
transition:0.3s;
}

.update-btn:hover{
background:#ffcc00;
color:#002147;
}

.back-link{
display:block;
margin-top:15px;
text-align:center;
text-decoration:none;
color:#002147;
font-weight:bold;
}

.back-link:hover{
text-decoration:underline;
}

</style>

</head>

<body>

<div class="container">

<h2><i class="fas fa-user-md"></i> Update Doctor</h2>

<form method="POST">

<div class="form-group">
<label>Doctor Name</label>
<input type="text" name="name" value="<?= $row['name'] ?>" required>
</div>

<div class="form-group">
<label>Gender</label>
<select name="gender">
<option value="Male" <?= $row['gender']=="Male"?"selected":"" ?>>Male</option>
<option value="Female" <?= $row['gender']=="Female"?"selected":"" ?>>Female</option>
</select>
</div>

<div class="form-group">
<label>Phone Number</label>
<input type="text" name="phone" value="<?= $row['phone'] ?>" required>
</div>

<div class="form-group">
<label>Specialization</label>
<input type="text" name="specialization" value="<?= $row['specialization'] ?>" required>
</div>

<button type="submit" name="update" class="update-btn">
<i class="fas fa-save"></i> Update Doctor
</button>

</form>

<a href="view-doctors.php" class="back-link">
<i class="fas fa-arrow-left"></i> Back to Doctor List
</a>

</div>

</body>
</html>