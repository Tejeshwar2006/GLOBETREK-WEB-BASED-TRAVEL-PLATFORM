<?php
include_once "db.php";

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['flash'] = "Please login first.";
    $_SESSION['flash_type'] = "warning";
    header("Location: login.php");
    exit;
}

$booking_id = intval($_GET['bid'] ?? 0);
$customer_id = $_SESSION['customer_id'];

$stmt = $conn->prepare("
    SELECT Status 
    FROM Booking 
    WHERE Booking_ID=? AND Customer_ID=? LIMIT 1
");
$stmt->bind_param("ii", $booking_id, $customer_id);
$stmt->execute();
$stmt->bind_result($status);

if (!$stmt->fetch()) {
    $_SESSION['flash'] = "Invalid booking.";
    $_SESSION['flash_type'] = "danger";
    header("Location: bookings.php");
    exit;
}
$stmt->close();

if ($status === "Cancelled") {
    $_SESSION['flash'] = "This booking is already cancelled.";
    $_SESSION['flash_type'] = "warning";
    header("Location: bookings.php");
    exit;
}

$del = $conn->prepare("DELETE FROM Payment WHERE Booking_ID=?");
$del->bind_param("i", $booking_id);
$del->execute(); 
$del->close();

$upd = $conn->prepare("UPDATE Booking SET Status='Cancelled' WHERE Booking_ID=?");
$upd->bind_param("i", $booking_id);
$upd->execute();
$upd->close();

$_SESSION['flash'] = "Your booking has been cancelled and payment refunded.";
$_SESSION['flash_type'] = "success";

header("Location: bookings.php");
exit;

?>
