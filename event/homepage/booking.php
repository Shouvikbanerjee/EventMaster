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
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EventMaster - My Bookings</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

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

    .page-title {
      font-size: 34px;
      font-weight: 700;
      color: #4f46e5;
      padding-top:50px;
    }

    /* Booking Card */
    .booking-card {
      border-radius: 15px;
      overflow: hidden;
      transition: all 0.3s ease;
      background: #fff;
      box-shadow: 0 4px 15px rgba(0,0,0,0.08);
    }

    .booking-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 6px 20px rgba(0,0,0,0.15);
    }

    .event-image {
      height: 170px;
      width: 100%;
      object-fit: cover;
    }

    /* STATUS BADGES */
    .badge-status {
      font-size: 13px;
      padding: 6px 14px;
      border-radius: 25px;
      font-weight: 600;
      display: inline-flex;
      align-items: center;
      gap: 6px;
    }
    .status-pending { background: #fef3c7; color: #b45309; }
    .status-approved { background: #d1fae5; color: #065f46; }
    .status-rejected { background: #fee2e2; color: #b91c1c; }
    .status-completed { background: #dbeafe; color: #1e3a8a; }

    /* CUSTOM BUTTONS */
    .btn-view {
      background-color: #4f46e5;
      color: #fff;
      border: none;
      padding: 6px 18px;
      border-radius: 6px;
      font-weight: 500;
      transition: 0.3s;
      cursor: pointer;
    }
    .btn-view:hover {
      background-color: #4338ca;
      color: #fff;
    }
    .btn-cancel {
      background-color: #ef4444;
      color: #fff;
      border: none;
      padding: 6px 18px;
      border-radius: 6px;
      font-weight: 500;
      transition: 0.3s;
      cursor: pointer;
    }
    .btn-cancel:hover {
      background-color: #dc2626;
      color: #fff;
    }

  </style>
</head>

<body>

  <!-- Navbar -->
  <?php include_once "navber.php"; ?>

  <div class="container py-5">

    <!-- Title -->
    <div class="text-center mb-5">
      <h1 class="page-title">My Bookings</h1>
      <p class="text-muted">View all events you have booked with EventMaster</p>
    </div>

    <div class="row g-4">

      <?php
          include_once "connection.php";

          // Get user ID
          $query="SELECT * FROM user WHERE email='".$_SESSION['email']."'";
          $res=mysqli_query($con,$query);
          $user=mysqli_fetch_array($res);

          // Get bookings
          $query1="SELECT event.*, booking.address AS book_address, booking.*
                   FROM booking 
                   INNER JOIN event ON event.event_id = booking.event_id 
                   WHERE booking.user_id='".$user['user_id']."'
                   ORDER BY booking.booking_id DESC";

          $res1=mysqli_query($con,$query1);

          if(mysqli_num_rows($res1) == 0){
      ?>

      <!-- NO BOOKINGS FOUND -->
      <div class="col-12 text-center py-5">
        <img src="https://cdn-icons-png.flaticon.com/512/4076/4076505.png" width="130">
        <h3 class="mt-3 fw-bold">No Bookings Found</h3>
        <p class="text-muted">You haven't booked any event yet.</p>
        <a href="event.php" class="btn btn-primary px-4">Browse Events</a>
      </div>

      <?php
          } else {

          while($row1 = mysqli_fetch_array($res1)){

              // STATUS DESIGN LOGIC
              $status = $row1['booking_status'];
              if ($status == "Pending") { $statusClass="status-pending"; $icon="⏳"; }
              else if ($status == "Accept") { $statusClass="status-approved"; $icon="✔️"; }
              else if ($status == "Reject") { $statusClass="status-rejected"; $icon="❌"; }
              else if ($status == "Complete") { $statusClass="status-completed"; $icon="🎉"; }
              else { $statusClass="status-pending"; $icon="⏳"; }
      ?>

      <!-- Booking Card -->
      <div class="col-md-4">
        <div class="booking-card">

          <img src="../Admin/img/<?php echo $row1['image']; ?>" class="event-image" alt="Event Image">

          <div class="p-3">
            <h5 class="fw-bold"><?php echo $row1['event_name']; ?></h5>
            <p class="text-muted mb-1">📅 Date: <?php echo $row1['date']; ?></p>
            <p class="text-muted mb-1">📍 Location: <?php echo $row1['book_address']; ?></p>

            <!-- STATUS -->
            <span class="badge-status <?php echo $statusClass; ?>">
              <?php echo $icon . " " . $status; ?>
            </span>

            <div class="mt-3 d-flex gap-2">
              <button class="btn-view" data-bs-toggle="modal" data-bs-target="#viewModal<?php echo $row1['booking_id']; ?>">View</button>

              <?php if($status == "Pending"){ ?>
                <button class="btn-cancel" data-bs-toggle="modal" data-bs-target="#cancelModal<?php echo $row1['booking_id']; ?>">Cancel</button>
              <?php } ?>
            </div>

          </div>
        </div>
      </div>

      <!-- View Modal -->
      <div class="modal fade" id="viewModal<?php echo $row1['booking_id']; ?>" tabindex="-1">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content p-4">
            <h4 class="fw-bold mb-3">Booking Details</h4>
            <p><strong>Event:</strong> <?php echo $row1['event_name']; ?></p>
            <p><strong>Date:</strong> <?php echo $row1['date']; ?></p>
            <p><strong>Location:</strong> <?php echo $row1['book_address']; ?></p>
            <p><strong>Status:</strong> <?php echo $row1['booking_status']; ?></p>
            <p><strong>Description:</strong> <?php echo $row1['description']; ?></p>

            <div class="text-end">
              <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
          </div>
        </div>
      </div>

      <!-- Cancel Modal -->
      <div class="modal fade" id="cancelModal<?php echo $row1['booking_id']; ?>">
        <div class="modal-dialog modal-dialog-centered">
          <div class="modal-content p-4 text-center">
            <h4 class="fw-bold mb-3 text-danger">Cancel Booking?</h4>
            <p>Are you sure you want to cancel this booking?</p>

            <div class="mt-4 d-flex gap-3 justify-content-center">
              <a href="cancel_booking.php?booking_id=<?php echo $row1['booking_id']; ?>">
                <button class="btn btn-danger px-4">Yes, Cancel</button>
              </a>
              <button class="btn btn-secondary px-4" data-bs-dismiss="modal">No</button>
            </div>
          </div>
        </div>
      </div>

      <?php
          } // while end
        } // else end
      ?>
    </div>

  </div>

  <!-- Footer -->
  <?php include_once "footer.php"; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
