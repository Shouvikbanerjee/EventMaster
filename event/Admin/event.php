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
  <title>Manage Events | EventMaster</title>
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
        <h3 class="fw-bold text-dark">🎉 Manage Events</h3>
        <button class="btn btn-primary rounded-pill" data-bs-toggle="modal" data-bs-target="#addEventModal">
          <i class="bi bi-plus-circle"></i> Add Event
        </button>
      </div>

      <?php
        $count = 1;
        $query="select * from event ";
        $res=mysqli_query($con,$query);
      ?>

      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle">
          <thead>
            <tr>
              <th>#</th>
              <th>Image</th>
              <th>Event Name</th>
              <th>Description</th>
              <th>Price</th>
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

                <td><?php echo $row['event_name']; ?></td>
                <td><?php echo $row['description']; ?></td>
                <td>₹<?php echo $row['price']; ?></td>

                <td class="text-center">

                  <!-- EDIT BUTTON -->
                  <button 
                    class="btn btn-sm btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#editEventModal"

                    data-id="<?php echo $row['event_id']; ?>"
                    data-name="<?php echo $row['event_name']; ?>"
                    data-description="<?php echo $row['description']; ?>"
                    data-price="<?php echo $row['price']; ?>"
                  >
                    <i class="bi bi-pencil-square"></i>
                  </button>

                  <!-- DELETE BUTTON -->
                  <button 
                    class="btn btn-sm btn-danger"
                    data-bs-toggle="modal"
                    data-bs-target="#deleteEventModal"
                    data-id="<?php echo $row['event_id']; ?>"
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
    <form class="modal-content" action="add_event.php" method="POST" enctype="multipart/form-data">

      <div class="modal-header bg-primary text-white">
        <h5 class="modal-title">Add New Event</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body row g-3">

        <div class="col-md-6">
          <label class="form-label">Event Name</label>
          <input type="text" class="form-control" name="event_name" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Event Image</label>
          <input type="file" class="form-control" name="image" required>
        </div>

        <div class="col-md-6">
          <label class="form-label">Price (₹)</label>
          <input type="number" class="form-control" name="price" required>
        </div>

  

        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea class="form-control" rows="3" name="description"></textarea>
        </div>

      </div>

      <div class="modal-footer">
        <button class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
        <button class="btn btn-primary">Add Event</button>
      </div>

    </form>
  </div>
</div>

<!-- EDIT EVENT MODAL -->
<div class="modal fade" id="editEventModal" tabindex="-1">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <form class="modal-content" action="update_event.php" method="POST" enctype="multipart/form-data">

      <div class="modal-header bg-warning text-dark">
        <h5 class="modal-title">Edit Event</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body row g-3">

        <input type="hidden" name="event_id" id="event_id">

        <div class="col-md-6">
          <label class="form-label">Event Name</label>
          <input type="text" class="form-control" id="event_Name" name="event_name">
        </div>

        <div class="col-md-6">
          <label class="form-label">Price</label>
          <input type="number" class="form-control" id="price" name="price">
        </div>

       

        <div class="col-12">
          <label class="form-label">Description</label>
          <textarea class="form-control" rows="3" id="description" name="description"></textarea>
        </div>

        

      </div>

      <div class="modal-footer">
        <button class="btn btn-warning">Update Event</button>
      </div>

    </form>
  </div>
</div>

<!-- DELETE MODAL -->
<div class="modal fade" id="deleteEventModal" tabindex="-1">
  <div class="modal-dialog modal-dialog-centered">
    <form class="modal-content" action="delete_event.php" method="POST">

      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title">Delete Event</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">
        Are you sure you want to delete this event?
      </div>

      <input type="hidden" name="event_id" id="event_Id">

      <div class="modal-footer">
        <button class="btn btn-danger">Delete</button>
      </div>

    </form>
  </div>
</div>

<!-- AUTO-FILL MODALS -->
<script>
document.getElementById("editEventModal").addEventListener("show.bs.modal", function (event) {
  const btn = event.relatedTarget;

  document.getElementById("event_id").value = btn.getAttribute("data-id");
  document.getElementById("event_Name").value = btn.getAttribute("data-name");
  document.getElementById("price").value = btn.getAttribute("data-price");
  document.getElementById("description").value = btn.getAttribute("data-description");
});

document.getElementById("deleteEventModal").addEventListener("show.bs.modal", function (event) {
  const btn = event.relatedTarget;
  document.getElementById("event_Id").value = btn.getAttribute("data-id");
});
</script>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
