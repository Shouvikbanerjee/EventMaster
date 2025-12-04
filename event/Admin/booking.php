<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("location:login.php");
    exit();
}
?>

<?php include_once "connection.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Booking | EventMaster</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css">
  
  <style>
    body { background: linear-gradient(to right, #f1f2f6, #dfe4ea); }
    .main-content {
      background: white;
      border-radius: 20px;
      box-shadow: 0 8px 30px rgba(0,0,0,0.1);
      padding: 30px;
    }
    .table thead { background: #1e272e; color: white; }
    .btn-sm { border-radius: 6px; padding: 5px 10px; }
  </style>
</head>

<body>

<div class="container-fluid">
  <div class="row">

    <?php include_once "sidenav.php"; ?>

    <main class="col-md-10 ms-sm-auto main-content">
      
      <div class="topbar d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark">📦 All Bookings</h3>
        <button class="btn btn-outline-primary rounded-pill" onclick="location.reload();">
          <i class="bi bi-arrow-clockwise"></i> Refresh
        </button>
      </div>

      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Customer</th>
              <th>Email</th>
              <th>Phone</th>
              <th>Address</th>
              <th>Event</th>
              <th>Status</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>
          <?php
          $count = 1;

          $res = mysqli_query($con, " 
              SELECT event.*, booking.address as book_address, booking.*, user.*
              FROM booking
              INNER JOIN event ON event.event_id = booking.event_id
              INNER JOIN user ON user.user_id = booking.user_id
              ORDER BY booking_id DESC
          ");

          while($row = mysqli_fetch_array($res)) {
          ?>

            <tr>
              <td><?php echo $count++; ?></td>
              <td><?php echo $row['name']; ?></td>
              <td><?php echo $row['email']; ?></td>
              <td><?php echo $row['phone']; ?></td>
              <td><?php echo $row['book_address']; ?></td>
              <td><?php echo $row['event_name']; ?></td>

              <td>
                <?php 
                  if($row['booking_status']=="Pending") 
                      echo "<span class='badge bg-warning text-dark'>Pending</span>";
                  elseif($row['booking_status']=="Accept") 
                      echo "<span class='badge bg-success'>Approved</span>";
                  elseif($row['booking_status']=="Complete") 
                      echo "<span class='badge bg-primary'>Completed</span>";
                  else 
                      echo "<span class='badge bg-danger'>Cancelled</span>";
                ?>
              </td>

              <td class="d-flex gap-2">

                <!-- VIEW -->
                <button class="btn btn-sm btn-primary view-order-btn"
                  data-bs-toggle="modal" 
                  data-bs-target="#viewOrderModal"
                  data-customer="<?php echo $row['name']; ?>"
                  data-email="<?php echo $row['email']; ?>"
                  data-phone="<?php echo $row['phone']; ?>"
                  data-address="<?php echo $row['book_address']; ?>"
                  data-items="<?php echo $row['event_name']; ?>"
                  data-total="<?php echo $row['price']; ?>"
                  data-date="<?php echo $row['date']; ?>"
                  data-time="<?php echo $row['time']; ?>"
                >
                  <i class="bi bi-eye"></i>
                </button>

                <!-- ACCEPT -->
                <?php if($row['booking_status']=="Pending") { ?>
                <a href="update_booking.php?id=<?php echo $row['booking_id']; ?>&status=Accept" 
                   class="btn btn-sm btn-success">
                   <i class="bi bi-check2-circle"></i>
                </a>
                <?php } ?>

                <!-- CANCEL -->
                <?php if($row['booking_status']=="Pending") { ?>
                <a href="update_booking.php?id=<?php echo $row['booking_id']; ?>&status=Reject" 
                   class="btn btn-sm btn-danger">
                   <i class="bi bi-x-circle"></i>
                </a>
                <?php } ?>

                <!-- COMPLETE (OTP Modal) -->
                <?php if($row['booking_status']=="Accept") { ?>
                <button class="btn btn-sm btn-primary complete-btn"
                  data-bs-toggle="modal" 
                  data-bs-target="#otpModal"
                  data-bookingid="<?php echo $row['booking_id']; ?>"
                  data-email="<?php echo $row['email']; ?>"
                >
                  <i class="bi bi-check-all"></i>
                </button>
                <?php } ?>

              </td>
            </tr>

          <?php } ?>
          </tbody>

        </table>
      </div>

    </main>
  </div>
</div>


<!-- VIEW MODAL -->
<div class="modal fade" id="viewOrderModal" tabindex="-1">
  <div class="modal-dialog modal-lg">
    <div class="modal-content rounded-4">

      <div class="modal-header bg-info text-white">
        <h5 class="modal-title">Booking Details</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p><strong>Customer:</strong> <span id="modalCustomer"></span></p>
        <p><strong>Email:</strong> <span id="modalEmail"></span></p>
        <p><strong>Phone:</strong> <span id="modalPhone"></span></p>
        <p><strong>Address:</strong> <span id="modalAddress"></span></p>
        <p><strong>Event:</strong> <span id="modalItems"></span></p>
        <p><strong>Total:</strong> ₹<span id="modalTotal"></span></p>
        <p><strong>Booking Date:</strong> <span id="modalDate"></span></p>
        <p><strong>Booking Time:</strong> <span id="modalTime"></span></p>
      </div>

      <div class="modal-footer">
        <button class="btn btn-light" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>



<!-- OTP MODAL -->
<div class="modal fade" id="otpModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content rounded-4">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Verify OTP</h5>
        <button class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <p>OTP sent to:</p>
        <h6 id="otpEmail" class="fw-bold text-dark"></h6>

        <input type="hidden" id="otpBookingId">

        <label class="mt-3 fw-semibold">Enter OTP</label>
        <input type="text" id="enteredOtp" class="form-control" placeholder="Enter OTP">

        <p class="mt-3 text-primary fw-bold">
          Your OTP: <span id="showOtp"></span>
        </p>
      </div>

      <div class="modal-footer">
        <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-success" onclick="verifyOTP()">Verify</button>
      </div>

    </div>
  </div>
</div>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
let generatedOTP = "";

// VIEW MODAL
document.querySelectorAll('.view-order-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    document.getElementById('modalCustomer').textContent = btn.dataset.customer;
    document.getElementById('modalEmail').textContent = btn.dataset.email;
    document.getElementById('modalPhone').textContent = btn.dataset.phone;
    document.getElementById('modalAddress').textContent = btn.dataset.address;
    document.getElementById('modalItems').textContent = btn.dataset.items;
    document.getElementById('modalTotal').textContent = btn.dataset.total;
    document.getElementById('modalDate').textContent = btn.dataset.date;
    document.getElementById('modalTime').textContent = btn.dataset.time;
  });
});


// OTP SEND + MODAL OPEN
document.querySelectorAll('.complete-btn').forEach(btn => {
  btn.addEventListener('click', () => {

    let email = btn.dataset.email;
    let bookingId = btn.dataset.bookingid;

    document.getElementById("otpEmail").textContent = email;
    document.getElementById("otpBookingId").value = bookingId;

    // Generate OTP
    generatedOTP = Math.floor(1000 + Math.random() * 9000);

    // Show OTP inside modal
    document.getElementById("showOtp").textContent = generatedOTP;

    // Send OTP via email
    fetch("send_otp.php", {
      method: "POST",
      headers: { "Content-Type": "application/x-www-form-urlencoded" },
      body: "email=" + email + "&otp=" + generatedOTP
    });
  });
});


// OTP VERIFY
function verifyOTP() {
  let entered = document.getElementById("enteredOtp").value;

  if (entered == generatedOTP) {
    let bookingId = document.getElementById("otpBookingId").value;
    window.location.href = "update_booking.php?id=" + bookingId + "&status=Complete";
  } else {
    alert("Invalid OTP! Please try again.");
  }
}

</script>

</body>
</html>
