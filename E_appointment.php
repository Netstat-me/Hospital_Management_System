
<?php
$servername = "localhost";
$username = "root";
$password = "";
$database = "my_hospital";

$conn = new mysqli($servername, $username, $password, $database);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>

<!-- getting all doctors from table -->
<?php
$sql = "SELECT * FROM doctors";
$result = $conn->query($sql);
?>

<!-- getting all patients from table -->
<?php
$p_sql = "SELECT * FROM patients";
$p_result =$conn->query($p_sql);
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
  <title>Modern Appointment Scheduler</title>
 
  <link href="https://fonts.googleapis.com/css2?family=Inter:opsz,wght@14..32,300;14..32,400;14..32,500;14..32,600;14..32,700&display=swap" rel="stylesheet">
 
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
  
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      background: linear-gradient(145deg, #f4f9ff 0%, #e9f0fa 100%);
      font-family: 'Inter', sans-serif;
      padding: 2rem 1.5rem;
      min-height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
    }

    /* main container - full width, no sidebar */
    .app-container {
      max-width: 780px;
      width: 100%;
      margin: 0 auto;
      background: #ffffff;
      border-radius: 2rem;
      box-shadow: 0 25px 45px -12px rgba(0, 0, 0, 0.2), 0 4px 12px rgba(0, 0, 0, 0.05);
      overflow: hidden;
      transition: all 0.2s ease;
    }

    /* form panel only - clean modern look */
    .form-panel {
      background: white;
      padding: 2.5rem 2.2rem 2.8rem;
    }

    .form-header {
      margin-bottom: 2rem;
      text-align: center;
    }

    .form-header h2 {
      font-size: 1.9rem;
      font-weight: 700;
      color: #0a2e3f;
      letter-spacing: -0.3px;
      margin-bottom: 0.5rem;
    }

    .form-header p {
      color: #5b6f82;
      font-size: 0.95rem;
      margin-top: 0.25rem;
    }

    .appointment-form {
      display: flex;
      flex-direction: column;
      gap: 1.5rem;
    }

    .input-row {
      display: flex;
      flex-wrap: wrap;
      gap: 1.2rem;
    }

    .input-group {
      flex: 1;
      display: flex;
      flex-direction: column;
      gap: 0.5rem;
    }

    .input-group label {
      font-size: 0.8rem;
      font-weight: 600;
      text-transform: uppercase;
      letter-spacing: 0.5px;
      color: #4a5c6c;
      display: flex;
      align-items: center;
      gap: 6px;
    }

    .input-group label i {
      font-size: 0.85rem;
      color: #2c7da0;
    }

    .input-group input,
    .input-group select {
      font-family: 'Inter', sans-serif;
      background: #f8fafd;
      border: 1px solid #e2e9f2;
      border-radius: 1rem;
      padding: 0.85rem 1rem;
      font-size: 0.95rem;
      transition: all 0.2s;
      outline: none;
      color: #1e2f3c;
      font-weight: 500;
    }

    .input-group input:focus,
    .input-group select:focus {
      border-color: #2c7da0;
      box-shadow: 0 4px 12px rgba(44, 125, 160, 0.15);
      background: white;
    }

    /* date & time wrapper */
    .datetime-wrapper {
      display: flex;
      gap: 1.2rem;
      flex-wrap: wrap;
    }

    /* submit button */
    .submit-btn {
      background: linear-gradient(95deg, #0f3b55 0%, #1b5980 100%);
      color: white;
      border: none;
      padding: 1rem 1.5rem;
      font-size: 1rem;
      font-weight: 600;
      border-radius: 3rem;
      display: flex;
      align-items: center;
      justify-content: center;
      gap: 10px;
      cursor: pointer;
      transition: all 0.25s;
      margin-top: 0.5rem;
      box-shadow: 0 8px 18px rgba(27, 89, 128, 0.2);
    }

    .submit-btn:hover {
      background: linear-gradient(95deg, #0a2e44, #134b6b);
      transform: translateY(-2px);
      box-shadow: 0 12px 22px rgba(27, 89, 128, 0.28);
    }

    .submit-btn:active {
      transform: translateY(1px);
    }

    /* toast / message */
    .toast-message {
      position: fixed;
      bottom: 30px;
      left: 50%;
      transform: translateX(-50%) scale(0.95);
      background: #1f2f3a;
      backdrop-filter: blur(10px);
      background: rgba(15, 30, 40, 0.95);
      color: white;
      padding: 0.9rem 1.8rem;
      border-radius: 60px;
      font-weight: 500;
      font-size: 0.9rem;
      box-shadow: 0 12px 25px rgba(0,0,0,0.2);
      display: flex;
      align-items: center;
      gap: 12px;
      z-index: 1000;
      opacity: 0;
      visibility: hidden;
      transition: all 0.2s ease;
      pointer-events: none;
    }

    .toast-message.show {
      opacity: 1;
      visibility: visible;
      transform: translateX(-50%) scale(1);
    }

    .toast-message i {
      font-size: 1.2rem;
      color: #7bc5e8;
    }

    /* responsive */
    @media (max-width: 600px) {
      body {
        padding: 1rem;
      }
      .form-panel {
        padding: 1.8rem;
      }
      .input-row {
        flex-direction: column;
        gap: 1rem;
      }
      .datetime-wrapper {
        flex-direction: column;
      }
      .form-header h2 {
        font-size: 1.6rem;
      }
    }

    /* subtle focus style */
    input[type="date"]::-webkit-calendar-picker-indicator {
      cursor: pointer;
      opacity: 0.6;
    }

    /* optional divider for cleaner look */
    .divider-light {
      height: 1px;
      background: #eef2f6;
      margin: 0.25rem 0 0.25rem;
    }
  </style>
</head>
<body>

<div class="app-container">
  <div class="form-panel">
    <div class="form-header">
      <h2>Schedule an appointment</h2>
      <p>Fill in your details and pick a convenient time</p>
    </div>

    <form id="appointmentForm" class="appointment-form" action="E_make_appointment.php" method="post">
      <!-- full name + email row -->
      <div class="input-row">
        <div class="input-group">
          <label><i class="fas fa-user"></i> Full name</label>
          <select name="P-Name" id = "patientSelect" required onchange= "setPatientID()">
                <option value="">---Select a Patient---</option>

                <?php
                if($p_result && $p_result->num_rows > 0){
                    while($p_row = $p_result->fetch_assoc()){
                        echo "<option value='" . $p_row['patient_id'] . "'>" . $p_row['name'] . "</option>";
                    }
                }
                ?>
          </select>
        </div>
        <div class="input-group">
          <label><i class="fas fa-envelope"></i> Patient ID</label>
          <input type="text" id = "patientID" name="patientID" readonly>
        </div>
        <div class="input-group">
            <label><i class="fas fa-briefcase"></i> Doctor:</label>
            <select name="doctor" id = "doctorSelect" required onchange= "setdoctorID()">
                <option value="">--Select Doctor--</option>
                
                <?php
                if($result && $result->num_rows > 0){
                    while($row = $result->fetch_assoc()){
                        echo "<option value='" . $row['doc_id'] . "'>" . $row['name'] . "</option>";
                    }
                }
                ?>

            </select>
        </div>
      </div>
      </div>

      <!-- date + time picker -->
      <div class="datetime-wrapper">
        <div class="input-group" style="flex:1">
          <label><i class="fas fa-calendar-alt"></i> Preferred date</label>
          <input type="date" name="Date" required>
        </div>
        <div class="input-group" style="flex:1">
          <label><i class="fas fa-hourglass-half"></i> Time slot</label>
          <select name="Time" type = "time" required>
            <option value="09:00 AM">09:00 AM</option>
            <option value="10:00 AM">10:00 AM</option>
            <option value="11:00 AM">11:00 AM</option>
            <option value="01:00 PM">01:00 PM</option>
            <option value="02:30 PM">02:30 PM</option>
            <option value="04:00 PM">04:00 PM</option>
            <option value="05:30 PM">05:30 PM</option>
          </select>
        </div>

        <div class="input-group">
            <label>Doctor ID:</label>
            <input type="text" id = "doctorID" name="doctorID" readonly>
        </div>
      </div>

      <button type="submit" class="submit-btn">
        <i class="fas fa-calendar-plus"></i> Confirm appointment
      </button>
    </form>
  </div>
</div>
<script>
    // autofill patient id
    function setPatientID(){
        let select = document.getElementById("patientSelect");
        let patientID = document.getElementById("patientID");
        
        patientID.value = select.value;
    }

    //autofill doctor id
    function setdoctorID(){
        let docselect = document.getElementById("doctorSelect");
        let doctorID = document.getElementById("doctorID");

        doctorID.value = docselect.value;
    }

</script>

</body>
</html>