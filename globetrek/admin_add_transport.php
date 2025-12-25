<?php 
include "header.php"; 
include "db.php";

if (!isset($_SESSION['staff_id'])) {
    $_SESSION['flash'] = "Staff login required";
    $_SESSION['flash_type'] = "warning";
    header("Location: admin_login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $mode   = $_POST['mode'];
    $company = $_POST['company'];
    $seat   = (int)$_POST['seat'];
    $cost   = (float)$_POST['cost'];
    $contact = $_POST['contact'];

    $sql = "INSERT INTO Transport (Mode, Company_Name, Seat_Capacity, Cost_Per_Seat, Contact_Info)
            VALUES ('$mode', '$company', $seat, $cost, '$contact')";

    if ($conn->query($sql)) {
        $_SESSION['flash'] = "Transport added.";
        $_SESSION['flash_type'] = "success";
        header("Location: admin_add_transport.php");
        exit;
    } else {
        echo "<div class='alert alert-danger mt-2'>Error: ".$conn->error."</div>";
    }
}
?>

<div class="card mx-auto" style="max-width:700px;">
  <div class="card-body">
    <h3 class="mb-3">Add Transport</h3>
    <form method="post">
      <div class="mb-3">
        <label>Mode</label>
        <select name="mode" class="form-control" required>
          <option value="Bus">Bus</option>
          <option value="Train">Train</option>
          <option value="Flight">Flight</option>
          <option value="Cab">Cab</option>
        </select>
      </div>

      <div class="mb-3">
        <label>Company Name</label>
        <input name="company" class="form-control" required>
      </div>

      <div class="row">
        <div class="col mb-3">
          <label>Seat Capacity</label>
          <input type="number" name="seat" class="form-control" required>
        </div>
        <div class="col mb-3">
          <label>Cost per Seat</label>
          <input type="number" step="0.01" name="cost" class="form-control" required>
        </div>
      </div>

      <div class="mb-3">
        <label>Contact Info</label>
        <input name="contact" class="form-control">
      </div>

      <button class="btn btn-primary w-100">Add Transport</button>
    </form>
  </div>
</div>

<?php include "footer.php"; ?>
