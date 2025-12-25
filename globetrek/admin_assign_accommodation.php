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

$accom = $conn->query("SELECT Accommodation_ID, Hotel_Name, Location, Room_Type FROM Accommodation ORDER BY Accommodation_ID DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pkg     = $_POST['package_id'];
    $aid     = $_POST['accommodation_id'];
    $checkin = $_POST['check_in_day'];
    $nights  = $_POST['nights'];

    $sql = "INSERT INTO Package_Accommodation (Package_ID, Accommodation_ID, Check_In_Day, Nights)
            VALUES ($pkg, $aid, $checkin, $nights)";

    if ($conn->query($sql)) {
        $_SESSION['flash'] = "Accommodation assigned successfully!";
        $_SESSION['flash_type'] = "success";
        header("Location: admin_assign_accommodation.php");
        exit;
    } else {
        echo "<div class='alert alert-danger mt-2'>Error: ".$conn->error."</div>";
    }
}
?>

<div class="card mx-auto" style="max-width:700px;">
  <div class="card-body">
    <h3>Assign Accommodation to Package</h3>

    <form method="post">

      <div class="mb-3">
        <label>Select Package</label>
        <select name="package_id" class="form-control" required>
          <option value="">-- Select Package --</option>
          <?php while($p = $packages->fetch_assoc()): ?>
            <option value="<?= $p['Package_ID'] ?>">
                <?= htmlspecialchars($p['PackageName']); ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Select Accommodation</label>
        <select name="accommodation_id" class="form-control" required>
          <option value="">-- Select Hotel --</option>
          <?php while($a = $accom->fetch_assoc()): ?>
            <option value="<?= $a['Accommodation_ID'] ?>">
              <?= $a['Hotel_Name'] ?> (<?= $a['Location'] ?>, <?= $a['Room_Type'] ?>)
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Check-In Day (Day number in itinerary)</label>
        <input type="number" name="check_in_day" class="form-control" required>
      </div>

      <div class="mb-3">
        <label>Nights</label>
        <input type="number" name="nights" class="form-control" required>
      </div>

      <button class="btn btn-primary w-100">Assign Accommodation</button>

    </form>
  </div>
</div>

<?php include "footer.php"; ?>
