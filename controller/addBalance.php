<?php
session_start();
include '../connect.php';

$tnx_id = mysqli_real_escape_string($conn, $_POST['tnx_id']);
$fee = mysqli_real_escape_string($conn, $_POST['fee']);
$employee_id = $_SESSION['id'];
$array = [];

// Use prepared statement for SELECT query
$select = $conn->prepare("SELECT * FROM tbl_transaction WHERE tnx_id = ?");
$select->bind_param("i", $tnx_id);
$select->execute();
$result = $select->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $rfid_number = $row['rfid_number'];
    $balance = $row['balance'] + $fee;
    $amount = $row['amount'] + $fee;

    $stmt = $conn->prepare("UPDATE tbl_transaction SET amount = ?, balance = ? WHERE  tnx_id = ? ");
    $stmt->bind_param("ssi", $amount, $balance, $tnx_id);

    $insert = $stmt->execute();
    
    if ($insert) { // Check the success of the first insert, not $stmt
        $tnx_id = mysqli_insert_id($conn); // Get the last inserted ID
        $stmt2 = $conn->prepare("UPDATE tbl_history SET tnx_id = ? WHERE clients_id = ?");
        $stmt2->bind_param("si", $tnx_id, $clients_id);
        
        if ($stmt2->execute()) {
            // Use prepared statement for SELECT query
            $select = $conn->prepare("SELECT * FROM tbl_clients WHERE rfid_number = ?");
            $select->bind_param("s", $rfid_number);
            $select->execute();
            $result = $select->get_result();
            if ($result->num_rows > 0) {
                $row2 = $result->fetch_assoc();
                $clients_id = $row2['clients_id'];
                $stmt = $conn->prepare("INSERT INTO tbl_transaction_history (clients_id, amount, employee_id) 
                                    VALUES (?, ?, ?) ");
                $stmt->bind_param("ssi", $clients_id, $fee, $employee_id);
                $insert = $stmt->execute();
                if ($insert) {
                     $array["status"] = "success";
                }
            }
    } else {
        $array["status"] = "error";
    }
}
    
}
echo json_encode($array);    
?>