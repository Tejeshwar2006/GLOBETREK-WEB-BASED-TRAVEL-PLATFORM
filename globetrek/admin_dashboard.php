<?php 
include "header.php"; 
include_once "db.php";

if (!isset($_SESSION['staff_id'])) {
    $_SESSION['flash'] = "Staff login required";
    $_SESSION['flash_type'] = "warning";
    header("Location: admin_login.php");
    exit;
}
?>

<h2 class="mb-4">Admin Dashboard</h2>

<div class="row">

  <div class="col-md-4 mb-3">
    <div class="card shadow p-3">
      <h5>Packages</h5>

      <?php 
      $p = $conn->query("SELECT COUNT(*) FROM Package")->fetch_row();
      ?>
      <p>Total Packages: <strong><?= $p[0]; ?></strong></p>

      <a href="admin_add_package.php" class="btn btn-sm btn-primary w-100 mb-2">Add Package</a>

      <a href="admin_view_packages.php" class="btn btn-sm btn-warning w-100 mb-2">Manage Packages</a>

      <a href="packages.php" class="btn btn-sm btn-outline-primary w-100">View Public Packages</a>
    </div>
  </div>

  <div class="col-md-4 mb-3">
    <div class="card shadow p-3">
      <h5>Bookings</h5>

      <?php 
      $b = $conn->query("SELECT COUNT(*) FROM Booking")->fetch_row();
      ?>
      <p>Total Bookings: <strong><?= $b[0]; ?></strong></p>

      <a href="admin_view_bookings.php" class="btn btn-sm btn-outline-secondary w-100">View Bookings</a>
    </div>
  </div>

  <div class="col-md-4 mb-3">
    <div class="card shadow p-3">
      <h5>Feedback</h5>

      <?php 
      $f = $conn->query("SELECT COUNT(*) FROM Feedback")->fetch_row();
      ?>
      <p>Total Feedback: <strong><?= $f[0]; ?></strong></p>

      <a href="admin_view_feedback.php" class="btn btn-sm btn-outline-secondary w-100">View Feedback</a>
    </div>
  </div>

</div>

<div class="row mt-3">

  <div class="col-md-4 mb-3">
    <div class="card shadow p-3">
      <h5>Transport & Accommodation</h5>

      <a href="admin_add_transport.php" 
         class="btn btn-sm btn-outline-primary w-100 mb-2">
        Add Transport
      </a>

      <a href="admin_add_accommodation.php" 
         class="btn btn-sm btn-outline-primary w-100 mb-2">
        Add Accommodation
      </a>

      <a href="admin_assign_transport.php" 
         class="btn btn-sm btn-outline-primary w-100 mb-2">
        Assign Transport to Package
      </a>

      <a href="admin_assign_accommodation.php" 
         class="btn btn-sm btn-outline-primary w-100 mb-2">
        Assign Accommodation to Package
      </a>

    </div>
  </div>

  <div class="col-md-4 mb-3">
    <div class="card shadow p-3">
      <h5>Itinerary</h5>

      <a href="admin_add_itinerary.php" 
         class="btn btn-sm btn-outline-primary w-100 mb-2">
        Add Day-wise Itinerary
      </a>

    </div>
  </div>

  <div class="col-md-4 mb-3">
    <div class="card shadow p-3">
      <h5>Admin Tools</h5>

      <a href="admin_view_customers.php" 
         class="btn btn-sm btn-outline-primary w-100 mb-2">
        View Customers
      </a>

      <a href="admin_view_payments.php" 
         class="btn btn-sm btn-outline-success w-100 mb-2">
        View Payments
      </a>

      <a href="admin_profile.php" 
         class="btn btn-sm btn-outline-secondary w-100">
        My Profile
      </a>

    </div>
  </div>

</div>

<?php include "footer.php"; ?>
