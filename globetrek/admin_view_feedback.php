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
    F.Feedback_ID,
    C.First_Name,
    C.Last_Name,
    P.PackageName,
    F.Comments,
    F.Rating,
    F.P_date
FROM Feedback F
JOIN Customer C ON F.Customer_ID = C.Customer_ID
JOIN Package P ON F.Package_ID = P.Package_ID
ORDER BY F.Feedback_ID DESC
";

$result = $conn->query($sql);
?>

<h2>Customer Feedback</h2>

<table class="table table-bordered table-striped mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Customer</th>
            <th>Package</th>
            <th>Rating</th>
            <th>Comments</th>
            <th>Date</th>
        </tr>
    </thead>

    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['Feedback_ID']; ?></td>
            <td><?= $row['First_Name'] . " " . $row['Last_Name']; ?></td>
            <td><?= $row['PackageName']; ?></td>
            <td><?= $row['Rating']; ?>/5</td>
            <td><?= $row['Comments']; ?></td>
            <td><?= $row['P_date']; ?></td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include "footer.php"; ?>
