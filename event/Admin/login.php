<?php
session_start();
include_once "connection.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = $_POST['email'];
    $password = $_POST['password'];

    $query_str = "SELECT * FROM admin WHERE email = '$email'";
    $res = mysqli_query($con, $query_str);

    if ($res && mysqli_num_rows($res) > 0) {
        $row = mysqli_fetch_array($res);

        if ($password == $row['password']) {
            $_SESSION['email'] = $row['email'];
            header("Location:home.php");
            exit();
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "Admin not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: linear-gradient(135deg, #dfe9f3, #f5f7fa);
      min-height: 100vh;
      display: flex;
      justify-content: center;
      align-items: center;
      overflow-x: hidden;
      padding: 10px;
    }

    .login-card {
      background: #fff;
      border-radius: 18px;
      padding: 40px;
      box-shadow: 0 15px 40px rgba(0,0,0,0.08);
      max-width: 1100px;
      width: 100%;
      border-left:2px solid  rgba(45, 3, 51, 0.77);
      border-right:2px solid rgba(45, 3, 51, 0.77);
    }

    .h55 {
      border-left:2px solid rgba(121, 117, 117, 0.77);
    }

    .login-btn {
      width: 100%;
      background: linear-gradient(90deg, #7c3aed, #a855f7);
      color: #fff;
      border-radius: 30px;
      padding: 12px 0;
      border: none;
      font-weight: 500;
      letter-spacing: 2px;
    }

    .login-btn:hover {
      opacity: 0.9;
      color: #fff;
    }

    .form-control {
      border-radius: 30px;
      padding: 14px 20px;
      background: #f3f3f3;
      border: none;
    }

    .form-control:focus {
      background: #fff;
      box-shadow: 0 0 0 0.15rem rgba(124, 58, 237, 0.2);
    }
    
    .logo-text {
        letter-spacing: 4px;
        font-weight: 600;
    }

    @media (max-width: 768px) {
      .login-card {
        padding: 20px;
      }
      .col-md-6 {
        flex: 0 0 100%;
        max-width: 100%;
      }
      .h55 {
        border-left: none;
        border-top: 2px solid rgba(121, 117, 117, 0.77);
        margin-top: 20px;
        padding-top: 20px;
      }
      .login-card img {
        max-width: 250px;
        margin-bottom: 20px;
      }
      .img1{
        max-width: 250px;
      }
    }
  </style>
</head>

<body>
  <div class="container">
    <div class="login-card row g-0">

      <!-- LEFT IMAGE -->
      <div class="col-md-6 d-flex align-items-center justify-content-center p-4">
        <img src="lock.jpg" class="img-fluid img1" >
      </div>

      <!-- RIGHT LOGIN FORM -->
      <div class="col-md-6 p-5 h55">
        
        <div class="text-center mb-4">
          <div class="d-flex justify-content-center mb-2">
            <div class="d-flex gap-2">
                <div style="width:20px;height:20px;background:#ff4d4d;border-radius:50%;"></div>
                <div style="width:20px;height:20px;background:#4dabf7;border-radius:50%;"></div>
                <div style="width:20px;height:20px;background:#4ade80;border-radius:50%;"></div>
                <div style="width:20px;height:20px;background:#facc15;border-radius:50%;"></div>
            </div>
          </div>
          <h5 class="logo-text text-primary">EventMaster</h5>
        </div>

        <h5 class="fw-semibold mb-3">Login as an Admin</h5>

        <?php if ($error): ?>
            <div class="alert alert-danger"><?php echo $error; ?></div>
        <?php endif; ?>

        <form action="" method="POST">
          <div class="mb-3">
            <input type="email" name="email" class="form-control" placeholder="xyz@gmail.com" required>
          </div>

          <div class="mb-4">
            <input type="password" name="password" class="form-control" placeholder="*********" required>
          </div>

          <button type="submit" class="login-btn">LOGIN</button>
        </form>

      </div>
    </div>
  </div>
</body>
</html>
