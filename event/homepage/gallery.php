<?php


session_start();
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>EventMaster - Gallery</title>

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
    .gallery-header { text-align: center; padding: 60px 20px 30px; }
    .gallery-header h1 {
      font-size: 2.8rem; font-weight: 700;
      background: linear-gradient(120deg, #4f46e5, #06b6d4);
      -webkit-background-clip: text; color: transparent;
    }
    .gallery-item { position: relative; overflow: hidden; border-radius: 15px; cursor: pointer; }
    .gallery-item img { width: 100%; height: 250px; object-fit: cover; transition: .4s; }
    .gallery-item:hover img { transform: scale(1.1); }
    .gallery-overlay {
      position: absolute; top:0; left:0; width:100%; height:100%;
      background: rgba(79,70,229,0.45); opacity: 0; transition: .4s;
      display: flex; justify-content: center; align-items: center;
      color: #fff; font-size: 1.3rem; font-weight: 600;
    }
    .gallery-item:hover .gallery-overlay { opacity: 1; }
  </style>
</head>

<body>

<?php include_once "navber.php"; ?>

<div class="gallery-header">
  <h1>Our Event Gallery</h1>
  <p>Explore the moments that made our events unforgettable.</p>
</div>
<?php               
include_once "connection.php";
$query = "SELECT * FROM gallery";
$res = mysqli_query($con, $query);
?>
<div class="container pb-5">
  <div class="row g-4">

    <?php while ($row = mysqli_fetch_assoc($res)) { ?>
      <?php $modalId = "galleryModal" . $row['gallery_id']; // unique modal id ?>
      
      <div class="col-md-4 col-sm-6">
        <div class="gallery-item" data-bs-toggle="modal" data-bs-target="#<?php echo $modalId; ?>">
          <img src="../Admin/img/<?php echo $row['image']; ?>" alt="gallery">
          <div class="gallery-overlay">View</div>
        </div>
      </div>

      <!-- MODAL FOR THIS IMAGE -->
      <div class="modal fade" id="<?php echo $modalId; ?>">
        <div class="modal-dialog modal-dialog-centered modal-lg">
          <div class="modal-content">
            <img src="../Admin/img/<?php echo $row['image']; ?>" class="w-100" alt="gallery">
          </div>
        </div>
      </div>

    <?php } ?>

  </div>
</div>

<?php include_once "footer.php"; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
