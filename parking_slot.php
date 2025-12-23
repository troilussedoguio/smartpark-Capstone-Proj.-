<?php
include 'connect.php'; // Assuming this file contains database connection details
$empty = $_POST['slots'];
$checkSql = "SELECT count(slots) as slots FROM tbl_space WHERE slots = ?";
$selectStmt = $conn->prepare($checkSql);
$selectStmt->bind_param('s', $empty); 
$selectStmt->execute();
$row = $selectStmt->get_result()->fetch_assoc();
echo $row['slots'];
?>
