<?php
session_start();
include 'connect.php';

if (isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'teller') {
        // Get current date and time
        $dateTime = date("Y-m-d H:i:s");
        $employee_id = $_SESSION['id'];
        
        // Update tbl_log with the logout time
        $stmt = $conn->prepare("UPDATE tbl_log SET `out` = ? WHERE employee_id = ?");
        $stmt->bind_param("si", $dateTime, $employee_id);
        $stmt->execute();
        if ($stmt) {
        	$stmt2 = $conn->prepare("UPDATE tbl_user SET `status` = 'Offline' WHERE employee_id = ?");
            $stmt2->bind_param("i", $_SESSION['id']);
            $stmt2->execute(); 
        }

    }

    session_unset();
    session_destroy();
    header("Location: login");
    exit;
}
?>
