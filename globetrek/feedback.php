<?php include "header.php"; include_once "db.php";
if(!isset($_SESSION['customer_id'])){ $_SESSION['flash']="Please login"; $_SESSION['flash_type']='warning'; header("Location: login.php"); exit; }
$cid = $_SESSION['customer_id'];

if($_SERVER['REQUEST_METHOD']==='POST'){
    $pkg = intval($_POST['package_id']); $rating = intval($_POST['rating']); $comments = trim($_POST['comments']);
    $ins = $conn->prepare("INSERT INTO Feedback (Customer_ID,Package_ID,Comments,Rating,Feedback,P_date) VALUES (?,?,?,?,?,?)");
    $now = date('Y-m-d');
    $ins->bind_param("iissss",$cid,$pkg,$comments,$rating,$comments,$now);
    if($ins->execute()){ $_SESSION['flash']='Feedback submitted'; $_SESSION['flash_type']='success'; header("Location: feedback.php"); exit; }
    else { $_SESSION['flash']='Error: '.$conn->error; $_SESSION['flash_type']='danger'; }
}
$pkgs = $conn->query("SELECT Package_ID,PackageName FROM `Package`");
?>
<div class="card mx-auto" style="max-width:720px;">
  <div class="card-body">
    <h4>Give Feedback</h4>
    <form method="post">
      <div class="mb-3">
        <label class="form-label">Package</label>
        <select name="package_id" class="form-select" required>
          <option value="">Select package</option>
          <?php while($p = $pkgs->fetch_assoc()): ?>
            <option value="<?php echo $p['Package_ID']; ?>"><?php echo htmlspecialchars($p['PackageName']); ?></option>
          <?php endwhile; ?>
        </select>
      </div>
      <div class="mb-3">
        <label class="form-label">Rating</label>
        <select name="rating" class="form-select" required>
          <option value="5">5 - Excellent</option>
          <option value="4">4 - Very Good</option>
          <option value="3">3 - Good</option>
          <option value="2">2 - Fair</option>
          <option value="1">1 - Poor</option>
        </select>
      </div>
      <div class="mb-3">
        <label>Comments</label>
        <textarea name="comments" class="form-control" rows="3"></textarea>
      </div>
      <button class="btn btn-primary">Submit Feedback</button>
    </form>
  </div>
</div>
<?php include "footer.php"; ?>
