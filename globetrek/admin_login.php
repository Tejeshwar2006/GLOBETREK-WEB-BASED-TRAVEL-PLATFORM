<?php include "header.php"; include_once "db.php"; ?>
<div class="card mx-auto" style="max-width:420px;">
  <div class="card-body">
    <h3 class="card-title text-center mb-3">Staff Login</h3>
    <form method="post">
      <div class="mb-3"><input name="username" class="form-control" placeholder="Username" required></div>
      <div class="mb-3"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
      <button class="btn btn-primary w-100" name="login">Login</button>
    </form>
  </div>
</div>

<?php
if(isset($_POST['login'])){
    $u = trim($_POST['username']); $pw = $_POST['password'];
    $stmt = $conn->prepare("SELECT Staff_ID,Password,Name,Role FROM Staff WHERE Username=? LIMIT 1");
    $stmt->bind_param("s",$u); $stmt->execute(); $stmt->bind_result($sid,$hash,$name,$role);
    if($stmt->fetch()){
        if(password_verify($pw, $hash)){
            $_SESSION['staff_id'] = $sid;
            $_SESSION['staff_name'] = $name;
            $_SESSION['staff_role'] = $role;
            header("Location: admin_dashboard.php"); exit;
        } else {
            $_SESSION['flash']="Invalid credentials"; $_SESSION['flash_type']='danger';
        }
    } else {
        $_SESSION['flash']="Invalid credentials"; $_SESSION['flash_type']='danger';
    }
}
?>

<?php include "footer.php"; ?>
