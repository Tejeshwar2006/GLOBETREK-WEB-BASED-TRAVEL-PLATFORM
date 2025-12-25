<?php include "header.php"; include_once "db.php"; ?>

<h2 class="mb-3">Available Packages</h2>
<div class="row">
<?php
$res = $conn->query("SELECT Package_ID, PackageName, Destination, Duration_Days, Price, Availability_Status FROM `Package` ORDER BY Package_ID DESC");
while($p = $res->fetch_assoc()):
?>
  <div class="col-md-4 mb-4">
    <div class="card h-100">
      <div class="card-body d-flex flex-column">
        <h5 class="card-title"><?php echo htmlspecialchars($p['PackageName']); ?></h5>
        <p class="mb-1"><strong>Dest:</strong> <?php echo htmlspecialchars($p['Destination']); ?></p>
        <p class="mb-1"><strong>Days:</strong> <?php echo intval($p['Duration_Days']); ?></p>
        <p class="mb-2"><strong>Price:</strong> ₹<?php echo number_format($p['Price'],2); ?></p>
        <div class="mt-auto">
          <a href="package.php?id=<?php echo $p['Package_ID']; ?>" class="btn btn-sm btn-primary">View</a>
          <?php if($p['Availability_Status']==='Available'): ?>
            <a href="package.php?id=<?php echo $p['Package_ID']; ?>" class="btn btn-sm btn-success">Book</a>
          <?php endif; ?>
        </div>
      </div>
    </div>
  </div>
<?php endwhile; ?>
</div>

<?php include "footer.php"; ?>
