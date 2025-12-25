<?php
include "header.php";
include_once "db.php";

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['flash'] = "Login required for payment.";
    $_SESSION['flash_type'] = "warning";
    header("Location: login.php");
    exit;
}

$booking_id = isset($_GET['booking_id']) ? intval($_GET['booking_id']) : 0;

if ($booking_id <= 0) {
    echo "<div class='alert alert-danger'>Invalid booking.</div>";
    include "footer.php";
    exit;
}

$sql = "
SELECT B.Booking_ID, B.Total_Amount, B.Status, 
       P.PackageName, P.Destination
FROM Booking B
JOIN Package P ON B.Package_ID = P.Package_ID
WHERE B.Booking_ID = ? AND B.Customer_ID = ?
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $booking_id, $_SESSION['customer_id']);
$stmt->execute();
$stmt->bind_result($bid, $amount, $status, $pname, $dest);

if (!$stmt->fetch()) {
    echo "<div class='alert alert-danger'>Booking not found.</div>";
    $stmt->close();
    include "footer.php";
    exit;
}
$stmt->close();
?>

<div class="row">
  <div class="col-md-6 mx-auto">
    <div class="card p-3 mt-3">
      <h4>Payment for Booking #<?php echo $bid; ?></h4>
      <p><strong>Package:</strong> <?php echo htmlspecialchars($pname); ?> (<?php echo htmlspecialchars($dest); ?>)</p>
      <p><strong>Amount:</strong> ₹<?php echo number_format($amount, 2); ?></p>
      <p><strong>Current Status:</strong> <?php echo htmlspecialchars($status); ?></p>

      <?php if ($status === 'Confirmed'): ?>
        <div class="alert alert-success">This booking is already paid and confirmed.</div>
      <?php else: ?>
        <form method="post" action="process_payment.php">
          <input type="hidden" name="booking_id" value="<?php echo $bid; ?>">

          <div class="mb-3">
            <label>Select Payment Method</label>
            <select name="payment_method" class="form-control" required>
              <option value="">-- Select --</option>
              <option value="UPI">UPI</option>
              <option value="Credit Card">Credit Card</option>
              <option value="Net Banking">Net Banking</option>
              <option value="Cash">Cash</option>
            </select>
          </div>

          <button class="btn btn-success w-100">Pay Now</button>
        </form>
      <?php endif; ?>

    </div>
  </div>
</div>

<?php include "footer.php"; ?>
