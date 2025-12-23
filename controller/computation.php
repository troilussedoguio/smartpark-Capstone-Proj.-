<?php
session_start();
include '../connect.php';

$clients_id = mysqli_real_escape_string($conn, $_POST['clients_id']);
$plate_number = mysqli_real_escape_string($conn, $_POST['plate_number']);
$vehicle_type = mysqli_real_escape_string($conn, $_POST['vehicle_type']);
$fee = mysqli_real_escape_string($conn, $_POST['fee']);
$employee_id = $_SESSION['id'];
$array = [];

    $stmt = $conn->prepare("INSERT INTO tbl_transaction (rfid_number, employee_id, vehicle_type, amount, balance) VALUES (?, ?, ?, ?, ?) ");
    $stmt->bind_param("sssss", $plate_number, $employee_id, $vehicle_type, $fee, $fee);

    $insert = $stmt->execute();
    
    if ($insert) {
        $tnx_id = mysqli_insert_id($conn); 
        $stmt2 = $conn->prepare("UPDATE tbl_history SET tnx_id = ? WHERE clients_id = ?");
        $stmt2->bind_param("si", $tnx_id, $clients_id);

        if ($stmt2->execute()) {
            $stmt3 = $conn->prepare("INSERT INTO tbl_transaction_history (clients_id, amount, employee_id) 
                                VALUES (?, ?, ?) ");
            $stmt3->bind_param("ssi", $clients_id, $fee, $employee_id);
            $insert3 = $stmt3->execute();
            if ($insert3) {
                 $array["status"] = "success";
            }
        }
    } else {
        $array["status"] = "error";
    }

    echo json_encode($array);
    
?>