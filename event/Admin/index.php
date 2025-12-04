<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>EventMaster - Welcome</title>

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet">

  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      margin: 0;
      height: 100vh;
      overflow: hidden;
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(to bottom right, #053732ec, #01081dff, #540d05ff);
      background-size: 300% 300%;
      animation: animateBG 12s ease infinite;
      position: relative;
    }

    @keyframes animateBG {
      0% { background-position: 0 50%; }
      50% { background-position: 100% 50%; }
      100% { background-position: 0 50%; }
    }

    /* Floating Circles */
    .circle {
      position: absolute;
      border-radius: 50%;
      background: rgba(255, 255, 255, 0.15);
      animation: floatUp 10s infinite ease-in-out;
    }

    @keyframes floatUp {
      0% { transform: translateY(0); opacity: 0.5; }
      50% { transform: translateY(-50px); opacity: 1; }
      100% { transform: translateY(0); opacity: 0.5; }
    }

    /* Responsive Circles */
    .c1 { width: 20vw; height: 20vw; top: 70%; left: 10%; min-width: 70px; min-height: 70px; }
    .c2 { width: 25vw; height: 25vw; top: 20%; left: 80%; min-width: 90px; min-height: 90px; }
    .c3 { width: 15vw; height: 15vw; top: 50%; left: 50%; min-width: 60px; min-height: 60px; }
    .c4 { width: 22vw; height: 22vw; top: 10%; left: 20%; min-width: 80px; min-height: 80px; }

    .center-box {
      position: absolute;
      top: 50%;
      left: 50%;
      transform: translate(-50%, -50%);
      color: white;
      text-align: center;
      padding: 0 15px;
      width: 100%;
    }

    .logo-text {
      font-size: clamp(36px, 8vw, 70px);
      font-weight: 800;
      letter-spacing: 2px;
      opacity: 0;
      background: linear-gradient(90deg, #60a5fa, #a78bfa, #c084fc);
      -webkit-background-clip: text;
      color: transparent;
    }

    .tagline {
      font-size: clamp(14px, 3.5vw, 24px);
      margin-top: 10px;
      opacity: 0;
    }

    .btn-start {
      padding: 12px 32px;
      font-size: clamp(14px, 3.5vw, 20px);
      margin-top: 25px;
      border-radius: 12px;
      background: linear-gradient(90deg, #2563eb, #7c3aed);
      border: none;
      color: white;
      font-weight: 600;
      opacity: 0;
      transition: 0.4s;
    }

    .btn-start:hover {
      transform: scale(1.05);
      box-shadow: 0 0 18px rgba(124,58,237,0.5);
    }

    /* For small screens adjustments */
    @media (max-width: 480px) {
      body { overflow: hidden; }
      .circle { opacity: 0.25; }
    }

  </style>
</head>

<body>

<!-- Floating Circles -->
<div class="circle c1"></div>
<div class="circle c2"></div>
<div class="circle c3"></div>
<div class="circle c4"></div>

<!-- MAIN CONTENT -->
<div class="center-box">
  <h1 class="logo-text" id="logoText">EventMaster</h1>
  <p class="tagline" id="tagline">Create • Manage • Celebrate</p>

  <a href="home.php">
    <button class="btn-start" id="startBtn">Enter Now</button>
  </a>
</div>

<!-- GSAP Animation Library -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/gsap/3.12.2/gsap.min.js"></script>

<script>
  gsap.to("#logoText", { opacity: 1, duration: 1.4, y: -20, ease: "power3.out" });
  gsap.to("#tagline", { opacity: 1, duration: 1.4, delay: 1, y: -10, ease: "power3.out" });
  gsap.to("#startBtn", { opacity: 1, duration: 1.4, delay: 2, y: -5, ease: "power3.out" });
</script>

</body>
</html>
