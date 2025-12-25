<?php
include_once "db.php";

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['flash'] = "Please login to book";
    $_SESSION['flash_type'] = "warning";
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: packages.php");
    exit;
}

$cid = $_SESSION['customer_id'];
$pid = intval($_POST['package_id']);
$passengers = intval($_POST['passengers']);

$stmt = $conn->prepare("SELECT Price FROM Package WHERE Package_ID = ? LIMIT 1");
$stmt->bind_param("i", $pid);
$stmt->execute();
$stmt->bind_result($price);

if (!$stmt->fetch()) {
    $_SESSION['flash'] = "Invalid package";
    $_SESSION['flash_type'] = "danger";
    header("Location: packages.php");
    exit;
}
$stmt->close();

$total = $passengers * $price;

$status = "Pending";
$booking_date = date("Y-m-d");

$ins = $conn->prepare("
    INSERT INTO Booking (Customer_ID, Package_ID, Booking_Date, Status, Total_Amount, Total_Passengers)
    VALUES (?, ?, ?, ?, ?, ?)
");
$ins->bind_param("iissdi", 
    $cid, 
    $pid, 
    $booking_date, 
    $status, 
    $total, 
    $passengers
);

if ($ins->execute()) {
    $booking_id = $ins->insert_id;

    header("Location: payment.php?booking_id=" . $booking_id);
    exit;

} else {
    $_SESSION['flash'] = "Booking failed: " . $conn->error;
    $_SESSION['flash_type'] = "danger";
    header("Location: package.php?id=$pid");
    exit;
}
?>
