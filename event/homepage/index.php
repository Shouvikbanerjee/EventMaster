<?php

  session_start();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EventMaster - Home</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />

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
.about-section {
  padding: 80px 20px;
}

.about-container {
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 40px;
  max-width: 1200px;
  margin: auto;
  flex-wrap: wrap;
}

.about-image img {
  width: 100%;
  max-width: 500px;
  border-radius: 20px;
  box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

.about-content {
  max-width: 600px;
}

.about-content h2 {
  font-size: 2.5rem;
  font-weight: 700;
}

.about-content p {
  font-size: 1.1rem;
  color: #555;
}

.about-btn {
  display: inline-block;
  margin-top: 20px;
  padding: 12px 28px;
  background: linear-gradient(115deg, #1912a0ff, #06b6d4);

  color: #fff;
  border-radius: 50px;
  text-decoration: none;
  font-weight: 600;
  transition: 0.3s;
}

.about-btn:hover {
  background: #3b37b1;
}

/* Responsive */
@media (max-width: 768px) {
  .about-container {
    flex-direction: column;
    text-align: center;
  }

  .about-content h2 {
    font-size: 2rem;
  }

  .about-content p {
    font-size: 1rem;
  }
}


    /* Hero Section */
    .hero-section {
      min-height: 90vh;
      background: linear-gradient(115deg, rgba(25, 25, 25, 0.85), rgba(0, 0, 0, 0.85)),
              url('download (8).jpg') no-repeat center center/cover;
      color: white;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 40px 20px;
      text-align: center;
    }
    .hero-title {
      font-size: 3.2rem;
      font-weight: 800;
      color:rgba(16, 117, 121, 1);
    }

    @media (max-width: 768px) {
      .hero-title {
        font-size: 2.3rem;
      }
    }

  .gallery-img {
    transition: 0.3s ease;
    height: 220px;
    width: 100%;
    object-fit: cover;
  }
  .gallery-img:hover {
    transform: scale(1.05);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  }


    /* Event Cards */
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
    .h55:hover{
      box-shadow:0px 5px 15px 0px hsla(204, 52%, 53%, 0.71);
    }
    /* Footer */
    footer {
      background: #1e293b;
      color: #fff;
      padding: 25px 0;
      margin-top: 50px;
    }
  </style>
</head>
<body>

  <!-- Navbar -->
  <?php include_once "navber.php";?>

  <!-- Hero Section -->
  <section class="hero-section">
    <div class="container">
      <h1 class="hero-title">Discover & Manage Events Seamlessly</h1>
      <p class="mt-3 fs-5 opacity-75">Explore events, register instantly, and manage your bookings effortlessly.</p>
      <a href="#events" class="btn btn-outline-info btn-lg mt-4 px-5 py-2 rounded-pill fw-semibold">
        Explore Events
      </a>
    </div>
  </section>

  <?php

      include_once "connection.php";
      $query="select * from event  LIMIT 3";
      $res=mysqli_query($con,$query);


      

  ?>
  <!-- Upcoming Events -->
  <section class="container my-5" id="events">
    <h2 class="section-title text-center fw-bold mb-4">Explore <span class="text-primary">Events</span></h2>

    
    
   
    <div class="row g-4 justify-content-center">
      <?php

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
     <div class="text-center">
        <a href="event.php" class="about-btn ">
          More Events
        </a>
      </div>
  </section>
    

 <section class="about-section" id="about">
  <div class="about-container">
    <div class="about-image">
      <img src="https://images.unsplash.com/photo-1529626455594-4ff0802cfb7e?auto=format&fit=crop&w=900&q=60" alt="Event Team">
    </div>

    <div class="about-content">
      <h2>About <span class="text-primary">EventMaster</span></h2>
      <p>
        EventMaster is a modern event management platform designed to simplify the way events are planned,
        organized, and executed. Whether it's weddings, corporate conferences, concerts, or private parties —
        we provide powerful tools to make your event seamless and memorable.
      </p>

      <p>
        With a perfect blend of technology and creativity, EventMaster helps users manage vendors, track bookings,
        monitor budgets, and deliver world-class event experiences effortlessly.
      </p>

      <a href="about.php" class="about-btn">Learn More</a>
    </div>
  </div>
</section>


   <!-- GALLERY SECTION -->
<section class="py-5" id="gallery" style="background:#ffffff;">
  <div class="container">

    <h2 class="text-center fw-bold mb-3" style="color:#1e1e2d;"><span class="text-primary">Event</span> Gallery</h2>
    <p class="text-center text-muted mb-5" style="max-width:650px;margin:auto;">
      A glimpse of our memorable events, workshops, meetups, and celebrations.
    </p>

    <div class="row g-3" id="lightgallery">

      <!-- Image 1 -->
      <div class="col-6 col-md-4 col-lg-3">
        <a href="images.jpeg" class="gallery-item">
          <img src="images.jpeg"
               class="img-fluid rounded-4 shadow-sm gallery-img">
        </a>
      </div>

      <!-- Image 2 -->
      <div class="col-6 col-md-4 col-lg-3">
        <a href="download (4).jpeg" class="gallery-item">
          <img src="download (4).jpeg"
               class="img-fluid rounded-4 shadow-sm gallery-img">
        </a>
      </div>

      <!-- Image 3 -->
      <div class="col-6 col-md-4 col-lg-3">
        <a href="download (3).jpeg" class="gallery-item">
          <img src="download (3).jpeg"
               class="img-fluid rounded-4 shadow-sm gallery-img">
        </a>
      </div>

      <!-- Image 4 -->
      <div class="col-6 col-md-4 col-lg-3">
        <a href="download (1).jpeg" class="gallery-item">
          <img src="download (1).jpeg"
               class="img-fluid rounded-4 shadow-sm gallery-img">
        </a>
      </div>

      <!-- Image 5 -->
      <div class="col-6 col-md-4 col-lg-3">
        <a href="download (2).jpeg" class="gallery-item">
          <img src="download (2).jpeg"
               class="img-fluid rounded-4 shadow-sm gallery-img">
        </a>
      </div>

      <!-- Image 6 -->
      <div class="col-6 col-md-4 col-lg-3">
        <a href="download.jpeg" class="gallery-item">
          <img src="download.jpeg"
               class="img-fluid rounded-4 shadow-sm gallery-img">
        </a>
      </div>
     
    </div>
      <div class="text-center">
        <a href="gallery.php" class="btn btn-outline-primary btn-lg mt-4 px-5 py-2 rounded-pill fw-semibold">
          Explore Gallery
        </a>
      </div>

  </div>
</section>

  <!-- HOW EVENTMASTER WORKS SECTION -->
<section class="py-5" id="how-it-works" style="background:#ffffff;">
  <div class="container">

    <h2 class="text-center fw-bold mb-3" style="color:#1e1e2d;">How <span class="text-primary">EventMaster</span> Works</h2>
    <p class="text-center text-muted mb-5" style="max-width:650px;margin:auto;">
      EventMaster makes it easy to discover, book, and enjoy events with a seamless experience.
    </p>

    <div class="row g-4">

      <!-- Step 1 -->
      <div class="col-md-4 h55">
        <div class="text-center p-4 rounded-4 shadow-sm bg-light h-100">
          <div class="mb-3">
            <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
              style="width:70px;height:70px;font-size:30px;">
              <i class="bi bi-search"></i>
            </span>
          </div>
          <h4 class="fw-bold">1. Browse Events</h4>
          <p class="text-muted">
            Explore a wide range of events—from concerts and tech meets to workshops and festivals.
          </p>
        </div>
      </div>

      <!-- Step 2 -->
      <div class="col-md-4 h55">
        <div class="text-center p-4 rounded-4 shadow-sm bg-light h-100">
          <div class="mb-3">
            <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
              style="width:70px;height:70px;font-size:30px;">
              <i class="bi bi-calendar-check"></i>
            </span>
          </div>
          <h4 class="fw-bold">2. Book Instantly</h4>
          <p class="text-muted">
            Select an event, choose your preferred options, and confirm your booking instantly.
          </p>
        </div>
      </div>

      <!-- Step 3 -->
      <div class="col-md-4 h55">
        <div class="text-center p-4 rounded-4 shadow-sm bg-light h-100">
          <div class="mb-3">
            <span class="rounded-circle bg-primary text-white d-inline-flex align-items-center justify-content-center"
              style="width:70px;height:70px;font-size:30px;">
              <i class="bi bi-emoji-smile"></i>
            </span>
          </div>
          <h4 class="fw-bold">3. Enjoy the Event</h4>
          <p class="text-muted">
            Arrive at the venue, show your confirmation, and enjoy a memorable event experience.
          </p>
        </div>
      </div>

    </div>
  </div>
</section>


  <!-- CONTACT US SECTION -->
<section id="contact" class="py-5" style="background:#f0f4ff;">
  <div class="container">

    <h2 class="text-center fw-bold mb-4" style="color:#1e1e2d;">Contact Us</h2>
    <p class="text-center text-muted mb-5" style="max-width:600px;margin:auto;">
      Have questions or need assistance? Feel free to reach out using the form below.
    </p>

    <div class="row g-4">

      <!-- Contact Info -->
      <div class="col-lg-4">
        <div class="p-4 rounded-4 shadow-sm bg-white h-100">
          <h5 class="fw-bold mb-3">Get in Touch</h5>

          <div class="d-flex align-items-start mb-3">
            <div class="me-3">
              <span class="bg-primary text-white p-2 rounded-circle">
                <i class="bi bi-envelope"></i>
              </span>
            </div>
            <div>
              <h6 class="fw-semibold mb-1">Email</h6>
              <p class="text-muted mb-0">support@eventmaster.com</p>
            </div>
          </div>

          <div class="d-flex align-items-start mb-3">
            <div class="me-3">
              <span class="bg-primary text-white p-2 rounded-circle">
                <i class="bi bi-telephone"></i>
              </span>
            </div>
            <div>
              <h6 class="fw-semibold mb-1">Phone</h6>
              <p class="text-muted mb-0">+91 9749497770</p>
            </div>
          </div>

          <div class="d-flex align-items-start">
            <div class="me-3">
              <span class="bg-primary text-white p-2 rounded-circle">
                <i class="bi bi-geo-alt"></i>
              </span>
            </div>
            <div>
              <h6 class="fw-semibold mb-1">Address</h6>
              <p class="text-muted mb-0">Kolkata, West Bengal, India</p>
            </div>
          </div>
        </div>
      </div>

      <!-- Contact Form -->
      <div class="col-lg-8">
        <div class="p-4 rounded-4 shadow-sm bg-white">
          <form action="message_data.php" method="POST">
            <div class="row g-3">

              <div class="col-md-6">
                <label class="form-label fw-semibold">Full Name</label>
                <input type="text" class="form-control form-control-lg" name="name" id="name" placeholder="Enter your name" required>
              </div>

              <div class="col-md-6">
                <label class="form-label fw-semibold">Email</label>
                <input type="email" class="form-control form-control-lg" name="email" id="email" placeholder="Enter email" required>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold">Subject</label>
                <input type="text" class="form-control form-control-lg" name="subject" id="subject" placeholder="Enter subject" required>
              </div>

              <div class="col-12">
                <label class="form-label fw-semibold">Message</label>
                <textarea rows="5" class="form-control form-control-lg" name="message" id="message" placeholder="Type your message here" required></textarea>
              </div>

              <div class="col-12">
                <button class="btn btn-primary btn-lg px-5 rounded-pill w-100">
                  Send Message
                </button>
              </div>

            </div>
          </form>
        </div>
      </div>

    </div>
  </div>
</section>

  <!-- Footer -->
  <?php include_once "footer.php"; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
