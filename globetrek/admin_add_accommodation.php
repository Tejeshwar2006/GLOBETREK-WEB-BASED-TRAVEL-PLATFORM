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
    $hotel   = $_POST['hotel'];
    $loc     = $_POST['location'];
    $room    = $_POST['room_type'];
    $price   = (float)$_POST['price'];
    $contact = $_POST['contact'];

    $sql = "INSERT INTO Accommodation (Hotel_Name, Location, Room_Type, Price_Per_Night, Contact_Info)
            VALUES ('$hotel', '$loc', '$room', $price, '$contact')";

    if ($conn->query($sql)) {
        $_SESSION['flash'] = "Accommodation added.";
        $_SESSION['flash_type'] = "success";
        header("Location: admin_add_accommodation.php");
        exit;
    } else {
        echo "<div class='alert alert-danger mt-2'>Error: ".$conn->error."</div>";
    }
}
?>

<div class="card mx-auto" style="max-width:700px;">
  <div class="card-body">
    <h3 class="mb-3">Add Accommodation</h3>
    <form method="post">
      <div class="mb-3">
        <label>Hotel Name</label>
        <input name="hotel" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Location</label>
        <input name="location" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Room Type</label>
        <input name="room_type" class="form-control" placeholder="Standard / Deluxe / Suite" required>
      </div>

      <div class="mb-3">
        <label>Price per Night</label>
        <input type="number" step="0.01" name="price" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Contact Info</label>
        <input name="contact" class="form-control">
      </div>

      <button class="btn btn-primary w-100">Add Accommodation</button>
    </form>
  </div>
</div>

<?php include "footer.php"; ?>
