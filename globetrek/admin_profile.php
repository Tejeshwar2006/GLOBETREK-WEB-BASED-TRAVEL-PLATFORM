<?php 
include "header.php"; 
include "db.php";

if (!isset($_SESSION['staff_id'])) {
    $_SESSION['flash'] = "Staff login required";
    $_SESSION['flash_type'] = "warning";
    header("Location: admin_login.php");
    exit;
}

$staff_id = (int)$_SESSION['staff_id'];
$res = $conn->query("SELECT * FROM Staff WHERE Staff_ID = $staff_id");
$staff = $res->fetch_assoc();

if (isset($_POST['save_info'])) {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $username = $_POST['username'];

    $sql = "UPDATE Staff SET Name='$name', Contact='$contact', Username='$username' WHERE Staff_ID=$staff_id";
    if ($conn->query($sql)) {
        $_SESSION['staff_name'] = $name;
        $_SESSION['flash'] = "Profile updated.";
        $_SESSION['flash_type'] = "success";
        header("Location: admin_profile.php");
        exit;
    } else {
        echo "<div class='alert alert-danger mt-2'>Error: ".$conn->error."</div>";
    }
}

if (isset($_POST['change_pass'])) {
    $old = $_POST['old_pass'];
    $new = $_POST['new_pass'];
    $confirm = $_POST['confirm_pass'];

    if ($new !== $confirm) {
        echo "<div class='alert alert-danger mt-2'>New passwords do not match.</div>";
    } else {
        
        $res2 = $conn->query("SELECT Password FROM Staff WHERE Staff_ID=$staff_id");
        $row = $res2->fetch_assoc();
        $hash = $row['Password'];

        if (!password_verify($old, $hash)) {
            echo "<div class='alert alert-danger mt-2'>Old password is incorrect.</div>";
        } else {
            $newHash = password_hash($new, PASSWORD_DEFAULT);
            if ($conn->query("UPDATE Staff SET Password='$newHash' WHERE Staff_ID=$staff_id")) {
                $_SESSION['flash'] = "Password changed.";
                $_SESSION['flash_type'] = "success";
                header("Location: admin_profile.php");
                exit;
            } else {
                echo "<div class='alert alert-danger mt-2'>Error: ".$conn->error."</div>";
            }
        }
    }
}
?>

<div class="row">
  <div class="col-md-6">
    <div class="card p-3 mb-3">
      <h4>My Profile</h4>
      <form method="post">
        <div class="mb-3">
          <label>Name</label>
          <input name="name" class="form-control" value="<?= htmlspecialchars($staff['Name']); ?>" required>
        </div>
        <div class="mb-3">
          <label>Contact</label>
          <input name="contact" class="form-control" value="<?= htmlspecialchars($staff['Contact']); ?>">
        </div>
        <div class="mb-3">
          <label>Username</label>
          <input name="username" class="form-control" value="<?= htmlspecialchars($staff['Username']); ?>" required>
        </div>
        <div class="mb-3">
          <label>Role</label>
          <input class="form-control" value="<?= htmlspecialchars($staff['Role']); ?>" disabled>
        </div>
        <button class="btn btn-primary" name="save_info">Save Info</button>
      </form>
    </div>
  </div>

  <div class="col-md-6">
    <div class="card p-3 mb-3">
      <h4>Change Password</h4>
      <form method="post">
        <div class="mb-3">
          <label>Old Password</label>
          <input type="password" name="old_pass" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>New Password</label>
          <input type="password" name="new_pass" class="form-control" required>
        </div>
        <div class="mb-3">
          <label>Confirm New Password</label>
          <input type="password" name="confirm_pass" class="form-control" required>
        </div>
        <button class="btn btn-secondary" name="change_pass">Change Password</button>
      </form>
    </div>
  </div>
</div>

<?php include "footer.php"; ?>
