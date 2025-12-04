<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("location:login.php");
    exit();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EventMaster - Event Booking Form</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    
    body {
      font-family: 'Poppins', sans-serif;
      background: #eef2f7;
      color: #333;
    }

    /* Navbar */
    .navbar {
      backdrop-filter: blur(10px);
      background: rgba(255,255,255,0.6) !important;
      box-shadow: 0 4px 20px rgba(0,0,0,0.05);
    }
    .navbar-brand {
      font-weight: 800;
      letter-spacing: 1px;
    }
    .booking-wrapper {
      max-width: 650px;
      margin: 60px auto;
      background: #fff;
      padding: 40px;
      border-radius: 20px;
      box-shadow: 0 5px 25px rgba(0,0,0,0.07);
    }

    .form-label {
      font-weight: 600;
      color: #333;
    }

    .form-control, .form-select {
      height: 50px;
      border-radius: 12px;
      border: 1px solid #d7dce3;
      padding-left: 15px;
      transition: 0.3s;
    }

    .form-control:focus, .form-select:focus, textarea:focus {
      border-color: #6366f1;
      box-shadow: 0 0 0 0.15rem rgba(99, 102, 241, 0.25);
    }

    textarea {
      border-radius: 12px;
    }

    .btn-submit {
      margin-top: 20px;
      width: 100%;
      background: linear-gradient(135deg, #4f46e5, #0ea5e9);
      color: #fff;
      padding: 12px;
      font-size: 17px;
      font-weight: 600;
      border-radius: 12px;
      border: none;
      transition: 0.3s;
    }

    .btn-submit:hover {
      transform: translateY(-3px);
      box-shadow: 0 5px 15px rgba(99,102,241,0.3);
    }

    .title {
      text-align: center;
      font-size: 28px;
      font-weight: 700;
      margin-bottom: 25px;
      color: #2f2f2f;
    }
  </style>
</head>
<body>

  <?php
    include_once "connection.php";

    // Event data
   
    $event_id = $_GET['event_id'];
    $query2 = "SELECT * FROM event WHERE event_id = '$event_id'";
    $res2 = mysqli_query($con, $query2);
    $row2 = mysqli_fetch_array($res2);


   
    // User data
    $email = $_GET['email'];
    $query1 = "SELECT * FROM user WHERE email = '$email'";
    $res1 = mysqli_query($con, $query1);
    $row1 = mysqli_fetch_array($res1);



  ?>
 <!-- Navbar -->
  <?php include_once "navber.php";?>
  <div class="booking-wrapper">
    <h2 class="title text-primary">Book Your Event</h2>

    <form action="booking_data.php" method="POST">
      <div class="row g-3">


        <div class="col-md-6">
          <input type="hidden" class="form-control" name="event_id" id="event_id" value="<?php echo $row2['event_id']?>">
        </div>

        <div class="col-md-6">
          <input type="hidden" class="form-control" name="user_id" id="user_id" value="<?php echo $row1['user_id']?>">
        </div>

        <div class="col-md-6">
          <label class="form-label">Full Name</label>
          <input type="text" class="form-control"  value="<?php echo $row1['name']?>" readonly>
        </div>

        <div class="col-md-6">
          <label class="form-label">Email Address</label>
          <input type="email" class="form-control" value="<?php echo $row1['email']?>" readonly>
        </div>

        <div class="col-md-6">
          <label class="form-label">Phone Number</label>
          <input type="text" class="form-control" value="<?php echo $row1['phone']?>" readonly>
          
        </div>

        <div class="col-md-6">
            <label class="form-label">Event Type</label>
            <input type="text" class="form-control" value="<?php echo $row2['event_name']; ?>" readonly>
        </div>


        <div class="col-md-6">
          <label class="form-label">Event Date</label>
          <input type="date" name="date" id="date" class="form-control">
        </div>

        <div class="col-md-6">
          <label class="form-label">Event Time</label>
          <input type="time" name="time" id="time" class="form-control">
        </div>

        <div class="col-12">
          <label class="form-label">Event Location</label>
          <input type="text" name="location" id="location" class="form-control" placeholder="Enter venue address">
        </div>


      </div>

      <button class="btn-submit">Submit Booking</button>
    </form>
  </div>
 <!-- Footer -->
  <?php include_once "footer.php"; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
