<?php
include "db.php";

if (!isset($_SESSION['staff_id'])) {
    $_SESSION['flash'] = "Staff login required";
    $_SESSION['flash_type'] = "warning";
    header("Location: admin_login.php");
    exit;
}

if (!isset($_GET['id'])) {
    $_SESSION['flash'] = "Invalid package.";
    $_SESSION['flash_type'] = "danger";
    header("Location: admin_view_packages.php");
    exit;
}

$id = (int)$_GET['id'];

$conn->query("DELETE FROM Itinerary_Description WHERE Package_ID = $id");
$conn->query("DELETE FROM Package_Transport WHERE Package_ID = $id");
$conn->query("DELETE FROM Package_Accommodation WHERE Package_ID = $id");

if ($conn->query("DELETE FROM Package WHERE Package_ID = $id")) {
    $_SESSION['flash'] = "Package deleted.";
    $_SESSION['flash_type'] = "success";
} else {
    $_SESSION['flash'] = "Error deleting package: " . $conn->error;
    $_SESSION['flash_type'] = "danger";
}

header("Location: admin_view_packages.php");
exit;
