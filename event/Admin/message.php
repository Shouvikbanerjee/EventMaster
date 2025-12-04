<?php
session_start();
include_once "connection.php";
if (!isset($_SESSION['email'])) {
    header("location:login.php");
    exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Total Messages | EventMaster</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
  <link rel="stylesheet" href="style.css">

  <style>
    body {
      background: linear-gradient(to right, #f1f2f6, #dfe4ea);
      font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
    }
    .main-content {
      background: rgba(255, 255, 255, 0.9);
      border-radius: 20px;
      box-shadow: 0 8px 30px rgba(0, 0, 0, 0.1);
      padding: 30px;
    }
    .table thead {
      background-color: #1e272e;
      color: white;
    }
    .btn-sm {
      border-radius: 8px;
      padding: 6px 10px;
    }
    .table-hover tbody tr:hover {
      background-color: #f1f3f5;
    }
  </style>
</head>

<body>

<div class="container-fluid">
  <div class="row">

    <?php include_once "sidenav.php"; ?>

    <main class="col-md-10 ms-sm-auto main-content">
      <div class="topbar d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold mb-0 text-dark">
            <i class="bi bi-envelope-paper-fill text-primary me-2"></i>
            Total Messages
        </h3>

        <button class="btn btn-outline-primary rounded-pill shadow-sm" onclick="location.reload();">
          <i class="bi bi-arrow-clockwise me-1"></i> Refresh
        </button>
      </div>

      <div class="table-responsive">
        <table class="table table-hover table-bordered align-middle rounded-3 overflow-hidden">
          <thead>
            <tr>
              <th>#</th>
              <th>Name</th>
              <th>Email</th>
              <th>Subject</th>
              <th>Actions</th>
            </tr>
          </thead>

          <tbody>
          <?php
          $count = 1;
          $query = mysqli_query($con, "SELECT * FROM message ORDER BY id DESC");

          while ($row = mysqli_fetch_assoc($query)) {

              // Encode mailto elements
              $mailto_email   = rawurlencode($row['email']);
              $mailto_subject = rawurlencode("Re: " . $row['subject']);
              $mailto_body    = rawurlencode("Hello " . $row['name'] . ",\n\n");

              echo '
              <tr>
                  <td>' . $count++ . '</td>
                  <td>' . htmlspecialchars($row['name']) . '</td>
                  <td>' . htmlspecialchars($row['email']) . '</td>
                  <td>' . htmlspecialchars($row['subject']) . '</td>

                  <td>

                      <!-- View Button -->
                      <button class="btn btn-sm btn-outline-primary me-1" 
                          data-bs-toggle="modal" 
                          data-bs-target="#editUserModal"
                          data-name="' . htmlspecialchars($row['name']) . '"
                          data-email="' . htmlspecialchars($row['email']) . '"
                          data-subject="' . htmlspecialchars($row['subject']) . '"
                          data-message="' . htmlspecialchars($row['message']) . '">
                          <i class="bi bi-eye"></i>
                      </button>

                      <!-- Reply Button (Fully Fixed) -->
                      <a href="mailto:' . $mailto_email . '?subject=' . $mailto_subject . '&body=' . $mailto_body . '" 
                         class="btn btn-sm btn-success">
                         <i class="bi bi-reply-fill"></i>
                      </a>

                  </td>
              </tr>';
          }
          ?>
          </tbody>

        </table>
      </div>
    </main>
  </div>
</div>


<!-- View Message Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-labelledby="editUserModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <form class="modal-content rounded-4">

      <div class="modal-header bg-primary text-white rounded-top">
        <h5 class="modal-title" id="editUserModalLabel">View Message</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
      </div>

      <div class="modal-body">

        <div class="mb-3">
          <label class="form-label">Name</label>
          <input type="text" class="form-control" id="viewName" readonly />
        </div>

        <div class="mb-3">
          <label class="form-label">Email</label>
          <input type="email" class="form-control" id="viewEmail" readonly />
        </div>

        <div class="mb-3">
          <label class="form-label">Subject</label>
          <input type="text" class="form-control" id="viewSubject" readonly />
        </div>

        <div class="mb-3">
          <label class="form-label">Message</label>
          <textarea class="form-control" id="viewMessage" rows="4" readonly></textarea>
        </div>

      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-bs-dismiss="modal">Close</button>
      </div>

    </form>
  </div>
</div>


<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
document.getElementById('editUserModal').addEventListener('show.bs.modal', function (event) {
  const btn = event.relatedTarget;
  document.getElementById('viewName').value = btn.getAttribute('data-name');
  document.getElementById('viewEmail').value = btn.getAttribute('data-email');
  document.getElementById('viewSubject').value = btn.getAttribute('data-subject');
  document.getElementById('viewMessage').value = btn.getAttribute('data-message');
});
</script>

</body>
</html>
