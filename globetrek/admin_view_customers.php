<?php 
include "header.php"; 
include "db.php";

if (!isset($_SESSION['staff_id'])) {
    $_SESSION['flash'] = "Staff login required";
    $_SESSION['flash_type'] = "warning";
    header("Location: admin_login.php");
    exit;
}

$result = $conn->query("SELECT Customer_ID, First_Name, Last_Name, Email, Phone, DOB FROM Customer ORDER BY Customer_ID DESC");
?>

<h3>Customers</h3>

<table class="table table-bordered table-striped mt-3">
  <thead>
    <tr>
      <th>ID</th>
      <th>Name</th>
      <th>Email</th>
      <th>Phone</th>
      <th>DOB</th>
    </tr>
  </thead>
  <tbody>
    <?php while($c = $result->fetch_assoc()): ?>
      <tr>
        <td><?= $c['Customer_ID']; ?></td>
        <td><?= htmlspecialchars($c['First_Name'].' '.$c['Last_Name']); ?></td>
        <td><?= htmlspecialchars($c['Email']); ?></td>
        <td><?= htmlspecialchars($c['Phone']); ?></td>
        <td><?= htmlspecialchars($c['DOB']); ?></td>
      </tr>
    <?php endwhile; ?>
  </tbody>
</table>

<?php include "footer.php"; ?>
