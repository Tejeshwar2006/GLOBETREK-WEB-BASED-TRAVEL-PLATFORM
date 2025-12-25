<?php 
include "header.php"; 
include "db.php";

if (!isset($_SESSION['staff_id'])) {
    $_SESSION['flash'] = "Staff login required";
    $_SESSION['flash_type'] = "warning";
    header("Location: admin_login.php");
    exit;
}

$result = $conn->query("SELECT * FROM Package ORDER BY Package_ID DESC");
?>

<h3>Manage Packages</h3>

<table class="table table-bordered table-striped mt-3">
    <thead>
        <tr>
            <th>ID</th>
            <th>Package Name</th>
            <th>Destination</th>
            <th>Days</th>
            <th>Price</th>
            <th>Status</th>
            <th style="width:150px;">Actions</th>
        </tr>
    </thead>

    <tbody>
        <?php while($row = $result->fetch_assoc()): ?>
        <tr>
            <td><?= $row['Package_ID']; ?></td>
            <td><?= htmlspecialchars($row['PackageName']); ?></td>
            <td><?= htmlspecialchars($row['Destination']); ?></td>
            <td><?= $row['Duration_Days']; ?></td>
            <td><?= $row['Price']; ?></td>
            <td><?= htmlspecialchars($row['Availability_Status']); ?></td>

            <td>
                <a href="admin_edit_package.php?id=<?= $row['Package_ID']; ?>" 
                   class="btn btn-sm btn-primary mb-1">Edit</a>
                <a href="admin_delete_package.php?id=<?= $row['Package_ID']; ?>" 
                   class="btn btn-sm btn-danger mb-1"
                   onclick="return confirm('Are you sure you want to delete this package?');">
                   Delete
                </a>
            </td>
        </tr>
        <?php endwhile; ?>
    </tbody>
</table>

<?php include "footer.php"; ?>
