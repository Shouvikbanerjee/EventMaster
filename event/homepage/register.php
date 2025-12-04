<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Modern Register</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/css/bootstrap.min.css" rel="stylesheet" />

  <style>
    body {
      background: linear-gradient(135deg, #4f46e5, #06b6d4);
      font-family: "Poppins", sans-serif;
      height: 100vh;
      display: flex;
      align-items: center;
      justify-content: center;
      overflow: hidden;
    }

    /* Glassmorphism Container */
    .glass-card {
      width: 420px;
      padding: 40px;
      border-radius: 25px;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      animation: slideUp 0.7s ease;
    }

    @keyframes slideUp {
      from { opacity: 0; transform: translateY(40px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .title {
      font-size: 2rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 25px;
      color: #fff;
    }

    /* Modern Input Fields */
    .form-control {
      height: 48px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, 0.35);
      color: #fff;
      padding-left: 15px;
    }

    .form-control::placeholder {
      color: #e5e5e5;
    }

    .form-control:focus {
      box-shadow: 0 0 10px rgba(255,255,255,0.4);
      border-color: #fff;
      background: rgba(255, 255, 255, 0.35);
      color: #fff;
    }

    /* Modern Button */
    .btn-modern {
      width: 100%;
      height: 48px;
      background: #fff;
      color: #4f46e5;
      border-radius: 14px;
      font-size: 1rem;
      font-weight: 700;
      border: none;
      transition: 0.3s;
    }

    .btn-modern:hover {
      background: #f1f1f1;
      transform: translateY(-2px);
    }

    .link-text {
      text-align: center;
      margin-top: 15px;
      font-size: 0.95rem;
      color: #fff;
    }

    .link-text a {
      color: #fff;
      font-weight: 600;
      text-decoration: none;
    }

  </style>
</head>
<body>

  <div class="glass-card">
      <div class="text-center mb-4">
          <div class="d-flex justify-content-center mb-2">
            <div class="d-flex gap-2">
                <div style="width:20px;height:20px;background:#ff4d4d;border-radius:50%;"></div>
                <div style="width:20px;height:20px;background:#4dabf7;border-radius:50%;"></div>
                <div style="width:20px;height:20px;background:#4ade80;border-radius:50%;"></div>
                <div style="width:20px;height:20px;background:#facc15;border-radius:50%;"></div>
            </div>
          </div>
          <h5 class="logo-text text-white">EventMaster</h5>
        </div>
    <h2 class="title">Create Account</h2>

    <form action="register_data.php" method="POST">
      
      <div class="mb-3">
        <input type="text" class="form-control" id="name" name="name" placeholder="Full Name" required>
      </div>

      <div class="mb-3">
        <input type="text" class="form-control" id="address" name="address" placeholder="Address" required>
      </div>

      <div class="mb-3">
        <input type="email" class="form-control" id="email" name="email" placeholder="Email Address" required>
      </div>

      <div class="mb-3">
        <input type="tel" class="form-control" id="phone" name="phone" placeholder="Phone Number" required>
      </div>

      <div class="mb-3">
        <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
      </div>

      <button type="submit" class="btn-modern">Register</button>
    </form>

    <div class="link-text">
      Already have an account? <a href="login.php">LOGIN</a>
    </div>
  </div>

</body>
</html>
