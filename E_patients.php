
<?php
session_start();

if (!isset($_SESSION['patient_id'])) {
    header("Location: patient_login.php");
    exit;
}

$patientID = $_SESSION['patient_id'];
?>

<?php
//database connection
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername, $username, $password, $database);

if($conn->connect_error){
    die("connection failed!!" .$conn->connect_error);
}

//get count of appointment table data
$appsql = "SELECT COUNT(*) AS total_app FROM appointments WHERE patient_id = '$patientID'";
$appresult = $conn->query($appsql);

$approw = $appresult->fetch_assoc();
$total_appointments = $approw['total_app'];

//get sum of billing table data
$paysql = "SELECT SUM(total_amount_Rs) AS pay_sum FROM billing WHERE patient_id = '$patientID'";
$payresult = $conn->query($paysql);

$payrow = $payresult->fetch_assoc();
$total_payment = $payrow['pay_sum'];

//select all appointment data
$appointments = "SELECT * FROM appointments WHERE patient_id = '$patientID'";
$result = $conn->query($appointments);

//select all payments data
$payments = "SELECT * FROM billing WHERE patient_id = '$patientID'";
$result2 = $conn->query($payments);

// collect patient users details
$p_userSql = "SELECT * FROM p_users WHERE patient_id = '$patientID'";
$result3 = $conn->query($p_userSql);

$profileImage = ""; // start empty
$patientName = "Patient";

if ($result3 && $result3->num_rows > 0) {
    $Prow = $result3->fetch_assoc();
    $patientName = isset($Prow['patient_name']) ? $Prow['patient_name'] : "Patient";

    // Only show if patient has image
    if(!empty($Prow['profile_image']) && file_exists("profile_pic/" . $Prow['profile_image'])){
        $profileImage = $Prow['profile_image'];
    } else {
        $profileImage = ""; 
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hospital E-Channelling</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        :root {
            --primary-color: #2563eb;
            --secondary-color: #1e40af;
            --success-color: #10b981;
            --warning-color: #f59e0b;
            --danger-color: #ef4444;
            --dark-color: #1f2937;
            --light-color: #f3f4f6;
            --border-color: #e5e7eb;
            --sidebar-width: 280px;
        }

        body {
            background-color: #f0f2f5;
            display: flex;
            min-height: 100vh;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(180deg, #1e3c72 0%, #2a5298 100%);
            color: white;
            position: fixed;
            height: 100vh;
            overflow-y: auto;
            transition: all 0.3s;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
        }

        .sidebar-header {
            padding: 25px 20px;
            border-bottom: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }

        .sidebar-header h3 {
            font-size: 24px;
            margin-bottom: 5px;
        }

        .sidebar-header p {
            font-size: 14px;
            opacity: 0.8;
        }

        .profile-summary {
            padding: 20px;
            text-align: center;
            border-bottom: 1px solid rgba(255,255,255,0.1);
        }

        .profile-image {
            width: 100px;
            height: 100px;
            border-radius: 50%;
            background: rgba(255,255,255,0.2);
            margin: 0 auto 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 36px;
            font-weight: bold;
            border: 3px solid white;
        }

        .profile-name {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 5px;
        }

        .profile-email {
            font-size: 13px;
            opacity: 0.8;
        }

        .nav-menu {
            padding: 20px 0;
        }

        .nav-item {
            padding: 12px 25px;
            display: flex;
            align-items: center;
            gap: 12px;
            color: rgba(255,255,255,0.8);
            text-decoration: none;
            transition: all 0.3s;
            cursor: pointer;
            text-decoration: none;
        }

        .nav-item:hover {
            background: rgba(255,255,255,0.1);
            color: white;
        }

        .nav-item.active {
            background: rgba(255,255,255,0.15);
            color: white;
            border-left: 4px solid #ffd700;
        }

        .nav-item i{
            width: 20px;
            font-style: normal;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-item a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
        }

        /* Main Content Styles */
        .main-content {
            flex: 1;
            margin-left: var(--sidebar-width);
            padding: 20px 30px;
        }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            background: white;
            padding: 15px 25px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .page-title h2 {
            color: var(--dark-color);
            font-size: 24px;
        }

        .top-bar-actions {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .notification-badge {
            background: var(--danger-color);
            color: white;
            padding: 2px 6px;
            border-radius: 50%;
            font-size: 10px;
            position: relative;
            top: -10px;
            left: -10px;
        }

        .date-time {
            color: #666;
            font-size: 14px;
        }

        /* Dashboard Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .stat-title {
            color: #666;
            font-size: 14px;
            margin-bottom: 10px;
        }

        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: var(--dark-color);
        }

        .stat-icon {
            float: right;
            font-size: 40px;
            
        }

        /* Sections */
        .section {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 30px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
        }

        .section-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
            padding-bottom: 15px;
            border-bottom: 2px solid var(--border-color);
        }

        .section-header h3 {
            color: var(--dark-color);
            font-size: 18px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            border: none;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s;
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background: var(--secondary-color);
        }

        .btn-outline {
            background: transparent;
            border: 1px solid var(--border-color);
            color: #666;
        }

        .btn-outline:hover {
            background: var(--light-color);
        }

       
        .appointments-table-container {
            overflow-x: auto;
            border-radius: 12px;
        }

        .appointments-table {
            width: 100%;
            border-collapse: collapse;
            font-size: 14px;
        }

        .appointments-table thead tr {
            background: #f8fafc;
            border-bottom: 2px solid var(--border-color);
        }

        .appointments-table th {
            text-align: left;
            padding: 16px 16px;
            font-weight: 600;
            color: #1e293b;
            font-size: 14px;
        }

        .appointments-table td {
            padding: 16px 16px;
            border-bottom: 1px solid var(--border-color);
            vertical-align: middle;
            color: #334155;
        }

        .appointments-table tr:last-child td {
            border-bottom: none;
        }

        .appointments-table tr:hover {
            background: #fefce8;
            transition: background 0.2s ease;
        }

        .doctor-cell {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .doctor-avatar-sm {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-weight: bold;
            font-size: 16px;
            flex-shrink: 0;
        }

        .doctor-info-text h4 {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 4px;
            color: #0f172a;
        }

        .doctor-info-text p {
            font-size: 12px;
            color: #475569;
            margin: 0;
        }

        .appointment-badge-date {
            background: #eef2ff;
            display: inline-block;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 500;
            color: #1e40af;
        }

        .time-badge {
            background: #f1f5f9;
            display: inline-block;
            padding: 6px 12px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 500;
            color: #0f172a;
        }

        .status-badge {
            padding: 6px 14px;
            display: inline-block;
            border-radius: 30px;
            font-size: 12px;
            font-weight: 600;
            text-align: center;
            white-space: nowrap;
        }

        .status-confirmed {
            background: #d1fae5;
            color: #065f46;
        }

        .status-pending {
            background: #fef3c7;
            color: #92400e;
        }

        .status-cancelled {
            background: #fee2e2;
            color: #991b1b;
        }

        .action-buttons {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        .reschedule-link{
            text-decoration: none;
        }

        .reschedule-link button{
            text-decoration: none;
        }

        .btn-sm,
        .sbmt-btn {
            padding: 5px 12px;
            font-size: 12px;
            border-radius: 20px;
            background: transparent;
            border: 1px solid var(--border-color);
            cursor: pointer;
            transition: all 0.2s;
            font-weight: 500;
        }

        .btn-sm:hover {
            background: #f1f5f9;
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        .sbmt-btn:hover{
            background: #f1f5f9;
            border-color: var(--primary-color);
            color: var(--primary-color);
        }

        /* Payment History */
        .payment-item {
            display: grid;
            grid-template-columns: 1fr auto auto;
            gap: 20px;
            padding: 15px;
            border-bottom: 1px solid var(--border-color);
            align-items: center;
        }

        .payment-details h4 {
            font-size: 16px;
            margin-bottom: 5px;
        }

        .payment-details p {
            font-size: 13px;
            color: #666;
        }

        .payment-amount {
            font-size: 18px;
            font-weight: bold;
            color: var(--success-color);
        }

        /* Profile Form */
        .profile-form {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 20px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #666;
            font-size: 14px;
        }

        .form-group input, .form-group select, .form-group textarea {
            width: 100%;
            padding: 10px 15px;
            border: 1px solid var(--border-color);
            border-radius: 8px;
            font-size: 14px;
            transition: all 0.3s;
        }

        .form-group input:focus, .form-group select:focus, .form-group textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3px rgba(37,99,235,0.1);
        }

        /* Empty state */
        .empty-state {
            text-align: center;
            padding: 40px 20px;
            background: #f9fafb;
            border-radius: 16px;
            color: #6b7280;
            font-size: 15px;
        }

        .edit-btn i{
            color: #3498db;
            font-size: 18px;
            margin-right: 10px;
            transition: 0.3s;
        }
        
        /* Responsive table */
        @media (max-width: 768px) {
            .sidebar {
                width: 0;
                left: -280px;
            }
            
            .main-content {
                margin-left: 0;
            }
            
            .profile-form {
                grid-template-columns: 1fr;
            }
            
            .stats-grid {
                grid-template-columns: 1fr;
            }

            .appointments-table thead {
                display: none;
            }

            .appointments-table, .appointments-table tbody, .appointments-table tr, .appointments-table td {
                display: block;
                width: 100%;
            }

            .appointments-table tr {
                margin-bottom: 20px;
                border: 1px solid var(--border-color);
                border-radius: 12px;
                padding: 12px;
            }

            .appointments-table td {
                display: flex;
                justify-content: space-between;
                align-items: center;
                padding: 10px 0;
                border-bottom: 1px dashed #e2e8f0;
            }

            .appointments-table td:last-child {
                border-bottom: none;
            }

            .appointments-table td::before {
                content: attr(data-label);
                font-weight: 600;
                width: 40%;
                color: #1e293b;
            }

            .doctor-cell {
                flex-direction: column;
                align-items: flex-start;
            }
        }
       
    </style>
</head>
<body>
    <!-- Sidebar -->
    <div class="sidebar">
        <div class="sidebar-header">
            <h3>AEGIS HOSPITALS</h3>
            <p>smart medical home</p>
        </div>
        
        <div class="profile-summary">
            <div class="profile-image">
                <?php
                
                if(!empty($profileImage) && file_exists("profile_pic/" . $profileImage)) {
                    echo "<img src='profile_pic/".htmlspecialchars($profileImage)."' alt='Profile Image' style='width:100px;height:100px;border-radius:100%;'>";

                }else {
                    echo strtoupper(substr($patientName, 0, 1));

                }
                ?>

            </div>
            <div class="profile-name">

                <?php
                echo htmlspecialchars($patientName);
                ?>
                
            </div>
        </div>
        
        <div class="nav-menu">
            <div class="nav-item">
                <a href="E_patients.php"><i>📊</i> Dashboard</a>
            </div>
            <div class="nav-item" >
                <a href="E_appointment.php"><i>📅</i> Appointments</a>
            </div>
            <div class="nav-item" >
                <a href="logout_user.php"><i>🚪</i>Logout</a> 
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="main-content">
        <div class="top-bar">
            <div class="page-title">
                <h2 id="pageTitle">Dashboard</h2>
            </div>
            <div class="top-bar-actions">
                <span class="date-time" id="currentDateTime"></span>
                <div class="notifications">
                    <span>🔔</span>
                    <span class="notification-badge">3</span>
                </div>
            </div>
        </div>

        <!-- Dashboard Section -->
        <div id="dashboardSection">
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-title">My Appointments</div>
                    <div class="stat-value">
                        <?php
                        if(!$total_appointments == 0){
                            echo $total_appointments;
                        }else{
                            echo "0";
                        }
                        ?>
                    </div>
                    <div class="stat-icon">📅</div>
                </div>
   
                <div class="stat-card">
                    <div class="stat-title">My Payments</div>
                    <div class="stat-value">
                        <?php
                        if(!$total_payment == 0){
                            echo "Rs"," ", $total_payment;
                        }else{
                            echo "Rs 0";
                        }
                        ?>
                    </div>
                    <div class="stat-icon">💳</div>
                </div>
            </div>

            <!-- My Appointments -->
            <div class="section">
                <div class="section-header">
                    <h3>📅 My Appointments</h3>
                </div>
                <div class="appointments-table-container">
                    <?php
                    if($result && $result->num_rows > 0){
                    ?>
                        <table class="appointments-table">
                            <thead>
                                 <tr>
                                    <th>Doctor</th>
                                    <th>Specialization</th>
                                    <th>Date</th>
                                    <th>Time</th>
                                    <th>Status</th>
                                    
                                 </tr>
                            </thead>
                            <tbody>
                            <?php
                            while($row = $result->fetch_assoc()){
                                $docid = $row['doc_id'];
                                $specialization = "";
                                
                                // Fetch doctor specialization
                                $docsql = "SELECT * FROM doctors WHERE doc_id = '$docid'";
                                $Dresult = $conn->query($docsql);
                                if($Dresult && $Dresult->num_rows > 0){
                                    $Drow = $Dresult->fetch_assoc();
                                    $specialization = $Drow['specialization'];
                                } else {
                                    $specialization = "General Physician";
                                }
                                
                                // Determine status
                                $appointmentStatus = "confirmed";
                                if(isset($row['status'])){
                                    $appointmentStatus = $row['status'];
                                }
                                
                                $statusClass = "status-confirmed";
                                $statusText = "Confirmed";
                                if($appointmentStatus == "pending"){
                                    $statusClass = "status-pending";
                                    $statusText = "Pending";
                                } else if($appointmentStatus == "cancelled"){
                                    $statusClass = "status-cancelled";
                                    $statusText = "Cancelled";
                                }
                                
                                // Format doctor name initial for avatar
                                $doctorInitial = "DR";
                                if(!empty($row['doctor_name'])){
                                    $nameParts = explode(" ", trim($row['doctor_name']));
                                    if(count($nameParts) >= 2){
                                        $doctorInitial = strtoupper(substr($nameParts[0], 0, 1) . substr($nameParts[1], 0, 1));
                                    } else {
                                        $doctorInitial = strtoupper(substr($row['doctor_name'], 0, 2));
                                    }
                                }
                            ?>
                                <tr>
                                    <td data-label="Doctor">
                                        <div class="doctor-cell">
                                            <div class="doctor-avatar-sm"><?php echo htmlspecialchars($doctorInitial); ?></div>
                                            <div class="doctor-info-text">
                                                <h4><?php echo htmlspecialchars($row['doctor_name']); ?></h4>
                                            </div>
                                        </div>
                                    </td>
                                    <td data-label="Specialization">
                                        <span style="font-size:13px; color:#475569;"><?php echo htmlspecialchars($specialization); ?></span>
                                    </td>
                                    <td data-label="Date">
                                        <span class="appointment-badge-date"><?php echo htmlspecialchars($row['date']); ?></span>
                                    </td>
                                    <td data-label="Time">
                                        <span class="time-badge"><?php echo htmlspecialchars($row['time']); ?></span>
                                    </td>
                                    <td data-label="Status">
                                        <span class="status-badge <?php echo $statusClass; ?>"><?php echo $statusText; ?></span>
                                    </td>
                                </tr>
                            <?php
                            }
                            ?>
                            </tbody>
                        </table>
                    <?php
                    } else {
                        echo '<div class="empty-state">📭 No appointments found. Book your first appointment now!</div>';
                    }
                    ?>
                </div>
            </div>

            <!-- My Payments Section-->
            <div class="section">
                <div class="section-header">
                    <h3>💰 My Payments</h3>
                </div>

                <?php
                if($result2 && $result2->num_rows > 0){
                    while($rowz = $result2->fetch_assoc()){
                ?>  
                    <div class="payment-lists">
                        <div class="payment-item">
                            <div class="payment-details">
                                <h4><?php echo htmlspecialchars($rowz['patient_name']); ?></h4>
                                <?php if(isset($rowz['billing_date'])): ?>
                                <p><?php echo htmlspecialchars($rowz['billing_date']); ?></p>
                                <?php endif; ?>
                            </div>
                            <div class="payment-amount">Rs <?php echo htmlspecialchars($rowz['total_amount_Rs']); ?></div>
                            <span class="status-badge status-confirmed">Paid</span>
                        </div>
                    </div>
                    <?php
                    }
                }else {
                    echo '<div class="empty-state">💳 No payment records found.</div>';
                }
                ?>
            </div>
        </div>
    </div>

    <script>
        // Update date and time
        function updateDateTime() {
            const now = new Date();
            const options = { 
                weekday: 'long', 
                year: 'numeric', 
                month: 'long', 
                day: 'numeric',
                hour: '2-digit',
                minute: '2-digit'
            };
            const dateTimeElement = document.getElementById('currentDateTime');
            if(dateTimeElement) {
                dateTimeElement.textContent = now.toLocaleDateString('en-US', options);
            }
        }
        
        setInterval(updateDateTime, 1000);
        updateDateTime();
        
        //  alert
        function viewAppointmentDetails(appId) {
            Swal.fire({
                title: 'Appointment Details',
                text: 'More details feature coming soon.',
                icon: 'info',
                confirmButtonText: 'OK'
            });
        }
    </script>
    <?php if(isset($_GET['success'])): ?>
    <script>
        Swal.fire({
            title : 'Success!',
            text: 'Appointment successfully!',
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#002147'
        })
    </script>
    <?php endif; ?>
</body>
</html>