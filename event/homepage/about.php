<?php

    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EventMaster -About </title>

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
    /* Hero Section */
    .hero {
      background: linear-gradient(135deg, #4f46e5, #06b6d4);
      padding: 80px 20px;
      color: #fff;
      text-align: center;
    }

    .hero h1 {
      font-size: 3rem;
      font-weight: 700;
      margin-bottom: 15px;
    }

    .hero p {
      font-size: 1.2rem;
      opacity: 0.9;
    }

    /* Section Titles */
    .section-title {
      font-size: 2rem;
      font-weight: 700;
      color: #1e1e2d;
      margin-bottom: 15px;
      text-align: center;
    }

    .section-subtitle {
      text-align: center;
      margin-bottom: 40px;
      color: #6c6c7c;
    }

    /* Animation for image */
    @keyframes floatImage {
      0% { transform: translateY(0px); }
      50% { transform: translateY(-18px); }
      100% { transform: translateY(0px); }
    }

    .about-img {
      width: 100%;
      border-radius: 20px;
      animation: floatImage 3s ease-in-out infinite;
      box-shadow: 0 10px 28px rgba(0,0,0,0.15);
    }

    /* Fade-in effect */
    .fade-in {
      opacity: 0;
      animation: fadeInEffect 1.2s forwards ease-in-out;
    }

    @keyframes fadeInEffect {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Feature Cards */
    .feature-card {
      background: #fff;
      padding: 25px;
      border-radius: 18px;
      text-align: center;
      box-shadow: 0 8px 25px rgba(0,0,0,0.1);
      transition: 0.3s ease;
      border-top: 4px solid #4f46e5;
    }

    .feature-card:hover {
      transform: translateY(-6px);
      box-shadow: 0px 5px 15px 0px hsla(204, 52%, 53%, 0.71);
    }

    .mission-box {
      background: #fff;
      padding: 30px;
      border-radius: 18px;
      box-shadow: 0 10px 30px rgba(0,0,0,0.08);
      margin-bottom: 25px;
    }
    .mission-box:hover{
       box-shadow: 0px 5px 15px 0px hsla(204, 52%, 53%, 0.71); 
    }
    .choose-item {
      padding: 20px;
      border-left: 4px solid #4f46e5;
      margin-bottom: 20px;
      background: #fff;
      border-radius: 12px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.08);
    }

    .choose-item:hover{
      box-shadow: 0px 5px 15px 0px hsla(204, 52%, 53%, 0.71); 
    }
  </style>
</head>
<body>
    <!-- Navbar -->
  <?php include_once "navber.php";?>

  <!-- HERO SECTION -->
  <section class="hero fade-in">
    <h1>About EventMaster</h1>
    <p>Your trusted platform for seamless event planning & management.</p>
  </section>

  <!-- ABOUT CONTENT WITH IMAGE -->
  <div class="container py-5 fade-in">

    <div class="row align-items-center mb-5">
      <div class="col-md-6">
        <h2 class="section-title text-start">Who We Are</h2>
        <p class="section-subtitle text-start">
          EventMaster is a smart event management system designed to make event planning effortless.
        </p>

        <div class="mission-box">
          <p>
            At Event Master, we help individuals, organizations,
            and businesses create unforgettable events with ease —
            from weddings and concerts to corporate conferences.
          </p>
        </div>
      </div>

      <!-- Animated Image -->
      <div class="col-md-6 text-center">
        <img src="https://images.pexels.com/photos/3184418/pexels-photo-3184418.jpeg"
        class="about-img" alt="Event Management">
      </div>
    </div>

    <!-- Mission & Vision -->
    <div class="row mt-4 fade-in">
      <div class="col-md-6">
        <div class="mission-box">
          <h4>🎯 Our Mission</h4>
          <p>
            To simplify event management with innovative tools that
            empower users to create remarkable experiences.
          </p>
        </div>
      </div>

      <div class="col-md-6">
        <div class="mission-box">
          <h4>🚀 Our Vision</h4>
          <p>
            To become the world's most trusted and advanced event
            management platform through innovation and reliability.
          </p>
        </div>
      </div>
    </div>

    <!-- Features -->
    <h2 class="section-title mt-5 fade-in">What We Do</h2>
    <p class="section-subtitle fade-in">Powerful tools to bring every event to life.</p>

    <div class="row g-4 fade-in">
      <div class="col-md-4">
        <div class="feature-card">
          <h5>Event Planning</h5>
          <p>Simplify event scheduling and organization with our smart tools.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="feature-card">
          <h5>Vendor Management</h5>
          <p>Connect with trusted vendors and manage bookings seamlessly.</p>
        </div>
      </div>

      <div class="col-md-4">
        <div class="feature-card">
          <h5>Guest Registration</h5>
          <p>Manage invites, RSVPs, and attendance with ease.</p>
        </div>
      </div>
    </div>

    <!-- Why Choose Us -->
    <h2 class="section-title mt-5 fade-in">Why Choose <span class="text-primary">EventMaster</span>?</h2>

    <div class="choose-item fade-in">
      <h6>✔ Easy & User-Friendly Design</h6>
      <p>Built for both beginners and professionals.</p>
    </div>

    <div class="choose-item fade-in">
      <h6>✔ All-in-One Event Solution</h6>
      <p>Everything you need in one powerful platform.</p>
    </div>

    <div class="choose-item fade-in">
      <h6>✔ 24/7 Customer Support</h6>
      <p>We are always here to help you manage your events smoothly.</p>
    </div>

  </div>
<!-- Footer -->
  <?php include_once "footer.php"; ?>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
