
<?php

//database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// get patients data
$users = "SELECT * FROM p_users";
$result = $conn->query($users);

?>


<!DOCTYPE html>
<html lang="EN">
    <head>
        <title>AEGIS HOSPITALS</title>
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <meta charset="UTF-8">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

        <style>
            *body{
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: "Segoe UI", sans-serif;
                background-color: #ffffff;
            }

            .side-image{
                margin-left: 35px;
                margin-top: 25px;
                width: 50%;
                min-height: 80vh;
                padding: 20px;
                background-color: #ffffff;
                border-radius: 25px;
            }

            .imgs{
                width: 450px;
                margin-left: 80px;
                margin-top: 50px;
                animation-name: scale;
                animation-duration: 2s;
                animation-timing-function: linear;
                animation-iteration-count: infinite;
                animation-direction: alternate;
            }

            .head-1{
                margin-left: 150px;
                margin-top: 40px;
                font-family: "Segoe UI";
                font-weight: bold;
                font-size: 40px;
                color: rgb(36, 72, 189);
                animation-name: fadein;
                animation-duration: 1s;
                animation-timing-function: linear;
            }

            .head-2{
                margin-left: 190px;
                margin-top: 15px;
                font-family: "Segoe UI";
                font-weight: lighter;
                font-size: 20px;
                color: rgb(36, 72, 189);
                animation-name: fadein;
                animation-duration: 1s;
                animation-timing-function: linear;
            }

            @keyframes fadein{
                from {opacity: 0;}
                to {opacity: 1;}
            }

            @keyframes scale {
                from {transform: scale(1);}
                to {transform: scale(1.1);}
            }

            .login-form{
                display: flex;
                justify-content: space-between;
                align-items: center;
                margin-left: 736px;
                margin-top: -600px;
                width: 40%;
                padding: 20px;
                min-height: 87vh;
                background-color: #ffffff;
                border-radius: 25px;
                animation-name: fadein;
                animation-duration: 1s;
                animation-timing-function: linear;
            }

            .user{
                max-width: 100%;
                max-width: 350px;
                max-height: 80vh;
                background-color: white;
                margin: auto;
            }

            .form-group{
                margin-bottom: 10px;
                display: flex;
                flex-direction: column;
            }

            .form-group label{
                margin-bottom: 8px;
                font-weight: bold;
                font-size: 17px;
                font-family: "Segoe UI";
                color: rgb(36, 72, 189);
            }

            .form-group input[type = "text"],
            .form-group select{
                padding: 10px;
                width: 100%;
                border-radius: 15px;
                border: 2px solid rgb(255, 255, 255);
                box-shadow:  0 2px 10px rgba(0, 0, 50, 1);
                font-size: 15px;
                transition: 0.3s ease;
            }

            .form-group input:focus{
                border-color: #002147;
                outline: none;
                box-shadow: 0 0 8px rgba(0, 33, 71, 0.2);
            }

            .submit-btn{
                width: 100%;   
                padding: 15px;
                margin-top: 15px;
                background: linear-gradient(135deg, #002147, #003366);
                color: white;
                border: none;
                border-radius: 15px;
                font-size: 15px;
                font-weight: bold;
                cursor: pointer;
                
            }

            .submit-btn:hover{
                animation-name: scale;
                animation-duration: 1s;
                animation-timing-function: linear;
                animation-iteration-count: infinite;
                animation-direction: alternate;

            }

            .signup{
                text-decoration: none;
                margin-left: 30px;
            }
            
        </style>
    </head>
    <body>
        <div class="content">
           <div class="side-image">
                <div class="head-text">
                  <h1 class="head-1">AEGIS HOSPITALS</h1>
                  <h1 class="head-2">We care about your health</h1>
                </div>
                <img src="heart.png" class="imgs">
            </div>

            <div class="login-form">
                <form action="loginUSER.php" method="post" class="user">
                    <div class="form-group">
                        <label>Patient ID:</label>
                        <select name = "P_ID" required>
                            <option value = "">--Select Your ID--</option>

                            <?php
                            if($result && $result->num_rows > 0){
                                while($row = $result->fetch_assoc()){
                                    echo "<option value='" . $row['patient_id'] . "'>" . $row['patient_id'] . "</option>";
                                }
                            }
                            ?>

                        </select>
                    </div>
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="text" name="password" required>
                    </div>
                    <div class="form-group">
                        <label>User Type:</label>
                        <select name="usertype" readonly>
                            <option value="patient">Patient</option>
                        </select>
                    </div>

                    <button type="submit" class="submit-btn">LOGIN</button>
                    <br>
                    <br>
                    <a href="signup.php" class="signup">Or signup as new patient</a>
                    <a href="login.php" class="signup">Or login as admin</a>
                </form>
            </div>
        </div>

        <?php if(isset($_GET['success'])): ?>
        <script>
            Swal.fire({
                title : 'Success!',
                text: 'Acount registered!',
                icon: 'success',
                confirmButtonText: 'OK',
                confirmButtonColor: '#002147'
            })
        </script>
        <?php endif; ?>
    </body>
</html>