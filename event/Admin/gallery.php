<?php
session_start();
if (!isset($_SESSION['email'])) {
    header("location:login.php");
    exit();
}
?>

<?php include_once "connection.php"; ?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Manage Gallery | EventMaster</title>
   <link rel="stylesheet" href="style.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />

  <style>
    body {
      background: linear-gradient(to right, #f1f2f6, #dfe4ea);
      font-family: "Segoe UI", sans-serif;
    }
    .main-content {
      background: #fff;
      padding: 30px;
      border-radius: 20px;
      box-shadow: 0 5px 20px rgba(0,0,0,0.1);
    }
    .event-img {
      width: 70px;
      height: 70px;
      border-radius: 10px;
      object-fit: cover;
    }
    .table thead {
      background: #1e272e;
      color: #fff;
    }
  </style>
</head>

<body>

<div class="container-fluid">
  <div class="row">

    <?php include_once "sidenav.php"; ?>

    <main class="col-md-10 ms-sm-auto main-content">

      <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark"><i class="bi bi-image"></i> Manage Gallery</h3>
        <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#addEventModal">
          <i class="bi bi-plus-circle"></i> Add Images
        </button>
      </div>

      <?php
        $count = 1;
        $query="select * from gallery ";
        $res=mysqli_query($con,$query);
      ?>

      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Image</th>
              <th>Image Name</th>
              <th class="text-center">Actions</th>
            </tr>
          </thead>

          <tbody>
            <?php while ($row = mysqli_fetch_array($res)) { ?>
              <tr>
                <td><?php echo $count++; ?></td>

                <td>
                  <img src="img/<?php echo $row['image']; ?>" class="event-img">
                </td>

                <td><?php echo $row['img_name']; ?></td>

                <td class="text-center">

                  <!-- DELETE BUTTON -->
                  <button 
                    class="btn btn-sm btn-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteEventModal"
                    data-id="<?php echo $row['gallery_id']; ?>"
                  >
                    <i class="bi bi-trash"></i>
                  </button>

                </td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>

    </main>
  </div>
</div>

<!-- ADD EVENT MODAL -->
<div class="modal fade" id="addEventModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form class="modal-content" action="add_img.php" method="POST" enctype="multipart/form-data">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Add New Event</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body row g-3">

        <div class="col-md-6">
          <label class="form-label">Image Name</label>
          <input type="text" class="form-control" name="img_name" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Event Image</label>
          <input type="file" class="form-control" name="image" required>
        </div>


      </div>

      <div class="modal-footer">
        <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary">Add Image</button>
      </div>

    </form>
  </div>
</div>


<!-- DELETE MODAL -->
<div class="modal fade" id="deleteEventModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="delete_img.php" method="POST">

      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Delete Event</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        Are you sure you want to delete this event?
      </div>

      <input type="hidden" name="gallery_id" id="gallery_Id">

      <div class="modal-footer">
        <button class="btn btn-danger">Delete</button>
      </div>

    </form>
  </div>
</div>

<!-- AUTO-FILL MODALS -->
<script>


document.getElementById("deleteEventModal").addEventListener("show.bs.modal", function (event) {
  const btn = event.relatedTarget;
  document.getElementById("gallery_Id").value = btn.getAttribute("data-id");
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
