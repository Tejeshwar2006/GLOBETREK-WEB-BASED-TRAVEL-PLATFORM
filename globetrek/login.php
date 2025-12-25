<?php include "header.php"; include_once "db.php"; ?>
<div class="card mx-auto" style="max-width:420px;">
  <div class="card-body">
    <h3 class="card-title text-center mb-3">Login</h3>
    <form method="post">
      <div class="mb-3"><input name="email" class="form-control" placeholder="Email" required></div>
      <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
      <button class="btn btn-primary w-100" name="login">Login</button>
    </form>
  </div>
</div>

<?php
if(isset($_POST['login'])){
    $email = trim($_POST['email']); $pw = $_POST['password'];
    $stmt = $conn->prepare("SELECT Customer_ID,Password,First_Name FROM Customer WHERE Email=? LIMIT 1");
    $stmt->bind_param("s",$email);
    $stmt->execute(); $stmt->bind_result($cid,$hash,$fname);
    if($stmt->fetch()){
        if(password_verify($pw, $hash)){
            $_SESSION['customer_id'] = $cid;
            $_SESSION['customer_name'] = $fname;
            $_SESSION['flash'] = "Welcome back, ".htmlspecialchars($fname);
            $_SESSION['flash_type'] = "success";
            header("Location: packages.php"); exit;
        } else {
            $_SESSION['flash'] = "Invalid credentials.";
            $_SESSION['flash_type'] = "danger";
        }
    } else {
        $_SESSION['flash'] = "Invalid credentials.";
        $_SESSION['flash_type'] = "danger";
    }
    $stmt->close();
}
?>

<?php include "footer.php"; ?>
