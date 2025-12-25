<?php include "header.php"; include_once "db.php";
if(!isset($_SESSION['staff_id'])){ $_SESSION['flash']="Staff login required"; $_SESSION['flash_type']='warning'; header("Location: admin_login.php"); exit; }

if($_SERVER['REQUEST_METHOD']==='POST'){
    $name = $_POST['pname']; $dest = $_POST['dest']; $days = intval($_POST['days']);
    $price = floatval($_POST['price']); $start = $_POST['start']; $end = $_POST['end']; $status = $_POST['status'];
    $ins = $conn->prepare("INSERT INTO `Package` (PackageName,Destination,Duration_Days,Price,Start_Date,End_Date,Availability_Status) VALUES (?,?,?,?,?,?,?)");
    $ins->bind_param("ssidsss",$name,$dest,$days,$price,$start,$end,$status);
    if($ins->execute()){ $_SESSION['flash']='Package added'; $_SESSION['flash_type']='success'; header("Location: admin_dashboard.php"); exit; }
    else { $_SESSION['flash']='Error: '.$conn->error; $_SESSION['flash_type']='danger'; }
}
?>

<div class="card mx-auto" style="max-width:700px;">
  <div class="card-body">
    <h4>Add Package</h4>
    <form method="post">
      <div class="mb-3"><label>Package Name</label><input name="pname" class="form-control" required></div>
      <div class="mb-3"><label>Destination</label><input name="dest" class="form-control" required></div>
      <div class="row">
        <div class="col"><div class="mb-3"><label>Days</label><input name="days" class="form-control" type="number" required></div></div>
        <div class="col"><div class="mb-3"><label>Price</label><input name="price" class="form-control" type="number" required></div></div>
      </div>
      <div class="mb-3"><label>Start Date</label><input name="start" type="date" class="form-control" required></div>
      <div class="mb-3"><label>End Date</label><input name="end" type="date" class="form-control" required></div>
      <div class="mb-3"><label>Status</label><input name="status" class="form-control" value="Available" required></div>
      <button class="btn btn-primary">Add Package</button>
    </form>
  </div>
</div>

<?php include "footer.php"; ?>
