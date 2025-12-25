<?php 
include "header.php"; 
include_once "db.php";

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

$stmt = $conn->prepare("
SELECT PackageName, Destination, Duration_Days, Price, Start_Date, End_Date, Availability_Status 
FROM Package 
WHERE Package_ID = ? LIMIT 1
");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->bind_result($pname, $dest, $days, $price, $sdate, $edate, $avail);

if (!$stmt->fetch()) {
    echo "<div class='alert alert-warning'>Package not found</div>";
    include "footer.php"; 
    exit;
}
$stmt->close();
?>

<div class="row">
  <div class="col-md-8">

    <h3><?= htmlspecialchars($pname); ?></h3>

    <p><strong>Destination:</strong> <?= htmlspecialchars($dest); ?> — 
       <strong>Duration:</strong> <?= intval($days); ?> days</p>

    <p><strong>Price per Person:</strong> ₹<?= number_format($price,2); ?></p>

    <p><strong>Dates:</strong> <?= htmlspecialchars($sdate) ?> to <?= htmlspecialchars($edate) ?></p>

    <h5 class="mt-4">Itinerary</h5>

    <?php
    $it = $conn->prepare("
        SELECT DayNumber, Day_Title, Description 
        FROM Itinerary_Description 
        WHERE Package_ID = ? 
        ORDER BY DayNumber
    ");
    $it->bind_param("i", $id);
    $it->execute();
    $it->bind_result($dn, $dt, $desc);

    while ($it->fetch()):
    ?>
        <div class="card mb-2">
            <div class="card-body">
                <h6>Day <?= $dn ?>: <?= htmlspecialchars($dt) ?></h6>
                <p><?= htmlspecialchars($desc) ?></p>
            </div>
        </div>
    <?php endwhile; ?>
    <?php $it->close(); ?>

  </div>

  <div class="col-md-4">
    <div class="card p-3">
      <h5>Book This Package</h5>

      <p><strong>Price per Person:</strong> ₹<?= number_format($price,2); ?></p>
      <p><strong>Status:</strong> <?= htmlspecialchars($avail); ?></p>

      <?php if (!isset($_SESSION['customer_id'])): ?>

        <a href="login.php" class="btn btn-primary w-100 mb-2">Login to Book</a>
        <a href="register.php" class="btn btn-outline-primary w-100">Register</a>

      <?php else: ?>

        <form method="post" action="book.php">
          <input type="hidden" name="package_id" value="<?= $id; ?>">

          <label>Total Passengers:</label>
          <input type="number" name="passengers" class="form-control mb-3" min="1" value="1" required>

          <button class="btn btn-success w-100" <?= ($avail !== 'Available') ? 'disabled' : ''; ?>>
            Confirm Booking
          </button>
        </form>

      <?php endif; ?>

    </div>
  </div>
</div>

<?php include "footer.php"; ?>
