<?php 
include "header.php"; 
include "db.php";

if (!isset($_SESSION['staff_id'])) {
    $_SESSION['flash'] = "Staff login required";
    $_SESSION['flash_type'] = "warning";
    header("Location: admin_login.php");
    exit;
}

$packages = $conn->query("SELECT Package_ID, PackageName FROM Package ORDER BY PackageName");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pkg   = (int)$_POST['package_id'];
    $day   = (int)$_POST['day_no'];
    $title = $_POST['day_title'];
    $desc  = $_POST['descr'];
    $acts  = $_POST['activities'];
    $overn = $_POST['overnight'];
    $meals = $_POST['meals'];

    $sql = "INSERT INTO Itinerary_Description 
            (Package_ID, DayNumber, Day_Title, Description, Activities, Overnight_Location, Meals_Included)
            VALUES ($pkg, $day, '$title', '$desc', '$acts', '$overn', '$meals')";

    if ($conn->query($sql)) {
        $_SESSION['flash'] = "Itinerary day added.";
        $_SESSION['flash_type'] = "success";
        header("Location: admin_add_itinerary.php");
        exit;
    } else {
        echo "<div class='alert alert-danger mt-2'>Error: ".$conn->error."</div>";
    }
}
?>

<div class="card mx-auto" style="max-width:800px;">
  <div class="card-body">
    <h3 class="mb-3">Add Itinerary Day</h3>

    <form method="post">
      <div class="mb-3">
        <label>Package</label>
        <select name="package_id" class="form-control" required>
          <option value="">-- Select Package --</option>
          <?php while($p = $packages->fetch_assoc()): ?>
            <option value="<?= $p['Package_ID']; ?>"><?= htmlspecialchars($p['PackageName']); ?></option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="row">
        <div class="col mb-3">
          <label>Day Number</label>
          <input type="number" name="day_no" class="form-control" required>
        </div>
        <div class="col mb-3">
          <label>Day Title</label>
          <input name="day_title" class="form-control" required>
        </div>
      </div>

      <div class="mb-3">
        <label>Description</label>
        <textarea name="descr" class="form-control" rows="3" required></textarea>
      </div>

      <div class="mb-3">
        <label>Activities</label>
        <textarea name="activities" class="form-control" rows="2"></textarea>
      </div>

      <div class="row">
        <div class="col mb-3">
          <label>Overnight Location</label>
          <input name="overnight" class="form-control">
        </div>
        <div class="col mb-3">
          <label>Meals Included</label>
          <input name="meals" class="form-control" placeholder="Breakfast / Lunch / Dinner">
        </div>
      </div>

      <button class="btn btn-primary w-100">Add Itinerary Day</button>
    </form>
  </div>
</div>

<?php include "footer.php"; ?>
