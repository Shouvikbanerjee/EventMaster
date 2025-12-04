<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>FAQ | EventMaster</title>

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
     

      .faq-header {
        background: linear-gradient(135deg, #051d72ff, #237ce1ff);
        padding: 100px 0px;
        color: #fff;
        text-align: center;
        margin-top: 70px;
      }

      .faq-box {
        border-radius: 12px;
        background: #fff;
        padding: 25px;
        margin-bottom: 15px;
        box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        transition: all 0.3s ease;
      }

      .faq-box:hover {
        transform: translateY(-3px);
      }
  </style>
</head>
<body>

<!-- Navbar -->
<?php include_once "navber.php"; ?>

<section class="faq-header">
  <h1 class="fw-bold">Frequently Asked Questions</h1>
  <p>Your questions answered — quick and easy!</p>
</section>

<div class="container py-5">
  <div class="accordion" id="faqAccordion">

    <div class="accordion-item faq-box">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
          What is EventMaster?
        </button>
      </h2>
      <div id="faq1" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          EventMaster is a complete event management platform where users can browse, book, and manage events effortlessly.
        </div>
      </div>
    </div>

    <div class="accordion-item faq-box">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
          How do I book an event?
        </button>
      </h2>
      <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Go to the Events page, select your preferred event, and click on the "Book Now" button.
        </div>
      </div>
    </div>

    <div class="accordion-item faq-box">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
          Can I cancel my booking?
        </button>
      </h2>
      <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Yes, you can cancel your booking from the "My Bookings" section. Cancellation terms may apply.
        </div>
      </div>
    </div>

    <div class="accordion-item faq-box">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
          How can I contact support?
        </button>
      </h2>
      <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          You can reach us through the Contact Us page. Our team typically responds within 24 hours.
        </div>
      </div>
    </div>

    <div class="accordion-item faq-box">
      <h2 class="accordion-header">
        <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
          Do you offer event customization?
        </button>
      </h2>
      <div id="faq5" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
        <div class="accordion-body">
          Yes! EventMaster partners offer custom decorations, catering, and tailor-made packages.
        </div>
      </div>
    </div>

  </div>
</div>

<!-- Footer -->
<?php include_once "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
