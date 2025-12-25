<?php include "header.php"; include_once "db.php"; ?>

<div class="card mx-auto" style="max-width:700px;">
  <div class="card-body">
    <h3 class="card-title text-center mb-3">Register</h3>

    <form method="post" novalidate>
      <div class="row">
        <div class="col-md-6 mb-3">
          <label class="form-label">First name</label>
          <input name="first" class="form-control" required>
        </div>
        <div class="col-md-6 mb-3">
          <label class="form-label">Last name</label>
          <input name="last" class="form-control" required>
        </div>
      </div>

      <div class="mb-3">
        <label class="form-label">DOB</label>
        <input type="date" name="dob" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Phone</label>
        <input name="phone" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Address</label>
        <input name="address" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Username</label>
        <input name="username" class="form-control" required>
      </div>

      <div class="mb-3">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" required>
      </div>

      <button class="btn btn-primary w-100" name="register">Create account</button>
    </form>
  </div>
</div>

<?php
if(isset($_POST['register'])){
    $first = trim($_POST['first']); $last = trim($_POST['last']);
    $dob = $_POST['dob']; $email = trim($_POST['email']);
    $phone = trim($_POST['phone']); $address = trim($_POST['address']);
    $username = trim($_POST['username']); $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT Customer_ID FROM Customer WHERE Email=? OR Username=? LIMIT 1");
    $stmt->bind_param("ss",$email,$username);
    $stmt->execute();
    $stmt->store_result();
    if($stmt->num_rows>0){
        $_SESSION['flash'] = "Email or username already taken.";
        $_SESSION['flash_type'] = "danger";
        header("Location: register.php"); exit;
    }
    $stmt->close();

    $hash = password_hash($password, PASSWORD_DEFAULT);
    $ins = $conn->prepare("INSERT INTO Customer (First_Name,Last_Name,DOB,Gender,Email,Phone,Address,Username,Password) VALUES (?,?,?,?,?,?,?,?,?)");
    $gender = null;
    $ins->bind_param("sssssssss",$first,$last,$dob,$gender,$email,$phone,$address,$username,$hash);
    if($ins->execute()){
        $_SESSION['flash'] = "Registration successful. Please login.";
        $_SESSION['flash_type'] = "success";
        header("Location: login.php"); exit;
    } else {
        $_SESSION['flash'] = "Error: " . $conn->error;
        $_SESSION['flash_type'] = "danger";
    }
}
?>

<?php include "footer.php"; ?>
