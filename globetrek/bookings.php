<?php 
include "header.php"; 
include_once "db.php";

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['flash'] = "Please login";
    $_SESSION['flash_type'] = "warning";
    header("Location: login.php");
    exit;
}

$cid = $_SESSION['customer_id'];

$stmt = $conn->prepare("
    SELECT 
        B.Booking_ID, 
        B.Booking_Date, 
        B.Status, 
        B.Total_Amount, 
        B.Total_Passengers,
        P.PackageName
    FROM Booking B
    JOIN Package P ON B.Package_ID = P.Package_ID
    WHERE B.Customer_ID = ?
    ORDER BY B.Booking_ID DESC
");
$stmt->bind_param("i", $cid);
$stmt->execute();
$res = $stmt->get_result();
?>

<h3 class="mb-3">My Bookings</h3>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Package</th>
            <th>Date</th>
            <th>Total Passengers</th>
            <th>Amount</th>
            <th>Status</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        <?php while ($r = $res->fetch_assoc()): ?>
        <tr>
            <td><?= $r['Booking_ID']; ?></td>
            <td><?= htmlspecialchars($r['PackageName']); ?></td>
            <td><?= htmlspecialchars($r['Booking_Date']); ?></td>
            <td><?= $r['Total_Passengers']; ?></td>
            <td>₹<?= number_format($r['Total_Amount'], 2); ?></td>

            <td>
                <?php 
                if ($r['Status'] === "Confirmed") 
                    echo "<span class='badge bg-success'>Confirmed</span>";
                else if ($r['Status'] === "Cancelled") 
                    echo "<span class='badge bg-danger'>Cancelled</span>";
                else 
                    echo "<span class='badge bg-warning text-dark'>{$r['Status']}</span>";
                ?>
            </td>

            <td>
                <?php if ($r['Status'] !== "Cancelled"): ?>
                    <a href="cancel_booking.php?bid=<?= $r['Booking_ID']; ?>"
                       class="btn btn-sm btn-danger"
                       onclick="return confirm('Are you sure you want to cancel this booking?')">
                        Cancel
                    </a>
                <?php else: ?>
                    <button class="btn btn-sm btn-secondary" disabled>Cancelled</button>
                <?php endif; ?>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include "footer.php"; ?>
