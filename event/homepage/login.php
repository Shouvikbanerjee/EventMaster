<?php
session_start();
include_once "connection.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query_str = "SELECT * FROM user WHERE email = '$email'";
    $res = mysqli_query($con, $query_str);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_array($res);

        if ($password == $row['password']) {
            $_SESSION['email'] = $row['email'];
            header("Location:index.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Event Login</title>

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

    /* Glassmorphism Card */
    .glass-card {
      width: 420px;
      padding: 40px;
      border-radius: 25px;
      background: rgba(255, 255, 255, 0.15);
      backdrop-filter: blur(12px);
      -webkit-backdrop-filter: blur(12px);
      border: 1px solid rgba(255, 255, 255, 0.3);
      box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
      animation: fadeUp 0.7s ease;
    }

    @keyframes fadeUp {
      from { opacity: 0; transform: translateY(35px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .title {
      font-size: 2rem;
      font-weight: 700;
      text-align: center;
      margin-bottom: 25px;
      color: #fff;
    }

    /* Inputs */
    .form-control {
      height: 48px;
      background: rgba(255, 255, 255, 0.2);
      border-radius: 12px;
      border: 1px solid rgba(255, 255, 255, 0.35);
      color: #fff;
      padding-left: 15px;
    }

    .form-control::placeholder {
      color: #eaeaea;
    }

    .form-control:focus {
      border-color: #ffffff;
      background: rgba(255, 255, 255, 0.35);
      box-shadow: 0 0 10px rgba(255,255,255,0.4);
      color: #fff;
    }

    /* Login Button */
    .btn-login {
      width: 100%;
      height: 48px;
      border-radius: 14px;
      font-size: 1rem;
      font-weight: 700;
      background: #fff;
      color: #4f46e5;
      border: none;
      transition: 0.3s ease;
    }

    .btn-login:hover {
      background: #f1f1f1;
      transform: translateY(-2px);
    }

    .link-text {
      text-align: center;
      margin-top: 15px;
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
    <h2 class="title">LOGIN</h2>
      <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
      <?php endif; ?>
    <form action="" method="POST">

      <div class="mb-3">
        <input type="email" name="email" id="email" placeholder="Email Address" class="form-control" required>
      </div>

      <div class="mb-3">
        <input type="password" name="password" id="password" placeholder="Password" class="form-control" required>
      </div>

      <button type="submit" class="btn-login">Login</button>
    </form>

    <div class="link-text">
      Don't have an account? <a href="register.php">Create New Account</a>
    </div>

  </div>

</body>
</html>
