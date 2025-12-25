<?php
include "db.php";

if (!isset($_SESSION['customer_id'])) {
    $_SESSION['flash'] = "Login required.";
    $_SESSION['flash_type'] = "warning";
    header("Location: login.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$booking_id = intval($_POST['booking_id'] ?? 0);
$method = $_POST['payment_method'] ?? '';

if ($booking_id <= 0 || $method === '') {
    $_SESSION['flash'] = "Invalid payment request.";
    $_SESSION['flash_type'] = "danger";
    header("Location: index.php");
    exit;
}

$sql = "SELECT Booking_ID FROM Booking WHERE Booking_ID = ? AND Customer_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ii", $booking_id, $_SESSION['customer_id']);
$stmt->execute();
if (!$stmt->fetch()) {
    $stmt->close();
    $_SESSION['flash'] = "Booking not found.";
    $_SESSION['flash_type'] = "danger";
    header("Location: index.php");
    exit;
}
$stmt->close();

$sql = "SELECT Total_Amount FROM Booking WHERE Booking_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $booking_id);
$stmt->execute();
$stmt->bind_result($amount);
$stmt->fetch();
$stmt->close();

$pay = $conn->prepare("
    INSERT INTO Payment (Booking_ID, Amount, Payment_Method, Transaction_Date, Payment_Status)
    VALUES (?, ?, ?, CURDATE(), 'Paid')
");
$pay->bind_param("ids", $booking_id, $amount, $method);
$pay->execute();
$pay->close();

$upd = $conn->prepare("UPDATE Booking SET Status = 'Confirmed' WHERE Booking_ID = ?");
$upd->bind_param("i", $booking_id);
$upd->execute();
$upd->close();

$_SESSION['flash'] = "Payment successful! Your booking is confirmed.";
$_SESSION['flash_type'] = "success";

header("Location: bookings.php");
exit;
?>
