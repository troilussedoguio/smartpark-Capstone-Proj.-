<?php
session_start();
include '../connect.php';
// Assuming $conn is a valid MySQLi connection object

$client_name = mysqli_real_escape_string($conn, $_POST['client_name']);
$plate_number = mysqli_real_escape_string($conn, $_POST['plate_number']);
$rfid_number = mysqli_real_escape_string($conn, $_POST['rfid_number']);
$email = mysqli_real_escape_string($conn, $_POST['email']);
$employee_id = $_SESSION['id'];
$array = [];

$stmt = $conn->prepare("INSERT INTO tbl_clients (client_name, employee_id, plate_number, rfid_number, email) 
                        VALUES (?, ?, ?, ?, ?, ?) ");
$stmt->bind_param("sssss", $client_name, $employee_id, $plate_number, $rfid_number, $email);

$insert = $stmt->execute();

if ($insert) {
    $clients_id = mysqli_insert_id($conn); // Get the last inserted ID
    
    $stmt2 = $conn->prepare("INSERT INTO tbl_history (clients_id) 
                             VALUES (?) ");
    $stmt2->bind_param("i", $clients_id); // Assuming clients_id is an integer
    
    $insert_history = $stmt2->execute(); // Execute the second insert
    
    if ($insert_history) {
        $array["status"] = "success";
    } else {
        $array["status"] = "error inserting history";
    }
} else {
    $array["status"] = "error inserting client";
}

echo json_encode($array);
?>
