<?php

    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EventMaster - Event</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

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
    .gallery-header {
      text-align: center;
      padding: 90px 50px 10px;
    }

    .gallery-header h1 {
      font-size: 2.8rem;
      font-weight: 700;
      background: linear-gradient(120deg, #4f46e5, #06b6d4);
      -webkit-background-clip: text;
      color: transparent;
    }

    .gallery-header p {
      font-size: 1.1rem;
      color: #555;
    }

     .event-card {
      border-radius: 18px;
      overflow: hidden;
      background: #ffffff;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      transition: 0.35s ease;
    }
    .event-card:hover {
      transform: translateY(-8px);
      box-shadow: 0 15px 40px rgba(0,0,0,0.12);
    }
    .event-img {
      height: 220px;
      object-fit: cover;
      width: 100%;
    }

  </style>
</head>

<body>

<!--Navber -->
    <?php include_once "navber.php";?>
  <!-- HEADER -->
  <div class="gallery-header fade-in">
    <h1>Our Events</h1>
    <p>Explore the moments that made our events unforgettable.</p>
  </div>

  <section class="container my-5" id="events">
   

    <div class="row g-4 justify-content-center">
       <?php

          include_once "connection.php";
          $query="select * from event";
          $res=mysqli_query($con,$query);
          while($row=mysqli_fetch_array($res))
            {
      ?>
      <div class="col-md-6 col-lg-4">
        <div class="event-card">
           <img src="../Admin/img/<?php echo $row['image']; ?>" class="event-img">

          <div class="p-3">
            <h5 class="fw-bold"><?php echo $row['event_name'] ?></h5>
            <p class="text-muted"><?php echo $row['description'] ?></p>
            <p class="text-primary">Price : <?php echo $row['price'] ?></p>
             <div class="row g-2">
              <div class="col-md-6">
                 <?php
                    if (isset($_SESSION['email'])) {
                ?>
                  <a href="book.php?event_id=<?php echo $row['event_id']; ?>&email=<?php echo $_SESSION['email']; ?>" class="w-100 text-decoration-none">
                       <button class="btn btn-outline-primary w-100 rounded-pill d-flex align-items-center justify-content-center gap-2">
                      <img src="https://cdn-icons-png.flaticon.com/512/1828/1828817.png" 
                          width="20" height="20" alt="Book Icon">
                      Book Now
                    </button>
                  </a>
                <?php
                    }
                ?>
              </div>
              <div class="col-md-6">
                  <a href="tel:9749497770" class="w-100 text-decoration-none">
                    <button class="btn btn-outline-primary w-100 rounded-pill d-flex align-items-center justify-content-center gap-2">
                      <img src="https://cdn-icons-png.flaticon.com/512/597/597177.png" 
                          width="18" height="18" alt="Call Icon">
                      Call Now
                    </button>
                  </a>
              </div>
          </div>
          </div>
         
        </div>
      </div>

        <?php
             }
          ?>
      </div>
    </div>
  </section>

   <!-- Footer -->
    <?php include_once "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

