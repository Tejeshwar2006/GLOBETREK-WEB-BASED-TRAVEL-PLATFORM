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

$transport = $conn->query("SELECT Transport_ID, Mode, Company_Name FROM Transport ORDER BY Transport_ID DESC");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $pkg     = $_POST['package_id'];
    $tr      = $_POST['transport_id'];
    $details = $_POST['details'];

    $sql = "INSERT INTO Package_Transport (Package_ID, Transport_ID, Transport_Details)
            VALUES ($pkg, $tr, '$details')";

    if ($conn->query($sql)) {
        $_SESSION['flash'] = "Transport assigned successfully!";
        $_SESSION['flash_type'] = "success";
        header("Location: admin_assign_transport.php");
        exit;
    } else {
        echo "<div class='alert alert-danger mt-2'>Error: ". $conn->error ."</div>";
    }
}
?>

<div class="card mx-auto" style="max-width:700px;">
  <div class="card-body">
    <h3>Assign Transport to Package</h3>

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
        <label>Select Transport</label>
        <select name="transport_id" class="form-control" required>
          <option value="">-- Select Transport --</option>
          <?php while($t = $transport->fetch_assoc()): ?>
            <option value="<?= $t['Transport_ID'] ?>">
              <?= $t['Mode'] ?> - <?= $t['Company_Name'] ?>
            </option>
          <?php endwhile; ?>
        </select>
      </div>

      <div class="mb-3">
        <label>Transport Details (Optional)</label>
        <textarea name="details" class="form-control" placeholder="e.g. AC Sleeper Bus, Window seats, Evening flight"></textarea>
      </div>

      <button class="btn btn-primary w-100">Assign Transport</button>

    </form>
  </div>
</div>

<?php include "footer.php"; ?>
