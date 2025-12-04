
<?php




  if (isset($_SESSION['email'])) {
   include_once "connection.php";
  $query="select * from user where email='".$_SESSION['email']."'";
  $res=mysqli_query($con,$query);
  $row=mysqli_fetch_array($res);
}
  

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EventMaster</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    .modal-content {
      border-radius: 15px;
    }
    .modal-title {
      font-weight: bold;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top bg-white shadow-sm">
  <div class="container">
    <a class="navbar-brand fs-3 text-primary" href="#">EventMaster</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
      <span class="navbar-toggler-icon"></span>
    </button>

    <div class="collapse navbar-collapse" id="navMenu">
      <ul class="navbar-nav ms-auto gap-3">
        <li class="nav-item"><a class="nav-link fw-semibold" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="index.php#about">About</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="index.php#gallery">Gallery</a></li>
        <li class="nav-item"><a class="nav-link fw-semibold" href="index.php#contact">Contact Us</a></li>

        <?php if (isset($_SESSION['email'])) { ?>
            <!-- When user is logged in -->
            <li class="nav-item">
              <a class="nav-link fw-semibold" href="booking.php">My Bookings</a>
            </li>

            <!-- Profile opens modal -->
            <li class="nav-item">
              <a class="nav-link fw-semibold d-flex align-items-center gap-1" 
                href="#" data-bs-toggle="modal" data-bs-target="#profileModal">
                <i class="bi bi-person-circle fs-5"></i> Profile
              </a>
            </li>


        

        <?php } else { ?>
            <!-- When user is NOT logged in -->
            <li class="nav-item">
              <a class="btn btn-primary rounded-pill px-4" href="login.php">Login</a>
            </li>
        <?php } ?>
      </ul>
    </div>
  </div>
</nav>


<!-- PROFILE MODAL -->
<?php if (isset($_SESSION['email'])) { ?>
<div class="modal fade" id="profileModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content p-3">
      <div class="modal-header">
        <h5 class="modal-title">My Profile</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        <div class="d-flex flex-column gap-2">
            <p><strong>Name:</strong> <?php echo $row['name']; ?></p>
            <p><strong>Email:</strong> <?php echo $row['email']; ?></p>
            <p><strong>Phone:</strong> <?php echo $row['phone']; ?></p>
        </div>
      </div>

      <div class="modal-footer">
        <a href="logout.php" class="btn btn-danger">Logout</a>
        <button class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
      </div>

    </div>
  </div>
</div>
<?php } ?>




</body>
</html>
