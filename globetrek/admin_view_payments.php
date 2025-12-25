<?php
include "header.php";
include "db.php";

if (!isset($_SESSION['staff_id'])) {
    $_SESSION['flash'] = "Staff login required";
    $_SESSION['flash_type'] = "warning";
    header("Location: admin_login.php");
    exit;
}

$sql = "
SELECT 
    Pay.Payment_ID,
    Pay.Booking_ID,
    Pay.Amount,
    Pay.Payment_Method,
    Pay.Transaction_Date,
    Pay.Payment_Status,
    B.Status AS Booking_Status,
    C.First_Name,
    C.Last_Name,
    P.PackageName
FROM Payment Pay
JOIN Booking B ON Pay.Booking_ID = B.Booking_ID
JOIN Customer C ON B.Customer_ID = C.Customer_ID
JOIN Package P ON B.Package_ID = P.Package_ID
ORDER BY Pay.Payment_ID DESC
";

$result = $conn->query($sql);
?>

<h2>Payments</h2>

<table class="table table-bordered table-striped mt-3">
  <thead>
    <tr>
      <th>Payment ID</th>
      <th>Booking ID</th>
      <th>Customer</th>
      <th>Package</th>
      <th>Amount</th>
      <th>Method</th>
      <th>Payment Status</th>
      <th>Booking Status</th>
      <th>Date</th>
    </tr>
  </thead>
  <tbody>
    <?php while($row = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $row['Payment_ID']; ?></td>
        <td><?= $row['Booking_ID']; ?></td>
        <td><?= htmlspecialchars($row['First_Name'] . ' ' . $row['Last_Name']); ?></td>
        <td><?= htmlspecialchars($row['PackageName']); ?></td>
        <td>₹<?= number_format($row['Amount'], 2); ?></td>
        <td><?= htmlspecialchars($row['Payment_Method']); ?></td>
        <td><?= htmlspecialchars($row['Payment_Status']); ?></td>
        <td><?= htmlspecialchars($row['Booking_Status']); ?></td>
        <td><?= htmlspecialchars($row['Transaction_Date']); ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php include "footer.php"; ?>
