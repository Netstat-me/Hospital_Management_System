
<?php
session_start();

?>

<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

//doctor count
$sql = "SELECT COUNT(*) AS total_doctors FROM doctors";
$result = $conn->query($sql);

//patient count
$sql2 = "SELECT COUNT(*) AS total_patients FROM patients";
$result2 = $conn->query($sql2);

//today appointment count
$today = date("Y-m-d"); // return today date
$sql3 = "SELECT COUNT(*) AS today_appoinments FROM appointments WHERE date = '$today'";
$result3 = $conn->query($sql3);

//today's apointment data
$sql3_1 = "SELECT * FROM appointments WHERE date = '$today'";
$result3_1 = $conn->query($sql3_1);

//available room count
$sql4 = "SELECT COUNT(*) AS available_rooms FROM rooms WHERE status = 'available'";
$result4 = $conn->query($sql4);

//total admissions
$sql5 = "SELECT COUNT(*) AS total_admissions FROM admissions";
$result5 = $conn->query($sql5);

//lab reports
$sql_report = "SELECT COUNT(*) AS lab_reports FROM lab_reports";
$result_repo = $conn->query($sql_report);

//payments
$sql_payment = "SELECT COUNT(*) AS payments FROM billing";
$result_payment = $conn->query($sql_payment);

$totalDoctors = 0;
$total_Patients = 0;
$today_Appoinments = 0;
$available_Rooms = 0;
$total_admissions =0;
$lab_reports =0;
$payments = 0;

if($result){
    $row = $result->fetch_assoc();
    $totalDoctors = $row['total_doctors'];
}

if($result2){
    $rows = $result2->fetch_assoc();
    $total_Patients = $rows['total_patients'];
}

if($result3){
    $rowss = $result3->fetch_assoc();
    $today_Appoinments = $rowss['today_appoinments'];
}

if($result4){
    $roww = $result4->fetch_assoc();
    $available_Rooms = $roww['available_rooms'];
}

if($result5){
    $row1 = $result5->fetch_assoc();
    $total_admissions = $row1['total_admissions'];
}

if($result_repo){
    $row2 = $result_repo->fetch_assoc();
    $lab_reports = $row2['lab_reports'];
}

if($result_payment){
    $pay_row = $result_payment->fetch_assoc();
    $payments = $pay_row['payments'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AEGIS HOSPITALS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Segoe UI", sans-serif;
        }

        body {
            display: flex;
            background-color: #f4f6f9;
        }

        /* FIXED SIDEBAR */
        .sidebar {
            width: 230px;
            height: 100vh;
            background: linear-gradient(180deg, #002147, #003366);
            position: fixed;
            left: 0;
            top: 0;
            overflow-y: auto;
        }

        .logo {
            color: #fff;
            text-align: center;
            padding: 20px 0;
            font-size: 22px;
            font-weight: bold;
            border-bottom: 1px solid rgba(255,255,255,0.2);
        }

        /* MENU */
        ul {
            list-style: none;
            margin-top: 20px;
        }

        ul li {
            margin: 6px 0;
        }

        ul li a {
            text-decoration: none;
            color: #fff;
            display: flex;
            align-items: center;
            padding: 14px 20px;
            transition: background 0.5s;
        }

        ul li a i {
            font-size: 18px;
            margin-right: 15px;
            width: 25px;
        }

        ul li a:hover,
        ul li a.active {
            background-color: rgba(255,255,255,0.15);
            border-left: 4px solid #ffcc00;
        }

        /* MAIN CONTENT */
        .content {
            margin-left: 230px;
            padding: 30px;
            width: calc(100% - 230px);
            min-height: 100vh;
            background-color: #f4f6f9;
        }

        /* HEADER WITH CLOCK */
        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .header h1 {
            color: #002147;
            font-size: 25px;
            font-weight: bold;
        }

        .header h1 span {
            color: #ffcc00;
            font-size: 16px;
            display: block;
            font-weight: normal;
        }

        /* CLOCK STYLES */
        .clock-container {
            background: linear-gradient(135deg, #002147, #003366);
            padding: 12px 25px;
            border-radius: 50px;
            display: flex;
            align-items: center;
            gap: 20px;
            box-shadow: 0 4px 15px rgba(0, 33, 71, 0.2);
        }

        .clock {
            color: white;
            font-size: 20px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .clock i {
            color: #ffcc00;
            font-size: 18px;
        }

        .clock #liveClock {
            font-family: 'Courier New', monospace;
            letter-spacing: 2px;
        }

        .date {
            color: #ffcc00;
            font-size: 14px;
            border-left: 2px solid rgba(255,255,255,0.3);
            padding-left: 20px;
            font-weight: 500;
        }

        /* STATISTICS CARDS */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 25px;
            margin-bottom: 40px;
            
        }

        .stat-card {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .stat-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 5px;
            background: linear-gradient(90deg, #ffcc00, #ffd700);
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 25px rgba(0, 33, 71, 0.1);
        }

        .stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 20px;
        }

        .stat-icon i {
            font-size: 30px;
        }

        .stat-icon a{
            text-decoration: none;
            color: #002147;
        }

        .patient i{
            text-decoration: none;
            color: #28a745;
        }

        .appoinment i{
            text-decoration: none;
            color: #ffc107;
        }

        .room i{
            text-decoration: none;
            color: #007bff;
        }

        .admission i{
            text-decoration: none;
            color: #904ee6;
        }

        .reports i{
            text-decoration: none;
            color: #DC143C;
        }

        .payments i{
            text-decoration: none;
            color: #07021d;
        }

        .stat-details h3 {
            color: #666;
            font-size: 15px;
            font-weight: 500;
            margin-bottom: 8px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-number {
            font-size: 36px;
            font-weight: 700;
            color: #002147;
            margin-bottom: 5px;
        }

        .stat-change {
            font-size: 13px;
            color: #28a745;
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .stat-change.negative {
            color: #dc3545;
        }

        /* Different colors for each card */
        .stat-card:nth-child(1) .stat-icon {
            background: rgba(0, 33, 71, 0.1);
            color: #002147;
        }

        .stat-card:nth-child(2) .stat-icon {
            background: rgba(40, 167, 69, 0.1);
            color: #28a745;
        }

        .stat-card:nth-child(3) .stat-icon {
            background: rgba(255, 193, 7, 0.1);
            color: #ffc107;
        }

        .stat-card:nth-child(4) .stat-icon {
            background: rgba(0, 123, 255, 0.1);
            color: #007bff;
        }

        /* RECENT ACTIVITY TABLE */
        .recent-activity {
            background: white;
            border-radius: 20px;
            padding: 25px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.05);
            border-left: 3px solid #ffcc00;
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .section-header h2 {
            color: #002147;
            font-size: 22px;
            font-weight: 600;
        }

        .section-header a {
            color: #ffcc00;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .section-header a:hover {
            color: #002147;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th {
            text-align: left;
            padding: 15px 10px;
            color: #666;
            font-weight: 500;
            font-size: 14px;
            border-bottom: 2px solid #e0e0e0;
        }

        td {
            padding: 15px 10px;
            border-bottom: 1px solid #e0e0e0;
            color: #333;
        }

        .status-badge {
            padding: 5px 12px;
            border-radius: 50px;
            font-size: 12px;
            font-weight: 500;
        }

        .status-confirmed {
            background: #d4edda;
            color: #155724;
        }

        .status-pending {
            background: #fff3cd;
            color: #856404;
        }

        .status-cancelled {
            background: #f8d7da;
            color: #721c24;
        }

        /* RESPONSIVE */
        @media (max-width: 1024px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .content {
                margin-left: 0;
                width: 100%;
                padding: 15px;
            }
            
            .sidebar {
                display: none;
            }
            
            .header {
                flex-direction: column;
                gap: 15px;
                align-items: flex-start;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>
<body>

    <!-- SIDE NAVIGATION BAR -->
    <div class="sidebar">
        <div class="logo">AEGIS HOSPITALS</div>

        <ul>
            <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i>Dashboard</a></li>
            <li><a href="doctors.php"><i class="fas fa-user-md"></i>Doctors</a></li>
            <li><a href="patient.php"><i class="fas fa-procedures"></i>Patients</a></li>
            <li><a href="admission.php"><i class="fas fa-book"></i>Admissions</a></li>
            <li><a href="appoinment.php"><i class="fas fa-calendar-check"></i>Appointments</a></li>
            <li><a href="room.php"><i class="fas fa-bed"></i>Rooms</a></li>
            <li><a href="payment.php"><i class="fa fa-credit-card-alt"></i>Payments</a></li>
            <li><a href="lab_reports.php"><i class="fa fa-flask"></i>Lab Reports</a></li>
            <li><a href="logout_user.php"><i class="fa fa-user"></i>Logout</a></li>
        </ul>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <!-- Header with Clock -->
        <div class="header">
            <h1>
                Dashboard
                <span>Welcome back</span>
            </h1>
            <div class="clock-container">
                <div class="clock">
                    <i class="fas fa-clock"></i>
                    <span id="liveClock"></span>
                </div>
                <div class="date" id="liveDate"></div>
            </div>
        </div>

        <!-- Statistics Cards -->
        <div class="stats-grid">
            <!-- Doctors Card -->
            <div class="stat-card">
                <div class="stat-icon">
                    <a href="view-doctors.php"><i class="fas fa-user-md"></i></a>
                </div>
                <div class="stat-details">
                    <h3>Total Doctors</h3>
                    <div class="stat-number" id="totalDoctors"><?= $totalDoctors ?></div>
                    <div class="stat-change">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>
            </div>

            <!-- Patients Card -->
            <div class="stat-card">
                <div class="stat-icon">
                    <a href="view-patients.php" class="patient"><i class="fas fa-procedures"></i></a>
                </div>
                <div class="stat-details">
                    <h3>Total Patients</h3>
                    <div class="stat-number" id="totalPatients"><?= $total_Patients ?></div>
                    <div class="stat-change">
                        <i class="fas fa-arrow-up"></i>
                    </div>
                </div>
            </div>

            <!-- Appointments Card -->
            <div class="stat-card">
                <div class="stat-icon">
                    <a href="view-appoinments.php" class="appoinment"><i class="fas fa-calendar-check"></i></a>
                </div>
                <div class="stat-details">
                    <h3>Today's Appointments</h3>
                    <div class="stat-number" id="todayAppointments"><?= $today_Appoinments ?></div>
                    <div class="stat-change">
                        <i class="fas fa-clock"></i>
                    </div>
                </div>
            </div>

            <!-- Rooms Card -->
            <div class="stat-card">
                <div class="stat-icon">
                    <a href="view-rooms.php" class="room"><i class="fas fa-bed"></i></a>
                </div>
                <div class="stat-details">
                    <h3>Available Rooms</h3>
                    <div class="stat-number" id="availableRooms"><?= $available_Rooms ?></div>
                    <div class="stat-change">
                        <i class="fas fa-bed"></i>
                    </div>
                </div>
            </div>

            <!--admission card-->
            <div class="stat-card">
                <div class="stat-icon">
                    <a href="view-admissions.php" class="admission"><i class="fas fa-book"></i></a>
                </div>
                <div class="stat-details">
                    <h3>Total Admissions</h3>
                    <div class="stat-number" id="totaladmissions"><?= $total_admissions ?></div>
                </div>
                <div class="stat-change">
                    <i class="fas fa-book"></i>
                </div>
            </div>

            <!--lab report card-->
            <div class="stat-card">
                <div class="stat-icon">
                    <a href="view-lab-reports.php" class="reports"><i class="fas fa-flask"></i></a>
                </div>
                <div class="stat-details">
                    <h3>Lab Reports</h3>
                    <div class="stat-number" id="totalreports"><?= $lab_reports ?></div>
                </div>
                <div class="stat-change">
                    <i class="fas fa-flask"></i>
                </div>
                    
            </div>

            <!--payment card-->
            <div class="stat-card">
                <div class="stat-icon">
                    <a href="payment_history.php" class="payments"><i class="fa fa-credit-card-alt"></i></a>
                </div>
                <div class="stat-details">
                    <h3>Payment History</h3>
                    <div class="stat-number" id="payments"><?= $payments ?></div>
                </div>
                <div class="stat-change">
                    <i class="fa fa-credit-card-alt"></i>
                </div>
            </div>
        </div>

        <!-- Recent Appointments -->
        <div class="recent-activity">
            <div class="section-header">
                <h2>Today's Appointments</h2>
                
            </div>
            <table>
                <thead>
                    <tr>
                        <th>Appointment ID</h>
                        <th>Patient ID</th>
                        <th>Patient Name</th>
                        <th>Doctor ID</th>
                        <th>Doctor Name</th>
                        <th>Date</th>
                        <th>Time</th>
                        
                    </tr>
                </thead>
                <tbody id="appointmentsTable">
                    <?php
                    if($result3_1->num_rows > 0){
                        while($nrow = $result3_1->fetch_assoc()){
                            echo "<tr>";
                            echo "<td>".$nrow['appoinment_id']."</td>";
                            echo "<td>".$nrow['patient_id']."</td>";
                            echo "<td>".$nrow['patient_name']."</td>";
                            echo "<td>".$nrow['doc_id']."</td>";
                            echo "<td>".$nrow['doctor_name']."</td>";
                            echo "<td>".$nrow['date']."</td>";
                            echo "<td>".$nrow['time']."</td>";
                            echo "<tr>";
                        }
                    }
                    ?>

                </tbody>
            </table>
        </div>
    </div>

    <script>
        // SET ACTIVE MENU LINK
        const links = document.querySelectorAll(".sidebar ul li a");
        const currentPage = window.location.pathname.split('/').pop() || 'dashboard.html';
        
        links.forEach(link => {
            link.classList.remove('active');
            const linkPage = link.getAttribute('href');
            if (linkPage == currentPage) {
                link.classList.add('active');
            }
        });

        // REAL-TIME CLOCK
        function updateClock() {
            const now = new Date();
            
            // Time format
            let hours = now.getHours();
            const minutes = now.getMinutes().toString().padStart(2, '0');
            const seconds = now.getSeconds().toString().padStart(2, '0');
            const ampm = hours >= 12 ? 'PM' : 'AM';
            
            // converting hours from 24 to 12
            hours = hours % 12;
            hours = hours ? hours : 12;  // if hours 0, keep it as 12 
            hours = hours.toString().padStart(2, '0');
            
            const timeString = `${hours}:${minutes}:${seconds} ${ampm}`;
            
            // Date format
            const days = ['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'];
            const months = ['January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December'];
            
            const dayName = days[now.getDay()];
            const monthName = months[now.getMonth()];
            const date = now.getDate();
            const year = now.getFullYear();
            
            const dateString = `${dayName}, ${monthName} ${date}, ${year}`;
            
            //updating HTML 
            document.getElementById('liveClock').textContent = timeString;
            document.getElementById('liveDate').textContent = dateString; 
        }

        updateClock();
        setInterval(updateClock, 1000); // run the updateClock() function in every 1000ms
    </script>

</body>
</html>