
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$search = "";

if(isset($_GET['search'])){
    $search = $_GET['search'];
    $sql = "SELECT * FROM admissions
            WHERE admission_id LIKE '%$search%'
            OR room_number LIKE '%$search%'
            OR patient_id LIKE '%$search%'
            OR patient_name LIKE '%$search%'";

}else {
    $sql = "SELECT * FROM admissions";
}

$result = $conn->query($sql);

?>

<!DOCTYPE html>
<html>
    <head>
        <title>AEGIS HOSPITALS</title>
        <meta charset="UTF-8">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
        <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
        <style>
            *{
                margin: 0;
                padding: 0;
                box-sizing: border-box;
                font-family: "Segoe UI", sans-serif;
            }

            .content{
                padding: 30px;
                min-height: 100vh;
                background-color: #f4f6f9;
            }

            .header{
                margin-top: 15px;
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 15px 25px;
                border-radius: 20px;
                border-left: 3px solid #ffcc00;
                box-shadow: 0 5px 20px rgba(0,0,0,0.05);
                background: rgba(255, 255, 255, 0.897);
            }

            .header h1{
                color: #002147;
                font-size: 22px;
                font-weight: bold;
            }

            .header i{
                font-size: 22px;
                color: #002147;
            }

            .header a{
                text-decoration: none;
                color: #002147;
                font-size: 22px;
                align-items: center;
                font-weight: bold;  
            }

            .header a:hover{
                transform: translateY(-5px);
            }

            .table-data{
                padding:25px;
                margin-top: 50px;
                border-radius: 20px;
                background: rgba(255, 255, 255, 0.897);
                box-shadow: 0 5px 20px rgba(0,0,0,0.05);
                border-left: 3px solid #ffcc00;
            }

            table{
                width: 100%;
                border-collapse: collapse;
            }

            th{
                text-align: left;
                padding: 15px 10px;
                border-bottom: 2px solid #c7c6c6;
            }

            td{
                padding: 15px 10px;
                border-bottom: 1px solid #c7c6c6;
            }

            .search-form input[type= "text"]{
                padding: 5px;
                border-radius: 15px;
                border: 2px solid rgb(255,255,255,255);  
                font-size: 15px;
                transition: 0.3s ease;
            }

            .submit-btn{
                padding: 5px;
                color: white;
                border: none;
                border-radius: 15px;
                font-size: 15px;
                cursor: pointer;
                transition: 0.3s ease;
            }

            .search-form i{
                color: #002147;
                font-size: 15px;
            }
            
            .search-form i:hover{
                color: #021122;
                transform: scale(1.2);
            }
            
            .edit-btn i{
                color: #3498db;
                font-size: 18px;
                margin-right: 10px;
                transition: 0.3s;
            }

            .edit-btn i:hover{
                color: #1d6fa5;
                transform: scale(1.2);
            }

            .delete-btn i{
                color: #e74c3c;
                font-size: 18px;
                transition: 0.3s;
            }

            .delete-btn i:hover{
                color: #c0392b;
                transform: scale(1.2);
            }


        </style>
    </head>
    <body>
        <!--content-->
        <div class="content">

            <div class="header">
                <h1><i class="fas fa-user-book"></i>  Admission Portal</h1>
                <a href="dashboard.php">dashboard <i class="fas fa-arrow-right"></i></a>
            </div>

            <div class="table-data">

                <form method="GET" class="search-form">
                    <input type="text" name="search" placeholder="Search by ID, Patient Name or Room number">
                    <button type="submit" class="submit-btn"><i class="fas fa-search"></i></button>
                </form>

                <table>
                    <thead>
                        <tr>
                            <th>Admission_ID </th>
                            <th>Patient ID</th>
                            <th>Patient Name</th>
                            <th>Room Number</th>
                            <th>Admit Date</th>
                            <th>Discharge Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="view-admission">

                        <?php
                        if ($result->num_rows > 0) {
                            while($row = $result->fetch_assoc()) {
                                echo "<tr>";
                                echo "<td>".$row['admission_id']."</td>";
                                echo "<td>".$row['patient_id']."</td>";
                                echo "<td>".$row['patient_name']."</td>";
                                echo "<td>".$row['room_number']."</td>";
                                echo "<td>".$row['admit_date']."</td>";
                                echo "<td>".$row['discharge_date']."</td>";

                                echo "<td>
                                <a href='discharge-patient.php?id={$row['admission_id']}'  class='edit-btn'>
                                <i class='fas fa-edit'></i>
                                </a>

                                <a href='delete-admission.php?id={$row['admission_id']}'
                                onclick=\"return confirm('Delete this doctor?')\" class='delete-btn'>
                                <i class='fas fa-trash'></i>
                                </a>
                                </td>";

                                echo "</tr>";
                            }
                        } else {
                            echo "<tr><td colspan='4'>No doctors found</td></tr>";
                        }
                        ?>

                    </tbody>
                </table>
            </div>

        </div>

        <!--CDN Alert-->
        <?php if(isset($_GET['success'])): ?>
        <script>
            Swal.fire({
                title: 'Success!',
                text: 'Patient successfully discharged!',
                icon: 'success',
                onfirmButtonColor: '#002147',
                confirmButtonText: 'OK'
            })
        </script>
        <?php endif; ?>
    </body>
</html>