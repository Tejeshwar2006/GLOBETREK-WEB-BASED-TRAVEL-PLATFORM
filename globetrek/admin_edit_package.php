<?php 
include "header.php"; 
include "db.php";

if(!isset($_SESSION['staff_id'])) {
    $_SESSION['flash'] = "Staff login required";
    $_SESSION['flash_type'] = "warning";
    header("Location: admin_login.php");
    exit;
}

if(!isset($_GET['id'])) {
    echo "<script>alert('Invalid package!');window.location='admin_view_packages.php';</script>";
    exit;
}

$id = intval($_GET['id']);

$result = $conn->query("SELECT * FROM Package WHERE Package_ID=$id");
$package = $result->fetch_assoc();

if(!$package){
    echo "<script>alert('Package not found');window.location='admin_view_packages.php';</script>";
    exit;
}
?>

<div class="card mx-auto" style="max-width:700px;">
  <div class="card-body">

    <h3 class="mb-3">Edit Package</h3>

    <form method="POST">
      <div class="mb-3">
        <label>Package Name</label>
        <input name="pname" value="<?= $package['PackageName']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Destination</label>
        <input name="dest" value="<?= $package['Destination']; ?>" class="form-control" required>
      </div>

      <div class="row">
        <div class="col">
            <div class="mb-3">
              <label>Days</label>
              <input type="number" name="days" value="<?= $package['Duration_Days']; ?>" class="form-control" required>
            </div>
        </div>

        <div class="col">
            <div class="mb-3">
              <label>Price</label>
              <input type="number" name="price" value="<?= $package['Price']; ?>" class="form-control" required>
            </div>
        </div>
      </div>

      <div class="mb-3">
        <label>Start Date</label>
        <input type="date" name="start" value="<?= $package['Start_Date']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>End Date</label>
        <input type="date" name="end" value="<?= $package['End_Date']; ?>" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Status</label>
        <select name="status" class="form-control">
            <option value="Available" <?= ($package['Availability_Status']=="Available"?"selected":""); ?>>Available</option>
            <option value="Unavailable" <?= ($package['Availability_Status']=="Unavailable"?"selected":""); ?>>Unavailable</option>
        </select>
      </div>

      <button class="btn btn-success w-100" name="update">Update Package</button>
    </form>
  </div>
</div>

<?php
if(isset($_POST['update'])){

    $pname = $_POST['pname'];
    $dest = $_POST['dest'];
    $days = $_POST['days'];
    $price = $_POST['price'];
    $start = $_POST['start'];
    $end = $_POST['end'];
    $status = $_POST['status'];

    $sql = "UPDATE Package SET 
              PackageName='$pname', 
              Destination='$dest',
              Duration_Days=$days,
              Price=$price,
              Start_Date='$start',
              End_Date='$end',
              Availability_Status='$status'
            WHERE Package_ID=$id";

    if($conn->query($sql)){
        echo "<script>alert('Package updated!');window.location='admin_view_packages.php';</script>";
    } else {
        echo "<div class='alert alert-danger mt-3'>Error: " . $conn->error . "</div>";
    }
}

include "footer.php";
?>
