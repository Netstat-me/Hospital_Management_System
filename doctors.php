<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>AEGIS HOSPITALS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- for CDN alert -->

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

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            padding: 15px 25px;
            border-radius: 15px;
            box-shadow:  0 2px 10px rgba(0,0,0,0.05);
            background-color: white;
        }
        .header h1{
            color: #002147;
            font-size: 25px;
            font-weight: bold;
        }

        .header i {
            color: #002147;
            font-size: 25px;
        }

        .register_form{
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            min-height: 70vh;
            padding: 35px 25px;
            border-radius: 20px;
            box-shadow:  0 2px 10px rgba(0,0,0,0.05);
            background-color: white;
            
        }

        .doctor-form{
            width: 100%;
            max-width: 350px;
            min-height: 70vh;
            margin: auto;
            animation: fadeIn 1s ease-in-out;
        }

        .form-group{
            margin-bottom: 10px;
            display: flex;
            flex-direction: column;
        }

        .form-group label{
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 17px;
            color: midnightblue;
        }

        .form-group input[type="text"],
        .form-group input[type="number"] {
            padding: 10px;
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

        .radio-group{
            display: flex;
            gap: 20px;
        }
        
        .submit-btn{
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #002147, #003366);
            color: white;
            border: none;
            border-radius: 15px;
            font-size: 15px;
            font-weight: bold;
            cursor: pointer;
            transition: 0.3s ease;
        }

        .submit-btn:hover{
            background: linear-gradient(135deg, #ffcc00, #ffd700);
            color: #002147;
            transform: translateY(-2px);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

    </style>
</head>
<body>

    <!-- SIDEBAR -->
    <div class="sidebar">
        <div class="logo">AEGIS HOSPITALS</div>

        <ul>
            <li><a href="dashboard.php" class="active"><i class="fas fa-home"></i>Dashboard</a></li>
            <li><a href="doctors.php"><i class="fas fa-user-md"></i>Doctors</a></li>
            <li><a href="patient.php"><i class="fas fa-procedures"></i>Patients</a></li>
            <li><a href="admission.php"><i class="fas fa-book"></i>Admissions</a></li>
            <li><a href="appoinment.php"><i class="fas fa-calendar-check"></i>Appoinments</a></li>
            <li><a href="room.php"><i class="fas fa-bed"></i>Rooms</a></li>
            <li><a href="payment.php"><i class="fa fa-credit-card-alt"></i>Payments</a></li>
            <li><a href="lab_reports.php"><i class="fa fa-flask"></i>Lab Reports</a></li>
        </ul>
    </div>

    <!-- CONTENT -->
    <div class="content">
        <div class="header">
            <h1>Register Doctors</h1>
            <i class="fas fa-user-md"></i>
        </div>

        <div class="register_form">
            <form action="register_doctor.php" method="post" class="doctor-form">

                <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="Name" required>
                </div>

                <div class="form-group">
                    <label>Gender:</label>
                    <div class="radio-group">
                        <label><input type="radio" name="Gender" value="Male" required> Male</label>
                        <label><input type="radio" name="Gender" value="Female"> Female</label>
                    </div>
                </div>

                <div class="form-group">
                    <label>Mobile No:</label>
                    <input type="text" name="Mobile-Number" required>
                </div>

                <div class="form-group">
                    <label>Specialization</label>
                    <input type="text" name="Specialization" required>
                </div>

                <button type="submit" class="submit-btn">Register Doctor</button>

            </form>
        </div>
    </div>

    <script>
        // ACTIVE MENU LINK
        const links = document.querySelectorAll('.sidebar ul li a');
        const currentPage = window.location.pathname.split('/').pop() || 'doctors.html';
        links. forEach(link => {
            link.classList.remove('active');
            const linkPage = link.getAttribute('href');

            if(linkPage == currentPage) {
                link.classList.add('active');
            }
        })


    </script>

    <!-- for CDN alert -->
    <?php if(isset($_GET['success'])): ?>
    <script>
        Swal.fire({
            title : 'Success!',
            text: 'Doctor registered successfully!',
            icon: 'success',
            confirmButtonText: 'OK',
            confirmButtonColor: '#002147'
        })
    </script>
    <?php endif; ?>

    <!--SWEAT ALERT FOR VALIDATION FALIS-->
    <?php if(isset($_GET['error']) && $_GET['error']=="Mobile-Number"){ ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Invalid Phone Number',
            text: 'Please enter a valid phone number!'
        })
    </script>
    <?php } ?>

    <!--SWEAT ALERT FOR VALIDATION FALIS-->
    <?php if(isset($_GET['error']) && $_GET['error']=="Name"){ ?>
    <script>
        Swal.fire({
            icon: 'error',
            title: 'Invalid Doctor Name',
            text: 'Please enter a valid Doctor(ex: Dr. Ameena Fernando)!'
        })
    </script>
    <?php } ?>
</body>
</html>