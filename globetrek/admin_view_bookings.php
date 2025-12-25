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
    B.Booking_ID,
    C.First_Name,
    C.Last_Name,
    P.PackageName,
    B.Booking_Date,
    B.Status,
    B.Total_Amount,
    B.Total_Passengers
FROM Booking B
JOIN Customer C ON B.Customer_ID = C.Customer_ID
JOIN Package P ON B.Package_ID = P.Package_ID
ORDER BY B.Booking_ID DESC
";

$result = $conn->query($sql);
?>

<h2>All Bookings</h2>

<table class="table table-bordered table-striped mt-3">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Package</th>
            <th>Date</th>
            <th>Status</th>
            <th>Total Amount</th>
            <th>Total Passengers</th>
        </tr>
    </thead>

    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['Booking_ID']; ?></td>
            <td><?= $row['First_Name'] . " " . $row['Last_Name']; ?></td>
            <td><?= $row['PackageName']; ?></td>
            <td><?= $row['Booking_Date']; ?></td>

            <td>
                <?php 
                    if ($row['Status'] === "Confirmed") 
                        echo "<span class='badge bg-success'>Confirmed</span>";
                    else if ($row['Status'] === "Cancelled") 
                        echo "<span class='badge bg-danger'>Cancelled</span>";
                    else 
                        echo "<span class='badge bg-warning text-dark'>{$row['Status']}</span>";
                ?>
            </td>

            <td>₹<?= number_format($row['Total_Amount'], 2); ?></td>
            <td><?= $row['Total_Passengers']; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include "footer.php"; ?>
