<?php
session_start();
include '../connect.php';

$violation = mysqli_real_escape_string($conn, $_POST['violation']);
$fee = mysqli_real_escape_string($conn, $_POST['fee']);
$clients_id2 = mysqli_real_escape_string($conn, $_POST['clients_id2']);
$employee_id = $_SESSION['id'];
$array = [];

$stmt = $conn->prepare("INSERT INTO tbl_violation (client_id, employee_id, violation, fee) 
                        VALUES (?, ?, ?, ?) ");
$stmt->bind_param("ssss", $clients_id2, $employee_id, $violation, $fee);

$insert = $stmt->execute();

if ($insert) {
    $array["status"] = "success";
} else {
    $array["status"] = "error";
}

echo json_encode($array);
?>
